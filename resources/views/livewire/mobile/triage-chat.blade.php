<div class="relative flex min-h-dvh flex-col bg-[#EBEDF2] dark:bg-[#000000]"
     @if($ticket) wire:poll.5s="refreshTicketStatus" @endif>

    <!-- Apple Messages-Style Frosted Header -->
    <header class="apple-nav sticky top-0 z-20 flex h-16 shrink-0 items-center gap-2 px-4 pr-14">
        <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}" aria-label="Back"
           class="fish-squash flex items-center gap-0.5 text-[15px] font-medium text-[#437F97] dark:text-[#7CC0D8]">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </a>

        @if ($ticket && $ticket->technician)
            <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#437F97] text-xs font-bold text-white">
                {{ $ticket->technician->initials }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5">
                    <h1 class="font-display truncate text-[15px] font-semibold text-[#1C1C1E] dark:text-[#F2F2F7]">
                        {{ $ticket->technician->full_name }}
                    </h1>
                    <span class="size-2 shrink-0 rounded-full bg-[#34C759]" title="Online"></span>
                </div>
                <p class="text-[11px] font-medium text-[#6E6E73] dark:text-[#98989D]">Technical Support · {{ $ticket->tracking_code }}</p>
            </div>
        @else
            <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#437F97]/12 text-[#437F97] dark:text-[#7CC0D8]">
                <svg class="size-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 3H4c-1.103 0-2 .897-2 2v11c0 1.103.897 2 2 2h7v2H8v2h8v-2h-3v-2h7c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2zM4 14V5h16l.002 9H4z"/>
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="font-display truncate text-[15px] font-semibold text-[#1C1C1E] dark:text-[#F2F2F7]">
                    PC No. {{ $device->asset_tag }}
                </h1>
                <p class="text-[11px] font-medium text-[#6E6E73] dark:text-[#98989D]">F.I.S.H. AI Hardware Triage</p>
            </div>
        @endif
    </header>

    @if ($viewState === 'resolved')
        <div class="flex flex-1 flex-col items-center justify-center px-6 py-10 text-center">
            <div class="flex size-20 items-center justify-center rounded-full bg-[#34C759]/15 text-[#34C759]">
                <svg class="size-12" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"/>
                </svg>
            </div>

            <h2 class="font-display mt-5 text-2xl font-bold tracking-tight text-[#1C1C1E] dark:text-[#F2F2F7]">
                Glad we could help!
            </h2>
            <p class="mt-1 text-xs font-medium text-[#6E6E73] dark:text-[#98989D]">
                Issue resolved via self-service triage
            </p>

            <div class="apple-card mt-6 w-full rounded-2xl p-4 text-left">
                <h3 class="text-[11px] font-semibold uppercase tracking-wider text-[#437F97] dark:text-[#7CC0D8]">
                    Steps That Worked
                </h3>
                <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#1C1C1E] dark:text-[#F2F2F7]">
                    {{ Str::limit($lastAiMessage ?: 'Self-service troubleshooting completed.', 220) }}
                </div>
            </div>

            <p class="mt-6 text-xs font-medium text-[#6E6E73] dark:text-[#98989D]">
                Did the issue return?
                <button wire:click="reopenReport" class="font-semibold text-[#437F97] underline hover:opacity-80 dark:text-[#7CC0D8]">
                    Reopen Report
                </button>
            </p>

            <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}"
               class="fish-squash font-display mt-6 flex h-13 w-full items-center justify-center rounded-full bg-[#437F97] text-[15px] font-semibold text-white shadow-sm hover:bg-[#35697E]">
                Done
            </a>
        </div>
    @else
        <!-- Chat Body with Auto-Scroll -->
        <div class="relative flex flex-1 flex-col justify-between overflow-hidden"
             x-data="{
                 scrollBottom() {
                     this.$nextTick(() => {
                         if (this.$refs.chatScroll) {
                             this.$refs.chatScroll.scrollTop = this.$refs.chatScroll.scrollHeight;
                         }
                     });
                 }
             }"
             x-init="scrollBottom(); Livewire.hook('morph.updated', () => scrollBottom())">
            <img src="{{ asset('fish-logo.png') }}"
                 alt=""
                 class="pointer-events-none absolute bottom-20 left-1/2 w-56 -translate-x-1/2 opacity-[0.06] select-none" />

            <div x-ref="chatScroll" class="relative z-10 flex flex-1 flex-col gap-3.5 overflow-y-auto scroll-smooth px-4 py-5">
                @if ($ticket && $ticket->technician)
                    <div class="my-1 text-center text-[11px] font-semibold text-[#6E6E73] dark:text-[#98989D]">
                        Connected with {{ $ticket->technician->full_name }}
                    </div>
                @endif

                @foreach ($messages as $msg)
                    @if ($msg['sender'] === 'user')
                        <div class="flex flex-col items-end">
                            <div class="max-w-[78%] rounded-[20px] rounded-br-md bg-[#437F97] px-4 py-2.5 text-[14px] leading-snug text-white shadow-xs">
                                {{ $msg['message'] }}
                            </div>
                            <span class="mt-1 px-1 text-[10px] text-[#8E8E93]">{{ $msg['time'] }}</span>
                        </div>
                    @else
                        <div class="flex flex-col items-start">
                            <div class="apple-card max-w-[85%] whitespace-pre-line rounded-[20px] rounded-bl-md px-4 py-2.5 text-[14px] leading-relaxed text-[#1C1C1E] dark:text-[#F2F2F7]">
                                {{ $msg['message'] }}
                            </div>
                            <span class="mt-1 px-1 text-[10px] text-[#8E8E93]">
                                {{ $msg['sender'] === 'technician' ? 'Technician' : 'F.I.S.H. AI' }} · {{ $msg['time'] }}
                            </span>
                        </div>
                    @endif
                @endforeach

                <div wire:loading wire:target="sendMessage,pickQuickReply" class="flex items-start">
                    <div class="apple-card rounded-[20px] rounded-bl-md px-4 py-2.5 text-xs font-medium text-[#6E6E73] dark:text-[#98989D]">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="size-1.5 animate-bounce rounded-full bg-[#437F97]"></span>
                            <span class="size-1.5 animate-bounce rounded-full bg-[#437F97] [animation-delay:0.15s]"></span>
                            <span class="size-1.5 animate-bounce rounded-full bg-[#437F97] [animation-delay:0.3s]"></span>
                            Thinking...
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Replies (#1 Toggle Squash) -->
            @if (! $hasUserMessage && $viewState === 'chat')
                <div class="relative z-10 grid grid-cols-3 gap-2 px-4 pb-3">
                    <button wire:click="pickQuickReply('Monitor not working.')"
                            class="fish-squash apple-card flex min-h-[44px] items-center justify-center rounded-2xl px-2 py-2 text-center text-xs font-semibold leading-tight text-[#437F97] hover:bg-[#437F97] hover:text-white dark:text-[#7CC0D8]">
                        Monitor not working.
                    </button>
                    <button wire:click="pickQuickReply('Audio not working.')"
                            class="fish-squash apple-card flex min-h-[44px] items-center justify-center rounded-2xl px-2 py-2 text-center text-xs font-semibold leading-tight text-[#437F97] hover:bg-[#437F97] hover:text-white dark:text-[#7CC0D8]">
                        Audio not working.
                    </button>
                    <button wire:click="pickQuickReply('Other issues.')"
                            class="fish-squash apple-card flex min-h-[44px] items-center justify-center rounded-2xl px-2 py-2 text-center text-xs font-semibold leading-tight text-[#437F97] hover:bg-[#437F97] hover:text-white dark:text-[#7CC0D8]">
                        Other issues.
                    </button>
                </div>
            @endif

            <!-- Triage Action Pills (#1 Toggle Squash + #2 Hold to Confirm + Tap Hint) -->
            @if ($hasAiTriageReply && ! $ticket && $viewState === 'chat')
                <div class="relative z-10 flex flex-col gap-1.5 px-4 pb-3"
                     x-data="{
                         holding: false,
                         progress: 0,
                         timer: null,
                         hint: false,
                         start() {
                             if (this.holding) return;
                             this.holding = true;
                             this.hint = false;
                             this.progress = 0;
                             this.timer = setInterval(() => {
                                 this.progress = Math.min(100, this.progress + 5);
                                 if (this.progress >= 100) {
                                     this.holding = false;
                                     clearInterval(this.timer);
                                     this.progress = 0;
                                     $wire.openUserInfoModal();
                                 }
                             }, 40);
                         },
                         cancel() {
                             if (this.holding && this.progress < 100) {
                                 this.hint = true;
                                 setTimeout(() => this.hint = false, 2000);
                             }
                             this.holding = false;
                             clearInterval(this.timer);
                             this.progress = 0;
                         }
                     }">
                    <p x-show="hint" x-transition style="display: none;"
                       class="text-center text-[11px] font-semibold text-[#FF3B30]">
                        Press &amp; hold for ~1 second to escalate to a technician
                    </p>
                    <div class="flex items-center justify-center gap-2.5">
                        <button wire:click="markIssueFixed"
                                class="fish-squash apple-card flex h-11 flex-1 items-center justify-center rounded-full px-3 text-xs font-semibold text-[#437F97] hover:bg-[#437F97] hover:text-white dark:text-[#7CC0D8]">
                            Issue Fixed !
                        </button>

                        <button type="button"
                                @pointerdown="start()"
                                @pointerup="cancel()"
                                @pointerleave="cancel()"
                                @pointercancel="cancel()"
                                class="fish-squash relative flex h-11 flex-1 select-none items-center justify-center overflow-hidden rounded-full bg-[#FF3B30] px-3 text-xs font-semibold text-white shadow-sm">
                            <span class="absolute inset-y-0 left-0 bg-[#B71C1C] transition-[width] duration-75"
                                  :style="'width:' + progress + '%'"></span>
                            <span class="relative z-10" x-text="holding ? 'Keep holding...' : 'Hold to Escalate'"></span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Awaiting Repair Frosted Card -->
            @if ($viewState === 'awaiting_repair' && $ticket)
                <div class="fish-glass relative z-20 mx-4 mb-3 flex flex-col items-center rounded-3xl p-5 text-center">
                    <div class="flex size-12 items-center justify-center rounded-full bg-[#437F97] text-white shadow-sm">
                        <img src="{{ asset('fish-logo.png') }}" alt="FISH" class="size-7 object-contain brightness-0 invert" />
                    </div>
                    <p class="mt-2.5 text-[11px] font-semibold uppercase tracking-wider text-[#437F97] dark:text-[#7CC0D8]">
                        Awaiting Repair · {{ $ticket->tracking_code }}
                    </p>
                    <h3 class="font-display mt-1 text-lg font-bold leading-tight text-[#1C1C1E] dark:text-[#F2F2F7]">
                        Report sent to our team
                    </h3>
                    <p class="mt-0.5 text-xs text-[#6E6E73] dark:text-[#98989D]">
                        A technician has been notified in real time.
                    </p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2">
                        <button wire:click="$set('viewState', 'chat')"
                                class="fish-squash rounded-full bg-[#437F97] px-4 py-2 text-xs font-semibold text-white">
                            Keep Chat Open
                        </button>
                        <a href="{{ route('mobile.track', $ticket->tracking_code) }}"
                           class="fish-squash apple-card rounded-full px-4 py-2 text-xs font-semibold text-[#437F97] dark:text-[#7CC0D8]">
                            Track Status
                        </a>
                    </div>
                </div>
            @endif

            <!-- iMessage-Style Frosted Composer -->
            <form wire:submit="sendMessage" class="apple-nav relative z-10 flex shrink-0 items-center border-t border-[#3C3C43]/15 px-4 py-3 dark:border-white/15">
                <div class="flex h-11 w-full items-center rounded-full border border-[#3C3C43]/15 bg-[#F8F9FB] pl-4 pr-1.5 shadow-2xs dark:border-white/15 dark:bg-[#1C1C1E]">
                    <input type="text"
                           wire:model="messageInput"
                           placeholder="Message F.I.S.H. Support..."
                           class="w-full bg-transparent text-sm text-[#1C1C1E] placeholder:text-[#8E8E93] focus:outline-none dark:text-[#F2F2F7]">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="sendMessage"
                            aria-label="Send"
                            class="fish-squash flex size-8 shrink-0 items-center justify-center rounded-full bg-[#437F97] text-white transition hover:bg-[#35697E]">
                        <svg wire:loading.remove wire:target="sendMessage" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 19V5"/>
                            <path d="m5 12 7-7 7 7"/>
                        </svg>
                        <svg wire:loading wire:target="sendMessage" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Apple Frosted Modal Sheet -->
    @if ($showUserInfoModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/45 px-5 backdrop-blur-xs">
            <div class="fish-glass w-full max-w-[360px] rounded-3xl p-5 text-[#1C1C1E] shadow-2xl dark:text-[#F2F2F7]">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-base font-bold">Before we send your report</h3>
                    <button wire:click="$set('showUserInfoModal', false)"
                            class="fish-squash flex size-7 items-center justify-center rounded-full bg-black/8 text-xs font-bold text-[#6E6E73] dark:bg-white/10 dark:text-[#98989D]">
                        ✕
                    </button>
                </div>
                <p class="mt-1 text-xs text-[#6E6E73] dark:text-[#98989D]">Optional: Enter your name or seat so our technician can find you faster.</p>

                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-xs font-semibold">Your Name</label>
                        <input type="text"
                               wire:model="reporterName"
                               placeholder="e.g. Juan Dela Cruz"
                               class="mt-1 h-10 w-full rounded-xl border border-[#3C3C43]/15 bg-[#F8F9FB] px-3 text-sm text-[#1C1C1E] focus:border-[#437F97] focus:outline-none dark:border-white/15 dark:bg-[#2C2C2E] dark:text-[#F2F2F7]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold">Email or Contact (Optional)</label>
                        <input type="text"
                               wire:model="reporterContact"
                               placeholder="e.g. juan@email.com or Seat 14"
                               class="mt-1 h-10 w-full rounded-xl border border-[#3C3C43]/15 bg-[#F8F9FB] px-3 text-sm text-[#1C1C1E] focus:border-[#437F97] focus:outline-none dark:border-white/15 dark:bg-[#2C2C2E] dark:text-[#F2F2F7]">
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-end gap-2">
                    <button wire:click="$set('showUserInfoModal', false)"
                            class="fish-squash h-10 rounded-full px-4 text-xs font-semibold text-[#6E6E73] hover:bg-black/5 dark:text-[#98989D]">
                        Cancel
                    </button>
                    <button wire:click="submitEscalation"
                            wire:loading.attr="disabled"
                            wire:target="submitEscalation"
                            class="fish-squash inline-flex h-10 items-center justify-center gap-2 rounded-full bg-[#437F97] px-6 text-sm font-semibold text-white shadow-sm transition-all duration-300 disabled:opacity-80">
                        <svg wire:loading wire:target="submitEscalation" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/>
                        </svg>
                        <span wire:loading.remove wire:target="submitEscalation">Continue</span>
                        <span wire:loading wire:target="submitEscalation">Diagnosing...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
