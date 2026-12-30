<?php

namespace App\Livewire\Mobile;

use App\Events\TicketEscalated;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Device;
use App\Models\Ticket;
use App\Models\User;
use App\Services\GeminiService;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.mobile')]
class TriageChat extends Component
{
    public const MAX_MESSAGE_LENGTH = 1000;

    public Device $device;

    public string $sessionToken;

    public ?ChatSession $chatSession = null;

    public ?Ticket $ticket = null;

    public string $messageInput = '';

    public string $viewState = 'chat'; // 'chat' | 'awaiting_repair' | 'resolved'

    public bool $showUserInfoModal = false;

    public string $reporterName = '';

    public string $reporterContact = '';

    public string $selectedCategory = 'Other';

    /** @var array<int, array{id: string, sender: string, message: string, time: string}> */
    public array $messages = [];

    public function mount(string $nfc_uid): void
    {
        $this->device = Device::with('activeTicket.technician')
            ->where('nfc_tag_uid', $nfc_uid)
            ->firstOrFail();

        // Redirect if device is decommissioned
        if ($this->device->status === 'decommissioned') {
            $this->redirectRoute('mobile.scan', ['nfc_uid' => $nfc_uid], navigate: true);

            return;
        }

        // If device already has an active ticket, resume its chat session
        if ($this->device->activeTicket) {
            $this->ticket = $this->device->activeTicket;
            $existingSession = ChatSession::where('ticket_id', $this->ticket->id)->first();

            if ($existingSession) {
                $this->chatSession = $existingSession;
                $this->sessionToken = $existingSession->session_token;
                $this->loadMessages();
                $this->viewState = $this->ticket->isAssigned() ? 'chat' : 'awaiting_repair';

                return;
            }
        }

        // Resume an existing in-progress chat session from the browser session if present
        $sessionKey = "fish_chat_{$this->device->id}";
        if ($savedToken = session($sessionKey)) {
            $existing = ChatSession::where('session_token', $savedToken)
                ->where('device_id', $this->device->id)
                ->where('outcome', 'in_progress')
                ->first();

            if ($existing) {
                $this->chatSession = $existing;
                $this->sessionToken = $existing->session_token;
                $this->loadMessages();

                return;
            }
        }

        // Start a new chat session
        $this->sessionToken = (string) Str::uuid();
        $this->chatSession = ChatSession::create([
            'session_token' => $this->sessionToken,
            'device_id' => $this->device->id,
            'outcome' => 'in_progress',
        ]);
        session([$sessionKey => $this->sessionToken]);

        // Initial Bot Greeting
        $greeting = ChatMessage::create([
            'device_id' => $this->device->id,
            'session_token' => $this->sessionToken,
            'sender' => 'ai',
            'message' => "Hello! I am the F.I.S.H. support assistant for PC No. {$this->device->asset_tag}. What issue are you experiencing today?",
        ]);

        $this->loadMessages();
    }

    public function loadMessages(): void
    {
        $this->messages = ChatMessage::where('session_token', $this->sessionToken)
            ->orderBy('created_at')
            ->get()
            ->map(fn (ChatMessage $m) => [
                'id' => $m->id,
                'sender' => $m->sender,
                'message' => $m->message,
                'time' => $m->created_at?->format('g:i A') ?? '',
            ])
            ->toArray();
    }

    public function pickQuickReply(string $text): void
    {
        $this->selectedCategory = match (true) {
            str_contains(strtolower($text), 'monitor') => 'Display / Monitor',
            str_contains(strtolower($text), 'audio') => 'Audio / Peripherals',
            default => 'General Hardware',
        };

        $this->sendMessage($text);
    }

