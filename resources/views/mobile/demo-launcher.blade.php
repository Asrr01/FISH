@component('layouts.mobile', ['title' => 'F.I.S.H. — NFC Demo Launcher'])
    <header class="apple-nav sticky top-0 z-20 flex h-14 shrink-0 items-center justify-between px-4 pr-14">
        <div class="flex items-center gap-2.5">
            <img src="{{ asset('fish-logo.png') }}" alt="FISH" class="size-7 rounded-lg bg-[#437F97]/10 p-1 object-contain">
            <span class="font-display text-[17px] font-semibold tracking-tight text-[#1C1C1E] dark:text-[#F2F2F7]">NFC Simulator</span>
        </div>
        <a href="/admin"
           class="fish-squash rounded-full bg-[#437F97]/12 px-3 py-1 text-xs font-semibold text-[#437F97] hover:bg-[#437F97] hover:text-white dark:text-[#7CC0D8]">
            Admin
        </a>
    </header>

    <div class="flex flex-1 flex-col px-4 py-5">
        <div class="px-1">
            <h1 class="font-display text-[28px] font-bold tracking-tight text-[#1C1C1E] dark:text-[#F2F2F7]">Workstations</h1>
            <p class="mt-0.5 text-[13px] text-[#6E6E73] dark:text-[#98989D]">
                Tap any registered station below to simulate scanning its NFC tag.
            </p>
        </div>

        <div class="apple-card mt-4 divide-y divide-[#3C3C43]/10 overflow-hidden rounded-2xl dark:divide-white/10">
            @foreach ($devices as $device)
                <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}"
                   class="fish-squash flex items-center justify-between px-4 py-3.5 transition hover:bg-black/5 dark:hover:bg-white/5">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-display text-[15px] font-semibold text-[#1C1C1E] dark:text-[#F2F2F7]">{{ $device->asset_tag }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold capitalize
                                {{ $device->status === 'operational'
                                    ? 'bg-[#34C759]/15 text-[#1B7A34]'
                                    : ($device->status === 'decommissioned' ? 'bg-[#FF3B30]/12 text-[#C62828]' : 'bg-[#FF9500]/15 text-[#B45309]') }}">
                                {{ str_replace('_', ' ', $device->status) }}
                            </span>
                        </div>
                        <p class="mt-0.5 truncate text-xs text-[#6E6E73]">{{ $device->location }} · {{ $device->device_type }}</p>
                        <p class="mt-0.5 font-mono text-[10px] text-[#8E8E93]">{{ $device->nfc_tag_uid }}</p>
                    </div>
                    <svg class="size-4 shrink-0 text-[#C7C7CC]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </a>
            @endforeach
        </div>
    </div>
@endcomponent
