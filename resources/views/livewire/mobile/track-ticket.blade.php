<div wire:poll.10s class="flex min-h-dvh flex-col bg-[#EBEDF2] dark:bg-[#000000]">
    <!-- Apple Translucent Nav Bar -->
    <header class="apple-nav sticky top-0 z-20 flex h-14 shrink-0 items-center px-4 pr-14">
        <a href="{{ route('mobile.scan', $ticket->device?->nfc_tag_uid) }}" aria-label="Back"
           class="fish-squash flex items-center gap-0.5 text-[15px] font-medium text-[#437F97] dark:text-[#7CC0D8]">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            <span>Back</span>
        </a>
        <h1 class="font-display flex-1 pr-6 text-center text-[17px] font-semibold tracking-tight text-[#1C1C1E] dark:text-[#F2F2F7]">
            Ticket Status
        </h1>
    </header>

    <div class="flex flex-1 flex-col px-4 py-6">
        <!-- Tracking Card + Copy Pill -->
        <div class="rounded-3xl bg-gradient-to-br from-[#437F97] to-[#2C5A6C] p-5 text-white shadow-lg"
             x-data="{ copied: false }">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-white/75">Tracking Code</p>
                <button type="button"
                        @click="navigator.clipboard?.writeText('{{ $ticket->tracking_code }}'); copied = true; setTimeout(() => copied = false, 1600)"
                        class="fish-squash rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-sm hover:bg-white/25">
                    <span x-text="copied ? 'Copied!' : 'Copy Code'"></span>
                </button>
            </div>
            <p class="font-display mt-1 text-3xl font-bold tracking-tight">{{ $ticket->tracking_code }}</p>
            <p class="mt-2 text-sm text-white/90">
                PC No. {{ $ticket->device?->asset_tag }} · {{ $ticket->device?->location }}
            </p>
        </div>

        @if ($ticket->status === 'cancelled')
            <div class="apple-card mt-5 rounded-3xl border-[#FF3B30]/25 p-6 text-center">
                <p class="font-display text-lg font-bold text-[#FF3B30]">Ticket Cancelled</p>
                <p class="mt-1 text-sm text-[#6E6E73]">Please tap the NFC tag again if the issue persists.</p>
            </div>
        @else
            <div class="apple-card mt-5 rounded-3xl p-5">
                <ol class="flex flex-col gap-0">
                    @foreach ($steps as $key => $label)
                        @php
                            $done = $loop->index <= $currentIndex;
                            $isCurrent = $loop->index === $currentIndex && $ticket->status !== 'resolved';
                        @endphp
                        <li class="flex gap-4">
                            <div class="flex flex-col items-center">
                                <span class="relative flex size-9 items-center justify-center rounded-full border-2 text-sm font-bold transition-all duration-300
                                    {{ $done ? 'border-[#437F97] bg-[#437F97] text-white shadow-xs' : 'border-[#E5E5EA] bg-[#F2F2F7] text-[#8E8E93]' }}
                                    {{ $isCurrent ? 'ring-4 ring-[#437F97]/20' : '' }}">
                                    {{ $done ? '✓' : $loop->iteration }}
                                </span>
                                @unless ($loop->last)
                                    <span class="h-10 w-0.5 transition-colors duration-300 {{ $loop->index < $currentIndex ? 'bg-[#437F97]' : 'bg-[#E5E5EA]' }}"></span>
                                @endunless
                            </div>
                            <div class="pt-1.5">
                                <p class="font-display text-[15px] font-semibold {{ $done ? 'text-[#1C1C1E] dark:text-[#F2F2F7]' : 'text-[#8E8E93]' }}">{{ $label }}</p>
                                @if ($key === 'open')
                                    <p class="text-xs text-[#6E6E73]">{{ $ticket->created_at?->format('M d, g:i A') }}</p>
                                @elseif ($key === 'claimed' && $ticket->claimed_at)
                                    <p class="text-xs text-[#6E6E73]">{{ $ticket->claimed_at->format('M d, g:i A') }}@if ($ticket->technician) · {{ \Illuminate\Support\Str::before($ticket->technician->full_name, ' ') }}@endif</p>
                                @elseif ($key === 'resolved' && $ticket->resolved_at)
                                    <p class="text-xs text-[#6E6E73]">{{ $ticket->resolved_at->format('M d, g:i A') }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        <div class="mt-auto flex items-center justify-center gap-2 pt-8 text-xs text-[#8E8E93]">
            <span class="size-2 animate-pulse rounded-full bg-[#34C759]"></span>
            <span>Live status · refreshes every 10 seconds</span>
        </div>
    </div>
</div>
