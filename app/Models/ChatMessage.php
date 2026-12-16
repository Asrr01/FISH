<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * FISH ChatMessage Model — AI Diagnostic Conversation History
 *
 * Each row is one turn in a triage conversation, grouped by `session_token`
 * (see ChatSession) and linked to a `ticket_id` once the user escalates.
 * Messages are updated once (to attach ticket_id), so this model is NOT immutable.
 *
 * @property string      $id
 * @property string      $device_id
 * @property string|null $ticket_id
 * @property string      $session_token
 * @property string      $sender   'user' | 'ai' | 'technician'
 * @property string      $message
 * @property \Illuminate\Support\Carbon $created_at
 *
 * @property-read Device           $device
 * @property-read Ticket|null      $ticket
 * @property-read ChatSession|null $chatSession
 */
class ChatMessage extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    /** created_at is filled by the database default. */
    public $timestamps = false;

    protected $fillable = [
        'device_id',
        'ticket_id',
        'session_token',
        'sender',
        'message',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class)->withTrashed();
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function chatSession(): BelongsTo
    {
        return $this->belongsTo(ChatSession::class, 'session_token', 'session_token');
    }

    public function isFromUser(): bool
    {
        return $this->sender === 'user';
    }

    public function isFromAi(): bool
    {
        return $this->sender === 'ai';
    }

    public function isFromTechnician(): bool
    {
        return $this->sender === 'technician';
    }

    public function isEscalated(): bool
    {
        return ! is_null($this->ticket_id);
    }
}