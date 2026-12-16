<?php

namespace App\Livewire\Admin;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Ticket;
use Illuminate\Support\Str;
use Livewire\Component;

class TicketSupportChat extends Component
{
    public Ticket $record;
    public string $replyMessage = '';

    public function sendReply(): void
    {
        $text = trim($this->replyMessage);
        if ($text === '') {
            return;
        }

        $this->replyMessage = '';

        // Find existing session_token so the customer's mobile /chat screen sees the message
        $sessionToken = $this->record->chatSession?->session_token
            ?? ChatMessage::where('ticket_id', $this->record->id)->value('session_token');

        if (! $sessionToken) {
            $sessionToken = (string) Str::uuid();
            ChatSession::create([
                'session_token' => $sessionToken,
                'device_id'     => $this->record->device_id,
                'ticket_id'     => $this->record->id,
                'outcome'       => 'escalated',
                'ended_at'      => now(),
            ]);
        }

        ChatMessage::create([
            'device_id'     => $this->record->device_id,
            'ticket_id'     => $this->record->id,
            'session_token' => $sessionToken,
            'sender'        => 'technician',
            'message'       => $text,
        ]);
    }

    public function render()
    {
        $sessionToken = $this->record->chatSession?->session_token;

        $messages = ChatMessage::query()
            ->where(function ($query) use ($sessionToken) {
                $query->where('ticket_id', $this->record->id);
                if ($sessionToken) {
                    $query->orWhere('session_token', $sessionToken);
                }
            })
            ->orderBy('created_at')
            ->get();

        $canReply = ! $this->record->isResolved()
            && $this->record->status !== 'cancelled';

        return view('livewire.admin.ticket-support-chat', [
            'messages' => $messages,
            'canReply' => $canReply,
        ]);
    }
}