<div class="flex min-h-dvh flex-col">
    <!-- 3.1 Nav bar -->
    <header class="flex h-14 shrink-0 items-center bg-[#437F97] px-5 text-white">
        <a href="{{ \Illuminate\Support\Facades\Route::has('mobile.demo') ? route('mobile.demo') : route('home') }}" aria-label="Back" class="flex size-8 items-center justify-center rounded-lg hover:bg-white/10">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
        </a>
        <h1 class="font-display flex-1 pr-8 text-center text-xl font-bold leading-7 tracking-[-0.5px]">
            NFC Scanned
        </h1>
    </header>

    @if (! $device)
        <!-- Unknown NFC Tag Fallback -->
        <div class="flex flex-1 flex-col items-center justify-center px-6 text-center">
            <div class="mb-4 flex size-20 items-center justify-center rounded-full bg-[#AC0000]/10 text-[#AC0000]">
                <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6M9 9l6 6"/>
                </svg>
            </div>
            <h2 class="font-display text-2xl font-bold text-[#12263A]">Device Not Found</h2>
            <p class="mt-2 text-sm text-[#64748B]">
                No registered workstation matches NFC tag <span class="font-mono font-semibold text-[#12263A]">{{ $nfcUid }}</span>.
            </p>
            @if (\Illuminate\Support\Facades\Route::has('mobile.demo'))
                <a href="{{ route('mobile.demo') }}" class="mt-6 inline-flex h-12 items-center justify-center rounded-2xl bg-[#437F97] px-6 text-sm font-bold text-white">
                    Select a Demo Workstation
                </a>
            @endif
        </div>
    @else
        <!-- 3.10 + 3.8 Device Identity -->
        <section class="flex flex-col items-center px-6 pb-6 pt-7 text-center">
            <!-- Computer Icon (#AC0000 at 80% opacity) -->
            <div class="flex size-20 items-center justify-center text-[#AC0000]/80">
                <svg class="size-20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 3H4c-1.103 0-2 .897-2 2v11c0 1.103.897 2 2 2h7v2H8v2h8v-2h-3v-2h7c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2zM4 14V5h16l.002 9H4z"/>
                </svg>
            </div>

            <h2 class="font-display mt-2 text-[36px] font-bold leading-10 tracking-[-1.25px] text-black">
                PC No. {{ $device->asset_tag }}
            </h2>

            <p class="mt-2 text-sm font-medium leading-5 text-[#64748B]">
                {{ $device->location }}
            </p>

            <!-- Status Pill -->
            @php
                $statusConfig = match($device->status) {
                    'operational' => ['bg' => 'bg-[#22C55E]', 'label' => 'Operational'],
                    'under_maintenance' => ['bg' => 'bg-[#B45309]', 'label' => 'Under Maintenance'],
                    default => ['bg' => 'bg-[#AC0000]', 'label' => 'Decommissioned'],
                };
            @endphp
            <span class="mt-3 inline-flex h-7 items-center gap-1.5 rounded-full {{ $statusConfig['bg'] }} px-3.5 text-sm font-medium text-white">
                <span class="size-2 rounded-full bg-white"></span>
                {{ $statusConfig['label'] }}
            </span>
        </section>

        <!-- Active Ticket Notice (if currently awaiting/under repair) -->
        @if ($device->activeTicket)
            <div class="mx-6 mb-4 rounded-2xl border border-[#AC0000]/30 bg-white/80 p-3.5 text-left">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#AC0000]">Active Repair Ticket</span>
                    <span class="rounded-full bg-[#437F97] px-2.5 py-0.5 text-[11px] font-semibold text-white">
                        {{ $device->activeTicket->tracking_code }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-[#64748B]">
                    Status: <strong class="capitalize text-[#12263A]">{{ str_replace('_', ' ', $device->activeTicket->status) }}</strong>
                    @if ($device->activeTicket->reported_issue)
                        — {{ Str::limit($device->activeTicket->reported_issue, 60) }}
                    @endif
                </p>
                <a href="{{ route('mobile.track', $device->activeTicket->tracking_code) }}"
                   class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-[#437F97] hover:underline">
                    Track Live Status &rarr;
                </a>
            </div>
        @endif

        <!-- 3.9 Hardware Specifications Card -->
        @php
            $specs = $device->specifications ?? [];
            $specRows = [
                ['label' => 'CPU', 'value' => $specs['cpu'] ?? 'Not specified', 'icon' => 'cpu'],
                ['label' => 'RAM', 'value' => $specs['ram'] ?? 'Not specified', 'icon' => 'ram'],
                ['label' => 'GPU', 'value' => $specs['gpu'] ?? 'Not specified', 'icon' => 'gpu'],
                ['label' => 'OS', 'value' => $specs['os'] ?? 'Not specified', 'icon' => 'os'],
                ['label' => 'PORT', 'value' => $specs['ports'] ?? ($specs['port'] ?? 'HDMI / USB 3.0'), 'icon' => 'port'],
            ];
        @endphp

        <section class="mx-6 rounded-2xl bg-[#437F97] p-5">
            <h3 class="font-display mb-2 text-sm font-bold uppercase tracking-wide text-[#E2E8F0]">
                Hardware Specifications
            </h3>
            <dl class="text-sm">
                @foreach ($specRows as $row)
                    <div class="flex min-h-12 items-center gap-3 {{ ! $loop->last ? 'border-b border-[#F8FAFC]/80' : '' }} py-2">
                        <span class="shrink-0 text-[#E2E8F0]">
                            @if ($row['icon'] === 'cpu')
                                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2M15 20v2M2 15h2M2 9h2M20 15h2M20 9h2M9 2v2M9 20v2"/></svg>
                            @elseif ($row['icon'] === 'ram')
                                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M6 19v-3M10 19v-3M14 19v-3M18 19v-3M8 11V9M16 11V9M12 11V9M2 15h20M2 7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2Z"/></svg>
                            @elseif ($row['icon'] === 'gpu')
                                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2 21V3M2 5h18a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2.26M7 17v3a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-3"/><circle cx="16" cy="11" r="2"/><circle cx="8" cy="11" r="2"/></svg>
                            @elseif ($row['icon'] === 'os')
                                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M10 4v4M2 8h20M6 4v16"/></svg>
                            @else
                                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M22 9a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h1l2 2h12l2-2h1a1 1 0 0 0 1-1Z"/><path d="M7.5 12h9"/></svg>
                            @endif
                        </span>
                        <dt class="w-12 shrink-0 font-medium text-[#E2E8F0]">{{ $row['label'] }}</dt>
                        <dd class="flex-1 text-right font-medium text-[#F8FAFC]">{{ is_array($row['value']) ? implode(', ', $row['value']) : $row['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <!-- 3.7 Actions -->
        <div class="mt-auto flex flex-col gap-3 px-6 pb-10 pt-8">
            @if ($device->status === 'decommissioned')
                <div class="rounded-2xl border border-[#AC0000]/30 bg-white/80 px-4 py-3 text-center">
                    <p class="font-display text-sm font-bold text-[#AC0000]">Workstation Out of Service</p>
                    <p class="mt-0.5 text-xs text-[#64748B]">
                        This device is decommissioned and cannot accept new fault reports.
                    </p>
                </div>
            @else
                <a href="{{ route('mobile.chat', $device->nfc_tag_uid) }}"
                   class="font-display flex h-14 items-center justify-center rounded-2xl border-2 border-[#437F97] bg-[#437F97] text-base font-bold text-white transition hover:bg-transparent hover:text-[#437F97] active:scale-[0.99]">
                    {{ $device->activeTicket ? 'Continue Support Chat' : 'Report an Issue' }}
                </a>
            @endif
            <a href="{{ route('mobile.history', $device->nfc_tag_uid) }}"
               class="flex h-12 items-center justify-center rounded-2xl border-2 border-[#437F97] text-[15px] font-semibold text-[#437F97] transition hover:bg-[#437F97] hover:text-white active:scale-[0.99]">
                View Repair History
            </a>
        </div>
    @endif
</div>
