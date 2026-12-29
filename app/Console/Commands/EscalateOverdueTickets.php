<?php

namespace App\Console\Commands;

use App\Events\TicketEscalated;
use App\Events\TicketUpdated;
use App\Models\Ticket;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class EscalateOverdueTickets extends Command
{
    protected $signature = 'tickets:escalate-overdue {--minutes= : Override the SLA timeframe in minutes}';

    protected $description = 'Release overdue claimed/under-repair tickets back to open and escalate priority to urgent (critical)';

    public function handle(): int
    {
        $minutes = max(1, (int) ($this->option('minutes') ?: config('app.ticket_sla_minutes', 60)));
        $cutoff = now()->subMinutes($minutes);

        $overdueTickets = Ticket::with('device')
            ->whereIn('status', ['claimed', 'under_repair'])
            ->whereNotNull('claimed_at')
            ->where('claimed_at', '<=', $cutoff)
            ->get();

        if ($overdueTickets->isEmpty()) {
            $this->info("No overdue tickets found (SLA: {$minutes} min).");

            return self::SUCCESS;
        }

        $count = 0;

        foreach ($overdueTickets as $ticket) {
            $previousTechnicianId = $ticket->assigned_technician_id;

            $updated = Ticket::query()
                ->whereKey($ticket->getKey())
                ->whereIn('status', ['claimed', 'under_repair'])
                ->update([
                    'status' => 'open',
                    'assigned_technician_id' => null,
                    'claimed_at' => null,
                    'priority' => 'critical',
                ]);

            if ($updated !== 1) {
                continue;
            }

            $ticket->refresh();
            $count++;

            try {
                TicketEscalated::dispatch($ticket);
                TicketUpdated::dispatch($ticket);
                Notification::make()
                    ->title("Overdue Ticket Escalated: {$ticket->tracking_code}")
                    ->body("{$ticket->device?->asset_tag} returned to queue as Urgent.")
                    ->danger()
                    ->sendToDatabase(User::all());

                // Tell the technician who lost the ticket why it left their queue.
                if ($previousTechnicianId && ($previousTech = User::find($previousTechnicianId))) {
                    Notification::make()
                        ->title("Ticket {$ticket->tracking_code} returned to queue")
                        ->body("SLA passed on {$ticket->device?->asset_tag} — the ticket was released from your queue and marked Urgent.")
                        ->warning()
                        ->sendToDatabase($previousTech);
                }
            } catch (\Throwable $e) {
                Log::warning("Reverb/DB notification failed for overdue ticket {$ticket->tracking_code}: {$e->getMessage()}");
            }
        }

        $this->info("Released and escalated {$count} overdue ticket(s) (SLA: {$minutes} min).");

        return self::SUCCESS;
    }
}
