<?php

namespace App\Services;

use App\Models\Device;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    public const PRIORITIES = ['low', 'medium', 'high', 'critical'];

    /** Danger phrases that must always bypass the AI and escalate as urgent. */
    public const CRITICAL_KEYWORDS = [
        'spark', 'smoke', 'burn', 'spill', 'water', 'bsod', 'blue screen', 'boot loop', 'no power',
    ];

    /** History turns sent to Gemini, newest last. Keeps cost bounded. */
    public const MAX_HISTORY = 20;

    /** Max characters per message sent to Gemini. */
    public const MAX_MESSAGE_CHARS = 1500;

    public static function hasCriticalSymptoms(string $text): bool
    {
        $lower = strtolower($text);

        foreach (self::CRITICAL_KEYWORDS as $keyword) {
            if (str_contains($lower, $keyword)) {
                return true;
            }
        }

        return false;
    }

    public const CATEGORIES = [
        'Display / Monitor',
        'Audio / Peripherals',
        'Network / Internet',
        'System / OS',
        'General Hardware',
    ];

    public function chat(Device $device, array $history, string $userMessage): string
    {
        $specs = json_encode($device->specifications, JSON_PRETTY_PRINT);
        $repairs = $device->maintenanceLogs()
            ->latest('created_at')
            ->limit(3)
            ->pluck('action_taken')
            ->join('; ') ?: 'None recorded';

        $systemPrompt = <<<PROMPT
        You are an IT Hardware Triage Assistant for TNC Cyber Cafe.
        Machine: {$device->asset_tag} | Location: {$device->location}
        Specs: {$specs}
        Recent Repairs: {$repairs}

        MANDATORY RULES:
        1. ONLY suggest SAFE, EXTERNAL checks (power plug, HDMI/DisplayPort cable, USB peripherals, reboot).
        2. NEVER instruct the user to open the PC case or touch internal parts (RAM, PSU, motherboard, wires).
        3. Burning smell, sparks, liquid spills, or BSOD/boot loops must IMMEDIATELY recommend escalating to a technician.
        4. Keep replies concise (max 3 numbered steps).
        PROMPT;

        $contents = collect($history)
            ->slice(-self::MAX_HISTORY)
            ->map(fn ($msg) => [
                'role' => $msg['sender'] === 'ai' ? 'model' : 'user',
                'parts' => [['text' => mb_substr((string) $msg['message'], 0, self::MAX_MESSAGE_CHARS)]],
            ])->push([
                'role' => 'user',
                'parts' => [['text' => mb_substr($userMessage, 0, self::MAX_MESSAGE_CHARS)]],
            ])->values()->all();

        $response = Http::withHeaders($this->headers())
            ->timeout(20)
            ->post($this->endpoint(), [
                'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                'contents' => $contents,
            ]);

        return $response->throw()->json('candidates.0.content.parts.0.text')
            ?? 'Unable to generate a response right now. Please escalate to a technician.';
    }

    /**
     * Structured diagnosis for an escalated ticket.
     *
     * @param  array<int, array{sender: string, message: string}>  $history
     * @return array{priority: string, category: string, summary: string, symptoms: array, fixes_tried: array, suspected_cause: string}
     */
    public function diagnose(Device $device, array $history): array
    {
        $transcript = collect($history)
            ->slice(-self::MAX_HISTORY)
            ->map(fn ($m) => strtoupper($m['sender']).': '.mb_substr((string) $m['message'], 0, self::MAX_MESSAGE_CHARS))
            ->implode("\n");

        $categories = implode(', ', self::CATEGORIES);

        $prompt = <<<PROMPT
        You are triaging an ESCALATED hardware fault at TNC Cyber Cafe for the assigned technician.
        Machine: {$device->asset_tag} | Location: {$device->location}

        Conversation transcript:
        {$transcript}

        Priority rules:
        - critical: sparks, smoke, burning smell, liquid spill, no power at all, BSOD or boot loop
        - high: no display, no network, workstation unusable
        - medium: degraded but usable (audio, peripherals, slowness)
        - low: cosmetic or minor annoyance

        Category must be exactly one of: {$categories}.
        Summary must be one or two sentences written for a technician.
        PROMPT;

        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(20)
                ->retry(2, 200, throw: false)
                ->post($this->endpoint(), [
                    'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                        'responseSchema' => [
                            'type' => 'OBJECT',
                            'properties' => [
                                'priority' => ['type' => 'STRING', 'enum' => self::PRIORITIES],
                                'category' => ['type' => 'STRING', 'enum' => self::CATEGORIES],
                                'summary' => ['type' => 'STRING'],
                                'symptoms' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                                'fixes_tried' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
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
            Log::warning('Gemini diagnose() fallback: '.$e->getMessage());
        }

        return $this->fallbackDiagnosis($transcript);
    }

    private function normalize(array $data): array
    {
        return [
            'priority' => in_array($data['priority'] ?? null, self::PRIORITIES, true) ? $data['priority'] : 'medium',
            'category' => in_array($data['category'] ?? null, self::CATEGORIES, true) ? $data['category'] : 'General Hardware',
            'summary' => (string) ($data['summary'] ?? 'Customer escalated after AI triage.'),
            'symptoms' => array_values(array_filter((array) ($data['symptoms'] ?? []))),
            'fixes_tried' => array_values(array_filter((array) ($data['fixes_tried'] ?? []))),
            'suspected_cause' => (string) ($data['suspected_cause'] ?? 'Undetermined'),
        ];
    }

    /** Keyword fallback so escalation never fails when the API is down. */
    private function fallbackDiagnosis(string $transcript): array
    {
        $t = strtolower($transcript);
        $has = fn (array $words) => collect($words)->contains(fn ($w) => str_contains($t, $w));

        [$priority, $category, $cause] = match (true) {
            self::hasCriticalSymptoms($t) => ['critical', 'System / OS', 'Possible electrical or critical system fault'],
            $has(['monitor', 'display', 'screen', 'hdmi', 'no signal']) => ['high', 'Display / Monitor', 'Display cable, monitor, or GPU output issue'],
            $has(['internet', 'network', 'lan', 'wifi', 'disconnect']) => ['high', 'Network / Internet', 'LAN cable, switch port, or adapter issue'],
            $has(['audio', 'sound', 'headset', 'speaker', 'mic', 'mouse', 'keyboard']) => ['medium', 'Audio / Peripherals', 'Peripheral connection or driver issue'],
            default => ['medium', 'General Hardware', 'Undetermined - requires on-site inspection'],
        };

        return [
            'priority' => $priority,
            'category' => $category,
            'summary' => 'Auto-classified by keyword fallback (AI unavailable).',
            'symptoms' => [],
            'fixes_tried' => [],
            'suspected_cause' => $cause,
        ];
    }

    /** @return array<string, string> */
    private function headers(): array
    {
        return ['x-goog-api-key' => (string) config('services.gemini.key')];
    }

    private function endpoint(): string
    {
        $model = config('services.gemini.model');

        return "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";
    }
}
