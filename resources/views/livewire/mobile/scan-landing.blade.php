<div class="flex min-h-dvh flex-col bg-[#EBEDF2] dark:bg-[#000000]">
    <!-- Apple Translucent Nav Bar -->
    <header class="apple-nav sticky top-0 z-20 flex h-14 shrink-0 items-center px-4 pr-14">
        <a href="{{ \Illuminate\Support\Facades\Route::has('mobile.demo') ? route('mobile.demo') : route('home') }}"
           aria-label="Back"
           class="fish-squash flex items-center gap-0.5 text-[15px] font-medium text-[#437F97] dark:text-[#7CC0D8]">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            <span>Back</span>
        </a>
        <h1 class="font-display flex-1 pr-6 text-center text-[17px] font-semibold tracking-tight text-[#1C1C1E] dark:text-[#F2F2F7]">
            Workstation
        </h1>
    </header>

    @if (! $device)
        <!-- Unknown NFC Tag Fallback -->
        <div class="flex flex-1 flex-col items-center justify-center px-6 text-center">
            <div class="mb-4 flex size-16 items-center justify-center rounded-2xl bg-[#FF3B30]/12 text-[#FF3B30]">
                <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6M9 9l6 6"/>
                </svg>
            </div>
            <h2 class="font-display text-2xl font-bold tracking-tight text-[#1C1C1E]">Device Not Found</h2>
            <p class="mt-2 text-sm text-[#6E6E73]">
                No registered workstation matches NFC tag <span class="font-mono font-semibold text-[#1C1C1E]">{{ $nfcUid }}</span>.
            </p>
            @if (\Illuminate\Support\Facades\Route::has('mobile.demo'))
                <a href="{{ route('mobile.demo') }}"
                   class="fish-squash mt-6 inline-flex h-12 items-center justify-center rounded-full bg-[#437F97] px-6 text-sm font-semibold text-white shadow-sm">
                    Select a Demo Workstation
                </a>
            @endif
        </div>
    @else
        <!-- Workstation Identity Hero -->
        <section class="flex flex-col items-center px-5 pb-5 pt-7 text-center">
            <div class="apple-card flex size-16 items-center justify-center rounded-2xl text-[#437F97]">
                <svg class="size-9" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 3H4c-1.103 0-2 .897-2 2v11c0 1.103.897 2 2 2h7v2H8v2h8v-2h-3v-2h7c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2zM4 14V5h16l.002 9H4z"/>
                </svg>
            </div>

            <h2 class="font-display mt-3.5 text-[32px] font-bold leading-9 tracking-tight text-[#1C1C1E] dark:text-[#F2F2F7]">
                PC No. {{ $device->asset_tag }}
            </h2>

            <p class="mt-1 text-sm font-medium text-[#6E6E73] dark:text-[#98989D]">
                {{ $device->location }}
            </p>

            @php
                $statusConfig = match($device->status) {
                    'operational' => ['bg' => 'bg-[#34C759]/15 text-[#1B7A34]', 'dot' => 'bg-[#34C759]', 'label' => 'Operational'],
                    'under_maintenance' => ['bg' => 'bg-[#FF9500]/15 text-[#B45309]', 'dot' => 'bg-[#FF9500]', 'label' => 'Under Maintenance'],
                    default => ['bg' => 'bg-[#FF3B30]/12 text-[#C62828]', 'dot' => 'bg-[#FF3B30]', 'label' => 'Decommissioned'],
                };
            @endphp
            <span class="mt-3 inline-flex h-7 items-center gap-1.5 rounded-full {{ $statusConfig['bg'] }} px-3 text-xs font-semibold">
                <span class="size-2 rounded-full {{ $statusConfig['dot'] }}"></span>
                {{ $statusConfig['label'] }}
            </span>
        </section>

        <!-- Active Ticket Notice -->
        @if ($device->activeTicket)
            <div class="apple-card mx-4 mb-4 rounded-2xl border-[#FF3B30]/20 p-4 text-left">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#FF3B30]">Active Repair Ticket</span>
                    <span class="rounded-full bg-[#437F97]/12 px-2.5 py-0.5 text-[11px] font-semibold text-[#437F97]">
                        {{ $device->activeTicket->tracking_code }}
                    </span>
                </div>
                <p class="mt-1.5 text-xs text-[#6E6E73]">
                    Status: <strong class="capitalize text-[#1C1C1E]">{{ str_replace('_', ' ', $device->activeTicket->status) }}</strong>
                    @if ($device->activeTicket->reported_issue)
                        — {{ Str::limit($device->activeTicket->reported_issue, 60) }}
                    @endif
                </p>
                <a href="{{ route('mobile.track', $device->activeTicket->tracking_code) }}"
                   class="fish-squash mt-2.5 inline-flex items-center gap-1 text-xs font-semibold text-[#437F97] hover:underline">
                    Track Live Status &rarr;
                </a>
            </div>
        @endif

        <!-- iOS Grouped Inset Hardware Specifications -->
        @php
            $specs = $device->specifications ?? [];
            $specRows = [
                ['label' => 'CPU', 'value' => $specs['cpu'] ?? 'Not specified', 'icon' => 'cpu'],
                ['label' => 'RAM', 'value' => $specs['ram'] ?? 'Not specified', 'icon' => 'ram'],
                ['label' => 'GPU', 'value' => $specs['gpu'] ?? 'Not specified', 'icon' => 'gpu'],
                ['label' => 'OS', 'value' => $specs['os'] ?? 'Not specified', 'icon' => 'os'],
                ['label' => 'Port', 'value' => $specs['ports'] ?? ($specs['port'] ?? 'HDMI / USB 3.0'), 'icon' => 'port'],
            ];
        @endphp

        <div class="px-4">
            <p class="mb-2 px-1 text-[11px] font-semibold uppercase tracking-wider text-[#6E6E73]">
                Hardware Specifications
            </p>
            <section class="apple-card overflow-hidden rounded-2xl">
                <dl class="divide-y divide-[#3C3C43]/10">
                    @foreach ($specRows as $row)
                        <div class="flex items-center gap-3 px-4 py-3 text-[13px]">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#437F97]/10 text-[#437F97] dark:text-[#7CC0D8]">
                                @if ($row['icon'] === 'cpu')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></svg>
                                @elseif ($row['icon'] === 'ram')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="7" width="18" height="10" rx="2"/><path d="M7 11v2M11 11v2M15 11v2M17 11v2"/></svg>
                                @elseif ($row['icon'] === 'gpu')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="9" cy="12" r="2.5"/><path d="M15 10h4M15 14h4"/></svg>
                                @elseif ($row['icon'] === 'os')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/></svg>
                                @else
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 8h12l-2 8H8L6 8Z"/><path d="M10 12h4"/></svg>
                                @endif
                            </span>
                            <dt class="w-12 shrink-0 font-medium text-[#6E6E73] dark:text-[#98989D]">{{ $row['label'] }}</dt>
                            <dd class="flex-1 text-right font-medium text-[#1C1C1E] dark:text-[#F2F2F7]">{{ is_array($row['value']) ? implode(', ', $row['value']) : $row['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>

        <!-- Actions (#1 Toggle Squash + #5 Button to Progress) -->
        <div class="mt-auto flex flex-col gap-3 px-4 pb-8 pt-7">
            @if ($device->status === 'decommissioned')
                <div class="apple-card rounded-2xl border-[#FF3B30]/20 px-4 py-3.5 text-center">
                    <p class="font-display text-sm font-semibold text-[#FF3B30]">Workstation Out of Service</p>
                    <p class="mt-0.5 text-xs text-[#6E6E73]">
                        This device is decommissioned and cannot accept new fault reports.
                    </p>
                </div>
            @else
                <a href="{{ route('mobile.chat', $device->nfc_tag_uid) }}"
                   x-data="{ going: false }"
                   @click="going = true"
                   :class="going ? 'mx-auto w-48' : 'w-full'"
                   class="fish-squash font-display flex h-13 items-center justify-center gap-2 rounded-full bg-[#437F97] text-[15px] font-semibold text-white shadow-sm transition-all duration-300 hover:bg-[#35697E]">
                    <svg x-show="going" style="display: none;" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/>
                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/>
                    </svg>
                    <span x-text="going ? 'Opening AI...' : '{{ $device->activeTicket ? 'Continue Support Chat' : 'Report an Issue' }}'"></span>
                </a>
            @endif
            <a href="{{ route('mobile.history', $device->nfc_tag_uid) }}"
               class="fish-squash apple-card flex h-12 items-center justify-center rounded-full text-[15px] font-semibold text-[#437F97] dark:text-[#7CC0D8]">
                View Repair History
            </a>
        </div>
    @endif
</div>
