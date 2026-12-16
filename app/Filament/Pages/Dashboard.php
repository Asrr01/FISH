<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Tickets\TicketResource;
use App\Models\Ticket;
use App\Models\User;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Str;
use Livewire\Attributes\On;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    public function getHeading(): string
    {
        return 'Dashboard';
    }

     #[On('ticket-escalated')]
    public function refreshOnEscalation(): void
    {
        // Triggers Livewire re-render of Dashboard stats & tickets
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = auth()->user();
        $firstName = Str::of($user?->full_name ?? 'Technician')->before(' ')->value();
        $hour = now()->hour;
        $period = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default    => 'Good evening',
        };

        $urgentOpen = Ticket::query()
            ->where('status', 'open')
            ->where('priority', 'critical')
            ->count();

        $currentTicketsCount = Ticket::query()
            ->where('assigned_technician_id', $user?->getKey())
            ->whereIn('status', ['claimed', 'under_repair'])
            ->count();

        $availableCount = Ticket::query()
            ->where('status', 'open')
            ->whereNull('assigned_technician_id')
            ->count();

        $closedWeekly = Ticket::query()
            ->where('status', 'resolved')
            ->where('resolved_at', '>=', now()->startOfWeek())
            ->count();

        $myTickets = Ticket::query()
            ->with('device')
            ->where('assigned_technician_id', $user?->getKey())
            ->whereIn('status', ['claimed', 'under_repair'])
            ->orderByRaw("CASE priority WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->orderByDesc('claimed_at')
            ->limit(4)
            ->get();

        $onlineTechnicians = User::query()
            ->technicians()
            ->online()
            ->withCount([
                'tickets as active_tickets_count' => fn ($q) => $q->whereIn('status', ['claimed', 'under_repair']),
            ])
            ->orderBy('full_name')
            ->get();

        return [
            'greeting'          => "{$period}, {$firstName}",
            'urgentOpen'        => $urgentOpen,
            'currentTickets'    => $currentTicketsCount,
            'availableTickets'  => $availableCount,
            'closedWeekly'      => $closedWeekly,
            'myTickets'         => $myTickets,
            'onlineTechnicians' => $onlineTechnicians,
            'urgentUrl' => TicketResource::getUrl('index', [
                'filters' => [
                    'priority' => ['values' => ['high', 'critical']],
                    'status'   => ['values' => ['open', 'claimed', 'under_repair']],
                ],
            ]),
            'currentUrl' => TicketResource::getUrl('index', [
                'filters' => [
                    'status' => ['values' => ['open', 'claimed', 'under_repair']],
                ],
            ]),
            'availableUrl' => TicketResource::getUrl('index', [
                'filters' => [
                    'status'    => ['values' => ['open']],
                    'unclaimed' => ['value' => 1],
                ],
            ]),
            'closedUrl' => TicketResource::getUrl('index', [
                'filters' => [
                    'status' => ['values' => ['resolved']],
                ],
            ]),        ];
    }
}
