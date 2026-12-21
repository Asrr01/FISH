<?php

namespace App\Services;

use App\Models\Device;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    public const PRIORITIES = ['low', 'medium', 'high', 'critical'];

    public const CATEGORIES = [
        'Display / Monitor',
        'Audio / Peripherals',
        'Network / Internet',
        'System / OS',
        'General Hardware',
    ];

    public function chat(Device $device, array $history, string $userMessage): string
    {
        $tier0Context = $this->tier0Context();

        $systemPrompt = <<<PROMPT
        You are a Tier 0 IT Support Assistant.
        Use the Tier 0 processes knowledge base below as your primary context to guide the user, follow each process's steps, ai_guidance, prerequisites, self_service_url, and escalate_when rules, and collect info_to_collect when escalation is needed.
        Keep replies concise and actionable.

        TIER 0 PROCESSES:
        {$tier0Context}
        PROMPT;

        $contents = collect($history)->map(fn ($msg) => [
            'role'  => $msg['sender'] === 'ai' ? 'model' : 'user',
            'parts' => [['text' => $msg['message']]],
        ])->push([
            'role'  => 'user',
            'parts' => [['text' => $userMessage]],
        ])->values()->all();

        $response = Http::timeout(20)->post($this->endpoint(), [
            'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents'           => $contents,
        ]);

        return $response->throw()->json('candidates.0.content.parts.0.text')
            ?? 'Unable to generate a response right now. Please escalate to a technician.';
    }

    /**
     * Summarize the troubleshooting steps that resolved the issue for the user
     * and as prior-context if the report is later reopened and escalated.
     *
     * @param  array<int, array{sender: string, message: string}>  $history
     */
    public function summarizeResolution(Device $device, array $history): string
    {
        $transcript = $this->formatTranscript($history);

        if ($transcript === '') {
            return 'Self-service troubleshooting completed.';
        }

        $prompt = <<<PROMPT
        You are summarizing a self-service IT support chat that the user marked as resolved.
        Machine: {$device->asset_tag} | Location: {$device->location}

        Conversation transcript:
        {$transcript}

        Write a concise summary of ONLY the troubleshooting steps that were performed and resolved the issue.
        Rules:
        - Output 1 to 3 short bullet points starting with "- " (plain text, no markdown bolding).
        - Focus strictly on the actions/steps that fixed the problem and the issue they resolved.
        - Do NOT include greetings, praise ("Great to hear"), or closing questions ("Is there anything else?").
        PROMPT;

        try {
            $response = Http::timeout(20)->post($this->endpoint(), [
                'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
            ])->throw();

            $summary = trim((string) $response->json('candidates.0.content.parts.0.text', ''));
            if ($summary !== '') {
                return $summary;
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini summarizeResolution() fallback: ' . $e->getMessage());
        }

        return $this->fallbackResolutionSummary($history);
    }

    /**
     * Structured diagnosis for an escalated ticket.
     *
     * @param  array<int, array{sender: string, message: string}>  $history
     * @return array{priority: string, category: string, summary: string, symptoms: array, fixes_tried: array, suspected_cause: string}
     */
    public function diagnose(Device $device, array $history, ?string $previousResolutionSummary = null): array
    {
        $transcript = $this->formatTranscript($history);
        $categories = implode(', ', self::CATEGORIES);
        $priorContext = $previousResolutionSummary
            ? "\nPreviously self-resolved steps before issue returned:\n{$previousResolutionSummary}\n"
            : '';

        $prompt = <<<PROMPT
        You are triaging an ESCALATED IT support issue for the assigned technician.
        Machine: {$device->asset_tag} | Location: {$device->location}
        {$priorContext}
        Conversation transcript:
        {$transcript}

        Priority rules:
        - critical: sparks, smoke, burning smell, liquid spill, no power at all, BSOD or boot loop, suspected account compromise
        - high: no display, no network, locked out with no MFA recovery, workstation unusable
        - medium: degraded but usable (audio, peripherals, slowness, app issue)
        - low: cosmetic or minor annoyance

        Category must be exactly one of: {$categories}.
        Summary must be one or two sentences written for a technician, including what troubleshooting steps were already tried.
        PROMPT;

        try {
            $response = Http::timeout(20)->post($this->endpoint(), [
                'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseSchema'   => [
                        'type'       => 'OBJECT',
                        'properties' => [
                            'priority'        => ['type' => 'STRING', 'enum' => self::PRIORITIES],
                            'category'        => ['type' => 'STRING', 'enum' => self::CATEGORIES],
                            'summary'         => ['type' => 'STRING'],
                            'symptoms'        => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                            'fixes_tried'     => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                            'suspected_cause' => ['type' => 'STRING'],
                        ],
                        'required' => ['priority', 'category', 'summary', 'symptoms', 'fixes_tried', 'suspected_cause'],
                    ],
                ],
            ])->throw();

            $data = json_decode($response->json('candidates.0.content.parts.0.text') ?? '', true);

            if (is_array($data) && isset($data['priority'])) {
                return $this->normalize($data);
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini diagnose() fallback: ' . $e->getMessage());
        }

        return $this->fallbackDiagnosis($transcript);
    }

    private function normalize(array $data): array
    {
        return [
            'priority'        => in_array($data['priority'] ?? null, self::PRIORITIES, true) ? $data['priority'] : 'medium',
            'category'        => in_array($data['category'] ?? null, self::CATEGORIES, true) ? $data['category'] : 'General Hardware',
            'summary'         => (string) ($data['summary'] ?? 'Customer escalated after AI triage.'),
            'symptoms'        => array_values(array_filter((array) ($data['symptoms'] ?? []))),
            'fixes_tried'     => array_values(array_filter((array) ($data['fixes_tried'] ?? []))),
            'suspected_cause' => (string) ($data['suspected_cause'] ?? 'Undetermined'),
        ];
    }

    /** Keyword fallback so escalation never fails when the API is down. */
    private function fallbackDiagnosis(string $transcript): array
    {
        $t = strtolower($transcript);
        $has = fn (array $words) => collect($words)->contains(fn ($w) => str_contains($t, $w));

        [$priority, $category, $cause] = match (true) {
            $has(['spark', 'smoke', 'burn', 'spill', 'water', 'bsod', 'blue screen', 'boot loop', 'no power'])
                => ['critical', 'System / OS', 'Possible electrical or critical system fault'],
            $has(['monitor', 'display', 'screen', 'hdmi', 'no signal'])
                => ['high', 'Display / Monitor', 'Display cable, monitor, or GPU output issue'],
            $has(['internet', 'network', 'lan', 'wifi', 'disconnect'])
                => ['high', 'Network / Internet', 'LAN cable, switch port, or adapter issue'],
            $has(['audio', 'sound', 'headset', 'speaker', 'mic', 'mouse', 'keyboard'])
                => ['medium', 'Audio / Peripherals', 'Peripheral connection or driver issue'],
            default
                => ['medium', 'General Hardware', 'Undetermined - requires on-site inspection'],
        };

        return [
            'priority'        => $priority,
            'category'        => $category,
            'summary'         => 'Auto-classified by keyword fallback (AI unavailable).',
            'symptoms'        => [],
            'fixes_tried'     => [],
            'suspected_cause' => $cause,
        ];
    }

    /** @param array<int, array{sender: string, message: string}> $history */
    private function formatTranscript(array $history): string
    {
        return collect($history)
            ->filter(fn ($m) => trim((string) ($m['message'] ?? '')) !== '')
            ->map(fn ($m) => strtoupper($m['sender']) . ': ' . trim($m['message']))
            ->implode("\n");
    }

    /** @param array<int, array{sender: string, message: string}> $history */
    private function fallbackResolutionSummary(array $history): string
    {
        $steps = collect($history)
            ->where('sender', 'ai')
            ->flatMap(fn ($m) => preg_split('/\R+/', (string) $m['message']))
            ->map(fn ($line) => trim($line))
            ->filter(fn ($line) => preg_match('/^(\d+[\.\)]|-|\*)\s+/', $line) === 1)
            ->take(3)
            ->values();

        if ($steps->isNotEmpty()) {
            return $steps->implode("\n");
        }

        return 'Self-service troubleshooting completed.';
    }

    private function tier0Context(): string
    {
        $processes = DB::table('tier0_processes')
            ->where('status', 'published')
            ->select([
                'slug',
                'category',
                'subcategory',
                'title',
                'summary',
                'user_symptoms',
                'keywords',
                'error_messages',
                'applies_to_platforms',
                'applies_to_apps',
                'resolution_type',
                'prerequisites',
                'steps',
                'success_criteria',
                'self_service_url',
                'resource_links',
                'escalate_when',
                'info_to_collect',
                'escalation_queue',
                'risk_level',
                'ai_guidance',
                'estimated_minutes',
            ])
            ->orderBy('category')
            ->orderBy('title')
            ->get();

        if ($processes->isEmpty()) {
            return 'No published Tier 0 processes found.';
        }

        return $processes
            ->map(fn ($row) => json_encode($row, JSON_UNESCAPED_SLASHES))
            ->implode("\n");
    }

    private function endpoint(): string
    {
        $model = config('services.gemini.model');
        $key   = config('services.gemini.key');

        return "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}";
    }
}