    public function sendMessage(?string $overrideText = null): void
    {
        $text = trim($overrideText ?? $this->messageInput);
        if ($text === '') {
            return;
        }

        if (mb_strlen($text) > self::MAX_MESSAGE_LENGTH) {
            $this->addError('messageInput', 'Message is too long (max '.self::MAX_MESSAGE_LENGTH.' characters).');

            return;
        }

        if (! $this->allowChatMessage()) {
            return;
        }

        $this->resetErrorBag('messageInput');
        $this->messageInput = '';

        // 1. Save user message
        ChatMessage::create([
            'device_id' => $this->device->id,
            'ticket_id' => $this->ticket?->id,
            'session_token' => $this->sessionToken,
            'sender' => 'user',
            'message' => $text,
        ]);

        // If already escalated to a technician, don't generate AI replies
        if ($this->ticket) {
            $this->loadMessages();

            return;
        }

        // 2. Hard safety guardrail: danger keywords bypass the AI and escalate immediately.
        if (GeminiService::hasCriticalSymptoms($text)) {
            ChatMessage::create([
                'device_id' => $this->device->id,
                'session_token' => $this->sessionToken,
                'sender' => 'ai',
                'message' => "That sounds like a safety risk, so I've escalated this to a technician as an urgent ticket. Please step away from the PC and do not open the case or touch any cables until the technician arrives.",
            ]);
            $this->loadMessages();
            $this->createEscalatedTicket($text, $this->reporterName, $this->reporterContact, forceCritical: true);

            return;
        }

        // 3. Build history for GeminiService
        $history = collect($this->messages)->map(fn ($m) => [
            'sender' => $m['sender'],
            'message' => $m['message'],
        ])->toArray();

        // 4. Call GeminiService with safe fallback for offline/demo reliability
        try {
            $aiReply = app(GeminiService::class)->chat($this->device, $history, $text);
        } catch (\Throwable $e) {
            Log::warning('GeminiService fallback triggered: '.$e->getMessage());
            $aiReply = $this->fallbackTriageReply($text);
        }

        // 5. Save AI reply
        ChatMessage::create([
            'device_id' => $this->device->id,
            'session_token' => $this->sessionToken,
            'sender' => 'ai',
            'message' => $aiReply,
        ]);

        $this->loadMessages();
    }

    /** Per-IP limit so public visitors cannot spam paid Gemini calls. */
    protected function allowChatMessage(): bool
    {
        $key = 'triage-chat:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 20)) {
            $this->addError('messageInput', 'You are sending messages too quickly. Please wait a minute and try again.');

            return false;
        }

        RateLimiter::hit($key, 60);

