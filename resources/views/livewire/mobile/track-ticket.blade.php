<div wire:poll.10s
     x-data
     x-init="
         if (window.Echo) {
             window.Echo.channel('ticket.{{ $ticket->tracking_code }}')
                 .listen('TicketUpdated', () => $wire.$refresh());
         }
     "
     class="flex min-h-dvh flex-col bg-[#D7EBF4]">
    <header class="flex h-14 shrink-0 items-center bg-[#437F97] px-5 text-white">
        <a href="{{ route('mobile.scan', $ticket->device?->nfc_tag_uid) }}" aria-label="Back" class="flex size-8 items-center justify-center rounded-lg hover:bg-white/10">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
        </a>
        <h1 class="font-display flex-1 pr-8 text-center text-xl font-bold">Ticket Status</h1>
    </header>

    <div class="flex flex-1 flex-col px-6 py-6">
        <div class="rounded-2xl bg-[#437F97] p-5 text-white">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#E2E8F0]">Tracking Code</p>
            <p class="font-display mt-1 text-3xl font-bold">{{ $ticket->tracking_code }}</p>
            <p class="mt-2 text-sm text-[#F8FAFC]">PC No. {{ $ticket->device?->asset_tag }} · {{ $ticket->device?->location }}</p>
        </div>

        @if ($ticket->status === 'cancelled')
            <div class="mt-6 rounded-2xl border border-[#AC0000]/30 bg-white p-5 text-center">
                <p class="font-display text-lg font-bold text-[#AC0000]">Ticket Cancelled</p>
                <p class="mt-1 text-sm text-[#64748B]">Please tap the NFC tag again if the issue persists.</p>
            </div>
        @else
            <ol class="mt-6 flex flex-col gap-0">
                @foreach ($steps as $key => $label)
                    @php $done = $loop->index <= $currentIndex; @endphp
                    <li class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <span class="flex size-9 items-center justify-center rounded-full border-2 text-sm font-bold
                                {{ $done ? 'border-[#437F97] bg-[#437F97] text-white' : 'border-[#A9C6D8] bg-white text-[#94A3B8]' }}">
                                {{ $done ? '✓' : $loop->iteration }}
                            </span>
                            @unless ($loop->last)
                                <span class="h-10 w-0.5 {{ $loop->index < $currentIndex ? 'bg-[#437F97]' : 'bg-[#A9C6D8]' }}"></span>
                            @endunless
                        </div>
                        <div class="pt-1.5">
                            <p class="font-display text-base font-bold {{ $done ? 'text-[#12263A]' : 'text-[#94A3B8]' }}">{{ $label }}</p>
                            @if ($key === 'open')
                                <p class="text-xs text-[#64748B]">{{ $ticket->created_at?->format('M d, g:i A') }}</p>
                            @elseif ($key === 'claimed' && $ticket->claimed_at)
                                <p class="text-xs text-[#64748B]">{{ $ticket->claimed_at->format('M d, g:i A') }}@if ($ticket->technician) · {{ \Illuminate\Support\Str::before($ticket->technician->full_name, ' ') }}@endif</p>
                            @elseif ($key === 'resolved' && $ticket->resolved_at)
                                <p class="text-xs text-[#64748B]">{{ $ticket->resolved_at->format('M d, g:i A') }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif

        <p class="mt-auto pt-8 text-center text-xs text-[#64748B]">This page refreshes automatically every 10 seconds.</p>
    </div>
</div>