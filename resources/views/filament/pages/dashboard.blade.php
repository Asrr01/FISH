<x-filament-panels::page>
    <div class="flex flex-col gap-6 font-sans">
        {{-- Greeting (Section C: Dashboard 552:1675) --}}
        <div class="flex flex-col gap-1">
            <h2 class="font-heading text-2xl font-bold leading-8 tracking-[-0.25px] text-ink">
                {{ $greeting }}
            </h2>
            <div class="flex flex-wrap items-center gap-2.5">
                <p class="text-[15px] leading-[22px] text-muted">
                    Here's what needs your attention.
                </p>
                <span class="inline-flex items-center rounded-full border border-line bg-[#F9FAFC] px-2.5 py-0.5 text-xs font-semibold text-primary dark:bg-[#1C1C1E] dark:text-[#7CC0D8]">
                    Auto-Escalation SLA: {{ config('app.ticket_sla_minutes') }}m
                </span>
            </div>
        </div>

        {{-- Stat Row (Section B3 + E2: 4 cards, white default -> #437F97 hover) --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Urgent open --}}
            <a href="{{ $urgentUrl }}"
               class="group flex min-w-0 flex-col gap-2 rounded-2xl border border-line bg-[#F9FAFC] p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:bg-primary active:scale-[0.97] dark:bg-[#1C1C1E]">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-bold leading-[18px] text-ink group-hover:text-white">
                        Urgent open
                    </span>
                    <svg class="size-6 shrink-0 text-danger group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                        <path d="M12 4v10M12 19v.01"/>
                    </svg>
                </div>
                <p class="font-heading text-[32px] font-bold leading-10 tracking-[-0.5px] text-ink group-hover:text-white">
                    {{ $urgentOpen }}
                </p>
            </a>

            {{-- Current tickets --}}
            <a href="{{ $currentUrl }}"
               class="group flex min-w-0 flex-col gap-2 rounded-2xl border border-line bg-[#F9FAFC] p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:bg-primary active:scale-[0.97] dark:bg-[#1C1C1E]">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-bold leading-[18px] text-ink group-hover:text-white">
                        Current tickets
                    </span>
                    <svg class="size-6 shrink-0 text-[#1A5FB4] group-hover:text-white dark:text-[#60A5FA]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                    </svg>
                </div>
                <p class="font-heading text-[32px] font-bold leading-10 tracking-[-0.5px] text-ink group-hover:text-white">
                    {{ $currentTickets }}
                </p>
            </a>

            {{-- Available --}}
            <a href="{{ $availableUrl }}"
               class="group flex min-w-0 flex-col gap-2 rounded-2xl border border-line bg-[#F9FAFC] p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:bg-primary active:scale-[0.97] dark:bg-[#1C1C1E]">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-bold leading-[18px] text-ink group-hover:text-white">
                        Available
                    </span>
                    <svg class="size-6 shrink-0 text-warn group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/>
                        <path d="M9.5 10.5l.8 1.6 1.7.25-1.25 1.2.3 1.75-1.55-.82-1.55.82.3-1.75-1.25-1.2 1.7-.25.8-1.6Z"/>
                    </svg>
                </div>
                <p class="font-heading text-[32px] font-bold leading-10 tracking-[-0.5px] text-ink group-hover:text-white">
                    {{ $availableTickets }}
                </p>
            </a>

            {{-- Closed (weekly) --}}
            <a href="{{ $closedUrl }}"
               class="group flex min-w-0 flex-col gap-2 rounded-2xl border border-line bg-[#F9FAFC] p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:bg-primary active:scale-[0.97] dark:bg-[#1C1C1E]">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-bold leading-[18px] text-ink group-hover:text-white">
                        Closed (weekly)
                    </span>
                    <svg class="size-6 shrink-0 text-ok group-hover:text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <p class="font-heading text-[32px] font-bold leading-10 tracking-[-0.5px] text-ink group-hover:text-white">
                    {{ $closedWeekly }}
                </p>
            </a>
        </div>

        {{-- Main 2-Column Grid (672 + 24 + 324 -> 2/3 left + 1/3 right) --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- Left: My current tickets --}}
            <section class="flex flex-col gap-4 lg:col-span-2">
                <h3 class="font-heading text-xl font-semibold leading-7 text-ink">
                    My current tickets
                </h3>

                @forelse ($myTickets as $ticket)
                    @php
                        $priorityLabel = match ($ticket->priority) {
                            'critical' => 'Urgent',
                            'high'     => 'High',
                            default    => 'Normal',
                        };
                        $priorityClass = match ($ticket->priority) {
                            'critical' => 'bg-danger-bg text-danger',
                            'high'     => 'bg-warn-bg text-warn',
                            default    => 'bg-info-bg text-primary',
                        };
                        $statusLabel = match ($ticket->status) {
                            'under_repair' => 'Under Repair',
                            'claimed'      => 'Claimed',
                            default        => ucfirst($ticket->status),
                        };
                    @endphp

                    <article class="flex flex-col gap-4 rounded-2xl border border-line bg-[#F9FAFC] p-6 shadow-xs dark:bg-[#1C1C1E]">
                        {{-- Row 1: Code + Chips + Claimed time --}}
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-heading text-base font-semibold leading-6 text-ink">
                                    {{ $ticket->tracking_code }}
                                </span>

                                {{-- Priority Chip --}}
                                <span class="inline-flex h-[30px] items-center gap-1 whitespace-nowrap rounded-full px-2 text-[13px] font-semibold leading-[18px] {{ $priorityClass }}">
                                    @if ($ticket->priority === 'critical')
                                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                            <path d="M12 5v9M12 18.5v.01"/>
                                        </svg>
                                    @elseif ($ticket->priority === 'high')
                                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                                        </svg>
                                    @else
                                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M12 16v-4M12 8h.01"/>
                                        </svg>
                                    @endif
                                    {{ $priorityLabel }}
                                </span>

                                {{-- Status Chip --}}
                                <span class="inline-flex h-[30px] items-center gap-1 whitespace-nowrap rounded-full bg-info-bg px-2 text-[13px] font-semibold leading-[18px] text-primary">
                                    @if ($ticket->status === 'under_repair')
                                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26"/>
                                        </svg>
                                    @else
                                        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z"/>
                                        </svg>
                                    @endif
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <span class="text-[13px] font-medium leading-[18px] text-muted">
                                @if ($ticket->claimed_at)
                                    Claimed {{ $ticket->claimed_at->diffForHumans() }}
                                @else
                                    Reported {{ $ticket->created_at?->diffForHumans() }}
                                @endif
                            </span>
                        </div>

                        {{-- Row 2: Device + Category left | View Ticket button right --}}
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-col">
                                <span class="text-[15px] leading-[22px] text-ink">
                                    {{ $ticket->device?->asset_tag ?? 'Unknown PC' }}
                                    @if ($ticket->device?->location)
                                        · {{ $ticket->device->location }}
                                    @endif
                                </span>
                                <span class="text-[13px] font-medium leading-[18px] text-muted">
                                    {{ $ticket->category ?? $ticket->reported_issue ?? 'Hardware Fault' }}
                                </span>
                            </div>

                            <a href="{{ \App\Filament\Resources\Tickets\TicketResource::getUrl('view', ['record' => $ticket]) }}"
                               class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-xs font-semibold text-white transition duration-200 hover:bg-primary-hover active:scale-95">
                                View Ticket
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-line bg-[#F9FAFC] p-8 text-center shadow-xs dark:bg-[#1C1C1E]">
                        <p class="font-heading text-base font-semibold text-ink">No active tickets assigned to you</p>
                        <p class="mt-1 text-sm text-muted">Check Available Tickets to claim a new work order.</p>
                    </div>
                @endforelse
            </section>

            {{-- Right: Online technicians --}}
            <aside class="flex flex-col">
                <div class="flex flex-col gap-4 rounded-2xl border border-line bg-[#F9FAFC] p-6 shadow-xs dark:bg-[#1C1C1E]">
                    <h3 class="font-heading text-xl font-semibold leading-7 text-ink">
                        Online technicians
                    </h3>

                    <div class="flex flex-col gap-4">
                        @forelse ($onlineTechnicians as $tech)
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-line text-[13px] font-semibold text-ink">
                                        {{ $tech->initials }}
                                    </span>
                                    <div class="flex flex-col min-w-0">
                                        <span class="truncate text-[15px] font-semibold leading-5 text-ink">
                                            {{ $tech->full_name }}
                                        </span>
                                        <span class="text-[13px] font-medium leading-[18px] text-muted">
                                            {{ $tech->active_tickets_count }} {{ \Illuminate\Support\Str::plural('ticket', $tech->active_tickets_count) }}
                                        </span>
                                    </div>
                                </div>

                                <span class="inline-flex h-[26px] shrink-0 items-center gap-1.5 rounded-full bg-ok-bg px-2 text-[13px] font-semibold leading-[18px] text-ok">
                                    <span class="size-2 rounded-full bg-ok"></span>
                                    Online
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-muted">No technicians online in the last {{ \App\Models\User::ONLINE_WINDOW_MINUTES }} minutes.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>

        {{-- Operations Analytics (Avg Resolution, Category Breakdown, Top Workstations) --}}
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            {{-- Avg Resolution Time & Low Stock --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-line bg-[#F9FAFC] p-6 shadow-xs dark:bg-[#1C1C1E]">
                <div>
                    <p class="text-[15px] font-semibold leading-5 text-muted">Avg Resolution Time</p>
                    <p class="font-heading mt-2 text-4xl font-semibold tracking-tight text-ink">
                        {{ $avgResolutionLabel }}
                    </p>
                    <p class="mt-1 text-xs text-muted">From report escalation to closed repair log</p>
                </div>

                <a href="{{ $sparePartsUrl }}"
                   class="flex items-center justify-between rounded-lg border border-line bg-page px-4 py-3 transition hover:border-primary/40">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Low / Out-of-Stock Parts</p>
                        <p class="font-heading text-xl font-semibold {{ $lowStockPartsCount > 0 ? 'text-danger' : 'text-ok' }}">
                            {{ $lowStockPartsCount }} {{ \Illuminate\Support\Str::plural('item', $lowStockPartsCount) }}
                        </p>
                    </div>
                    <span class="text-xs font-semibold text-primary">Manage &rarr;</span>
                </a>
            </div>

            {{-- Tickets by Category --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-line bg-[#F9FAFC] p-6 shadow-xs dark:bg-[#1C1C1E]">
                <h3 class="font-heading text-lg font-semibold text-ink">Tickets by Category</h3>
                @forelse ($categoryBreakdown as $row)
                    @php $pct = round(($row->total / $categoryTotal) * 100); @endphp
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="truncate text-ink">{{ $row->category }}</span>
                            <span class="text-muted">{{ $row->total }} ({{ $pct }}%)</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-page">
                            <div class="h-full rounded-full bg-primary" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-muted">No categorized tickets yet.</p>
                @endforelse
            </div>

            {{-- Top Faulty Workstations --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-line bg-[#F9FAFC] p-6 shadow-xs dark:bg-[#1C1C1E]">
                <h3 class="font-heading text-lg font-semibold text-ink">Top Workstations by Tickets</h3>
                <div class="flex flex-col divide-y divide-line">
                    @forelse ($topWorkstations as $station)
                        <div class="flex items-center justify-between py-2 first:pt-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $station->asset_tag }}</p>
                                <p class="truncate text-xs text-muted">{{ $station->location }}</p>
                            </div>
                            <span class="rounded-full bg-page px-2.5 py-0.5 text-xs font-semibold text-ink">
                                {{ $station->tickets_count }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-muted">No workstations registered yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
