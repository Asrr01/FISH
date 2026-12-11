@component('layouts.mobile', ['title' => 'F.I.S.H. — NFC Demo Launcher'])
    <header class="flex h-14 shrink-0 items-center justify-between bg-[#437F97] px-5 text-white">
        <div class="flex items-center gap-2.5">
            <img src="{{ asset('public/fish-logo.png') }}" alt="FISH" class="size-7 rounded-md bg-white/90 p-0.5 object-contain">
            <h1 class="font-display text-lg font-bold tracking-[-0.5px]">F.I.S.H. NFC Simulator</h1>
        </div>
        <a href="/admin" class="rounded-lg bg-white/15 px-2.5 py-1 text-xs font-semibold hover:bg-white/25">
            Admin Panel →
        </a>
    </header>

    <div class="flex flex-1 flex-col px-5 py-6">
        <div class="rounded-2xl bg-[#437F97] p-4 text-white">
            <h2 class="font-display text-sm font-bold uppercase tracking-wide text-[#E2E8F0]">System Update Demo</h2>
            <p class="mt-1 text-xs leading-relaxed text-[#F8FAFC]">
                Select any registered workstation below to simulate tapping its physical NFC tag on a mobile phone.
            </p>
        </div>

        <div class="mt-5 flex flex-col gap-3">
            @foreach ($devices as $device)
                <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}"
                   class="flex items-center justify-between rounded-2xl border-2 border-[#437F97]/25 bg-white p-4 transition hover:border-[#437F97] active:scale-[0.99]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-display text-base font-bold text-[#12263A]">{{ $device->asset_tag }}</span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase
                                {{ $device->status === 'operational' ? 'bg-[#E3F4EA] text-[#1A7C4A]' : 'bg-[#FDF1E0] text-[#B45309]' }}">
                                {{ str_replace('_', ' ', $device->status) }}
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-[#64748B]">{{ $device->location }} · {{ $device->device_type }}</p>
                        <p class="mt-1 font-mono text-[10px] text-[#94A3B8]">NFC UID: {{ $device->nfc_tag_uid }}</p>
                    </div>
                    <span class="flex size-9 items-center justify-center rounded-xl bg-[#437F97] text-white">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
@endcomponent
