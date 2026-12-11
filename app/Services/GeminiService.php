<?php

namespace App\Services;

use App\Models\Device;
use Illuminate\Support\Facades\Http;

class GeminiService
{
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

        $contents = collect($history)->map(fn ($msg) => [
            'role'  => $msg['sender'] === 'ai' ? 'model' : 'user',
            'parts' => [['text' => $msg['message']]],
        ])->push([
            'role'  => 'user',
            'parts' => [['text' => $userMessage]],
        ])->values()->all();

        $model = config('services.gemini.model');
        $key   = config('services.gemini.key');

        $response = Http::timeout(20)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}",
            [
                'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                'contents'           => $contents,
            ]
        );

        return $response->throw()->json('candidates.0.content.parts.0.text')
            ?? 'Unable to generate a response right now. Please escalate to a technician.';
    }
}