        return true;
    }

    protected function allowEscalation(): bool
    {
        $key = 'triage-escalate:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('reporterName', 'Too many requests. Please wait a minute and try again.');

            return false;
        }

        RateLimiter::hit($key, 60);

        return true;
    }

    protected function fallbackTriageReply(string $text): string
    {
        $lower = strtolower($text);

        if (str_contains($lower, 'monitor') || str_contains($lower, 'display') || str_contains($lower, 'screen')) {
            return "Let's check your display safely:\n1. Verify the monitor power button LED is on.\n2. Gently check that the HDMI/DisplayPort cable is firmly plugged into the back of the monitor.\n3. Press any key or move the mouse to wake the PC from sleep.";
        }

        if (str_contains($lower, 'audio') || str_contains($lower, 'sound') || str_contains($lower, 'headset')) {
            return "Let's troubleshoot the audio:\n1. Check if the headset/speaker jack or USB plug is fully seated.\n2. Click the speaker icon on the Windows taskbar to make sure volume isn't muted.\n3. Verify the correct output device is selected in Sound Settings.";
        }

        return "Thanks for reporting that! Please try these safe checks:\n1. Ensure all external cables (power, mouse, keyboard) are securely connected.\n2. Save any work and restart the PC if it is unresponsive.\n3. If the issue persists or you notice any unusual smell/noise, tap 'Request Technician' below.";
    }

    public function markIssueFixed(): void
    {
        $this->chatSession?->update([
            'outcome' => 'resolved_by_ai',
            'ended_at' => now(),
        ]);

        session()->forget("fish_chat_{$this->device->id}");

        $this->viewState = 'resolved';
    }

    public function reopenReport(): void
    {
        $this->chatSession?->update([
            'outcome' => 'in_progress',
            'ended_at' => null,
        ]);

        session(["fish_chat_{$this->device->id}" => $this->sessionToken]);

        $this->viewState = 'chat';
    }

    public function openUserInfoModal(): void
    {
        if ($this->ticket) {
            $this->viewState = 'awaiting_repair';

            return;
        }
        $this->showUserInfoModal = true;
    }

    public function submitEscalation(): void
    {
        $this->validate([
            'reporterName' => ['nullable', 'string', 'max:100'],
            'reporterContact' => ['nullable', 'string', 'max:100'],
        ]);

        $this->showUserInfoModal = false;

        if ($this->ticket) {
            $this->viewState = 'awaiting_repair';

            return;
        }

        if (! $this->allowEscalation()) {
            return;
        }

        session()->forget("fish_chat_{$this->device->id}");

        // Gather user's first reported issue text
        $firstUserMsg = collect($this->messages)
            ->firstWhere('sender', 'user')['message'] ?? 'Hardware issue reported via NFC portal';

        $this->createEscalatedTicket($firstUserMsg, $this->reporterName, $this->reporterContact);
    }

    /**
     * Create the ticket (AI-diagnosed unless forced critical) and notify staff.
     * Safe against double-submits: the unique active-ticket index is caught and the
     * existing active ticket is reused.
     */
    protected function createEscalatedTicket(string $firstUserMsg, string $reporterName = '', string $reporterContact = '', bool $forceCritical = false): ?Ticket
    {
        $diagnosis = app(GeminiService::class)->diagnose($this->device, $this->messages);

        if ($forceCritical) {
            $diagnosis['priority'] = 'critical';
            $diagnosis['category'] = 'System / OS';
        }

        try {
            $ticket = DB::transaction(function () use ($firstUserMsg, $diagnosis, $reporterName, $reporterContact) {
                $ticket = Ticket::create([
                    'device_id' => $this->device->id,
                    'reported_by_name' => trim($reporterName) ?: 'Walk-in Customer',
                    'reported_by_contact' => trim($reporterContact) ?: null,
                    'category' => $diagnosis['category'],
                    'reported_issue' => Str::limit($firstUserMsg, 200),
                    'status' => 'open',
                    'priority' => $diagnosis['priority'],
                    'ai_summary' => Str::limit($diagnosis['summary'], 300),
                    'ai_diagnosis' => [
                        'symptoms' => $diagnosis['symptoms'],
                        'fixes_tried' => $diagnosis['fixes_tried'],
                        'suspected_cause' => $diagnosis['suspected_cause'],
                    ],
                ]);

                $ticket->refresh(); // Load DB-generated tracking_code

                ChatMessage::where('session_token', $this->sessionToken)
                    ->update(['ticket_id' => $ticket->id]);

                $this->chatSession?->update([
                    'ticket_id' => $ticket->id,
                    'outcome' => 'escalated',
                    'ended_at' => now(),
                ]);

                return $ticket;
            });
        } catch (QueryException $e) {
            // One active ticket per device: another request already opened it.
            $existing = $this->device->activeTicket()->first();

            if (! $existing) {
                throw $e;
            }

            $this->ticket = $existing;
            $this->viewState = 'awaiting_repair';
            $this->loadMessages();

            return $existing;
        }

        $this->ticket = $ticket;
        $this->viewState = 'awaiting_repair';

        try {
            Notification::make()
                ->title("New Ticket {$ticket->tracking_code}")
                ->body("{$this->device->asset_tag} · {$diagnosis['category']} (".ucfirst($diagnosis['priority']).')')
                ->warning()
                ->sendToDatabase(User::all());
        } catch (\Throwable $e) {
            Log::warning('Database notification skipped: '.$e->getMessage());
        }

        // Broadcast to Filament dashboard in real time
        try {
            TicketEscalated::dispatch($ticket);
        } catch (\Throwable $e) {
            Log::warning('TicketEscalated broadcast skipped: '.$e->getMessage());
        }

        return $ticket;
    }

    public function refreshTicketStatus(): void
    {
        if ($this->ticket) {
            $this->ticket->refresh();
            $this->loadMessages();
        }
    }

    public function render()
    {
        $hasUserMessage = collect($this->messages)->contains('sender', 'user');
        $hasAiTriageReply = collect($this->messages)->where('sender', 'ai')->count() > 1;
        $lastAiMessage = collect($this->messages)->where('sender', 'ai')->last()['message'] ?? '';

        return view('livewire.mobile.triage-chat', [
            'hasUserMessage' => $hasUserMessage,
            'hasAiTriageReply' => $hasAiTriageReply,
            'lastAiMessage' => $lastAiMessage,
        ])->title("F.I.S.H. — Support Chat ({$this->device->asset_tag})");
    }
}
