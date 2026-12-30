<div class="relative flex min-h-dvh flex-col bg-[#D7EBF4]"
     @if($ticket) wire:poll.10s="refreshTicketStatus" @endif>

    <!-- 3.2 Chat Header -->
    <header class="flex h-[84px] shrink-0 items-center gap-3 bg-[#437F97] px-3 text-white">
        <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}" aria-label="Back" class="flex size-9 shrink-0 items-center justify-center rounded-lg hover:bg-white/10">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
        </a>

        @if ($ticket && $ticket->technician)
            <!-- Technician Chat Header -->
            <div class="flex size-12 shrink-0 items-center justify-center rounded-full border-[1.5px] border-[#AC0000] bg-[#D9D9D9] text-[#AC0000]">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <h1 class="font-display truncate text-lg font-bold leading-6 tracking-[-0.3px] text-white">
                        {{ $ticket->technician->full_name }}
                    </h1>
                    <span class="size-2.5 shrink-0 rounded-full bg-[#22C55E]" title="Online"></span>
                </div>
                <p class="text-xs font-semibold text-white/80">Technical Support · {{ $ticket->tracking_code }}</p>
            </div>
        @else
            <!-- Standard PC Chat Header -->
            <div class="flex size-12 shrink-0 items-center justify-center text-[#AC0000]/80">
                <svg class="size-12" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 3H4c-1.103 0-2 .897-2 2v11c0 1.103.897 2 2 2h7v2H8v2h8v-2h-3v-2h7c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2zM4 14V5h16l.002 9H4z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h1 class="font-display truncate text-xl font-bold leading-7 tracking-[-0.5px] text-white">
                    PC No. {{ $device->asset_tag }}
                </h1>
                <div class="h-0.5 w-24 bg-[#AC0000]/70 rounded-full"></div>
                <p class="mt-0.5 text-xs text-white/80">F.I.S.H. AI Hardware Triage</p>
            </div>
        @endif
    </header>

    @if ($viewState === 'resolved')
        <!-- Screen 11: Issue Resolved (3.12) -->
        <div class="flex flex-1 flex-col items-center justify-center px-6 py-10 text-center">
            <div class="flex size-20 items-center justify-center rounded-full bg-[#22C55E]/15 text-[#22C55E]">
                <svg class="size-14" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"/>
                </svg>
            </div>

            <h2 class="font-display mt-5 text-2xl font-bold tracking-tight text-black">
                Glad we could help!
            </h2>
            <p class="mt-1 text-xs font-medium text-[#64748B]">
                Issue resolved via self-service triage
            </p>

            <!-- Steps That Worked Card -->
            <div class="mt-6 w-full rounded-[10px] border border-[#AC0000] bg-[#437F97] p-4 text-left">
                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-white">
                    Steps That Worked:
                </h3>
                <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-white/95">
                    {{ Str::limit($lastAiMessage ?: 'Self-service troubleshooting completed.', 220) }}
                </div>
            </div>

            <p class="mt-6 text-xs font-medium text-[#12263A]">
                Did the issue return?
                <button wire:click="reopenReport" class="font-bold text-[#0A40C0] underline hover:opacity-80">
                    Reopen Report
                </button>
            </p>

            <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}"
               class="font-display mt-6 flex h-14 w-full items-center justify-center rounded-2xl bg-[#437F97] text-base font-bold text-white transition hover:opacity-90">
                Done
            </a>
        </div>
    @else
        <!-- Chat Body -->
        <div class="relative flex flex-1 flex-col justify-between overflow-hidden">
            <!-- Watermark fish behind chat (45% opacity as in spec 3.3) -->
            <img src="{{ asset('fish-logo.png') }}"
                 alt=""
                 class="pointer-events-none absolute bottom-16 left-1/2 -translate-x-1/2 w-64 opacity-15 select-none" />

            <div class="relative z-10 flex flex-1 flex-col gap-4 overflow-y-auto px-4 py-5">
                @if ($ticket && $ticket->technician)
                    <div class="my-1 text-center text-xs font-bold text-[#64748B]">
                        You are now chatting with our technician ({{ $ticket->technician->full_name }})
                    </div>
                @endif

                @foreach ($messages as $msg)
                    @if ($msg['sender'] === 'user')
                        <div class="flex flex-col items-end">
                            <div class="max-w-[78%] rounded-[10px] bg-[#639BB6] px-3.5 py-2.5 text-sm font-medium leading-snug text-white">
                                {{ $msg['message'] }}
                            </div>
                            <span class="mt-1 text-[10px] text-[#64748B]">{{ $msg['time'] }}</span>
                        </div>
                    @else
                        <div class="flex flex-col items-start">
                            <div class="max-w-[85%] whitespace-pre-line rounded-[10px] bg-[#CFCFCF] px-3.5 py-2.5 text-sm font-medium leading-relaxed text-[#12263A]">
                                {{ $msg['message'] }}
                            </div>
                            <span class="mt-1 text-[10px] text-[#64748B]">
                                {{ $msg['sender'] === 'technician' ? 'Technician' : 'F.I.S.H. AI' }} · {{ $msg['time'] }}
                            </span>
                        </div>
                    @endif
                @endforeach

                <!-- Loading indicator while AI thinks -->
                <div wire:loading wire:target="sendMessage,pickQuickReply" class="flex items-start">
                    <div class="rounded-[10px] bg-[#CFCFCF] px-4 py-2.5 text-sm font-medium text-[#64748B]">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="size-2 animate-bounce rounded-full bg-[#437F97]"></span>
                            <span class="size-2 animate-bounce rounded-full bg-[#437F97] [animation-delay:0.15s]"></span>
                            <span class="size-2 animate-bounce rounded-full bg-[#437F97] [animation-delay:0.3s]"></span>
                            Analyzing hardware issue...
                        </span>
                    </div>
                </div>
            </div>

            <!-- Screen 3: Quick Replies (shown before first user message) -->
            @if (! $hasUserMessage && $viewState === 'chat')
                <div class="relative z-10 grid grid-cols-3 gap-2.5 px-4 pb-4">
                    <button wire:click="pickQuickReply('Monitor not working.')"
                            class="flex min-h-[45px] items-center justify-center rounded-[10px] border-2 border-[#437F97] bg-white/90 px-2 py-2 text-center text-xs font-bold leading-tight text-[#437F97] transition hover:bg-[#437F97] hover:text-white">
                        Monitor not working.
                    </button>
                    <button wire:click="pickQuickReply('Audio not working.')"
                            class="flex min-h-[45px] items-center justify-center rounded-[10px] border-2 border-[#437F97] bg-white/90 px-2 py-2 text-center text-xs font-bold leading-tight text-[#437F97] transition hover:bg-[#437F97] hover:text-white">
                        Audio not working.
                    </button>
                    <button wire:click="pickQuickReply('Other issues.')"
                            class="flex min-h-[45px] items-center justify-center rounded-[10px] border-2 border-[#437F97] bg-white/90 px-2 py-2 text-center text-xs font-bold leading-tight text-[#437F97] transition hover:bg-[#437F97] hover:text-white">
                        Other issues.
                    </button>
                </div>
            @endif

            <!-- Screen 5: Triage Action Buttons (after AI gives steps, before escalation) -->
            @if ($hasAiTriageReply && ! $ticket && $viewState === 'chat')
                <div class="relative z-10 flex items-center justify-center gap-3 px-4 pb-4">
                    <button wire:click="markIssueFixed"
                            class="flex h-[46px] flex-1 items-center justify-center rounded-[10px] border-2 border-[#437F97] bg-white/90 px-3 text-xs font-bold text-[#437F97] transition hover:bg-[#437F97] hover:text-white">
                        Issue Fixed !
                    </button>
                    <button wire:click="openUserInfoModal"
                            class="flex h-[46px] flex-1 items-center justify-center rounded-[10px] border-2 border-[#8C262E] bg-[#8C262E] px-3 text-xs font-bold text-white transition hover:bg-transparent hover:text-[#8C262E]">
                        Request Technician
                    </button>
                </div>
            @endif

            <!-- Screen 8: Awaiting Repair Overlay (3.11) -->
            @if ($viewState === 'awaiting_repair' && $ticket)
                <div class="relative z-20 flex flex-col items-center justify-center bg-[#9F9F9F]/60 px-6 py-6 text-center backdrop-blur-xs">
                    <div class="flex size-16 items-center justify-center rounded-full bg-[#437F97] text-white shadow-md">
                        <img src="{{ asset('fish-logo.png') }}" alt="FISH" class="size-10 object-contain brightness-0 invert" />
                    </div>
                    <p class="mt-3 text-xs font-bold uppercase tracking-wider text-[#12263A]">
                        Awaiting Repair · {{ $ticket->tracking_code }}
                    </p>
                    <h3 class="font-display mt-1 text-xl font-bold leading-tight text-black">
                        Your report has been sent to our team!
                    </h3>
                    <p class="mt-1 text-xs font-semibold text-[#12263A]">
                        A technician has been notified in real time.
                    </p>
                    <div class="mt-4 flex gap-3">
                        <button wire:click="$set('viewState', 'chat')"
                                class="rounded-xl bg-[#437F97] px-4 py-2 text-xs font-bold text-white">
                            Keep Chat Open
                        </button>
                        <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}"
                           class="rounded-xl border border-[#437F97] bg-white px-4 py-2 text-xs font-bold text-[#437F97]">
                            Back to Device
                        </a>
                        <a href="{{ route('mobile.track', $ticket->tracking_code) }}"
                          class="rounded-xl border border-[#437F97] bg-white px-4 py-2 text-xs font-bold text-[#437F97]">
                             Track Status
                         </a>
                    </div>
                </div>
            @endif

            <!-- 3.3 Composer Bar -->
            @error('messageInput')
                <p class="relative z-10 px-4 pb-2 text-xs font-semibold text-[#AC0000]">{{ $message }}</p>
            @enderror
            <form wire:submit="sendMessage" class="relative z-10 flex h-[88px] shrink-0 items-center bg-[#437F97] px-4">
                <div class="flex h-[46px] w-full items-center rounded-[10px] border-2 border-[#437F97] bg-white pl-4 pr-2">
                    <input type="text"
                           wire:model="messageInput"
                           maxlength="{{ \App\Livewire\Mobile\TriageChat::MAX_MESSAGE_LENGTH }}"
                           placeholder="{{ $ticket ? 'Message the technician…' : 'Write a message.' }}"
                           class="w-full bg-transparent text-sm text-[#12263A] placeholder:text-[#64748B] focus:outline-none">
                    <button type="submit"
                            aria-label="Send"
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg text-[#AC0000] transition hover:bg-[#AC0000]/10">
                        <svg class="size-6" viewBox="0 0 24 24" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 2 11 13"/>
                            <path d="m22 2-7 20-4-9-9-4 20-7Z"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- 3.16 User Info Modal ("Before we begin...") -->
    @if ($showUserInfoModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-5">
            <div class="w-full max-w-[360px] rounded-2xl border-[5px] border-[#437F97] bg-[#639BB6] p-5 text-white shadow-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-base font-bold text-[#E2E8F0]">Before we send your report...</h3>
                    <button wire:click="$set('showUserInfoModal', false)" class="text-white/80 hover:text-white">✕</button>
                </div>
                <p class="mt-1 text-xs text-white/90">Optional: Enter your name or PC seat contact so our technician can find you.</p>

                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#E2E8F0]">Your Name</label>
                        <input type="text"
                               wire:model="reporterName"
                               maxlength="100"
                               placeholder="e.g. Juan Dela Cruz"
                               class="mt-1 h-9 w-full rounded-lg border-2 border-[#437F97] bg-white px-3 text-sm text-[#12263A] focus:outline-none">
                        @error('reporterName') <p class="mt-1 text-[11px] font-semibold text-[#AC0000]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#E2E8F0]">Email or Contact (Optional)</label>
                        <input type="text"
                               wire:model="reporterContact"
                               maxlength="100"
                               placeholder="e.g. juan@email.com or Seat 14"
                               class="mt-1 h-9 w-full rounded-lg border-2 border-[#437F97] bg-white px-3 text-sm text-[#12263A] focus:outline-none">
                        @error('reporterContact') <p class="mt-1 text-[11px] font-semibold text-[#AC0000]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-end gap-2">
                    <button wire:click="submitEscalation"
                            class="h-10 rounded-2xl bg-[#437F97] px-6 text-sm font-bold text-white transition hover:opacity-90">
                        Continue
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
