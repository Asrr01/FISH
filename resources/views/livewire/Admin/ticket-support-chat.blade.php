<div wire:poll.10s class="rounded-xl border border-[#437F97]/40 bg-white shadow-sm overflow-hidden">
    {{-- Header --}}
    <div class="flex items-center justify-between border-b border-[#D7EBF4] bg-[#EAF4F9] px-5 py-3.5">
        <div>
            <h3 class="text-base font-bold text-[#12263A]">
                Live Triage & Customer Support Chat
            </h3>
            <p class="text-xs text-[#5B6B78]">
                Full AI triage transcript · Replies appear live on the customer's workstation chat
            </p>
        </div>
        <span class="rounded-full bg-[#437F97]/15 px-3 py-1 text-xs font-semibold text-[#437F97]">
            {{ $messages->count() }} {{ \Illuminate\Support\Str::plural('message', $messages->count()) }}
        </span>
    </div>

    {{-- Message History --}}
    <div class="flex max-h-96 flex-col gap-3 overflow-y-auto bg-[#F8FBFD] p-5">
        @forelse ($messages as $msg)
            @php
                $isTech = $msg->sender === 'technician';
                $isUser = $msg->sender === 'user';
                $senderLabel = match ($msg->sender) {
                    'technician' => 'Technician',
                    'user'       => $record->reported_by_name ?: 'Customer',
                    default      => 'F.I.S.H. AI Assistant',
                };
            @endphp

            <div class="flex flex-col {{ $isTech ? 'items-end' : 'items-start' }}">
                <span class="mb-1 text-[11px] font-semibold text-[#5B6B78]">
                    {{ $senderLabel }} · {{ $msg->created_at?->format('M d, g:i A') }}
                </span>
                <div class="max-w-[80%] whitespace-pre-line rounded-xl px-4 py-2.5 text-sm leading-relaxed
                    {{ $isTech ? 'bg-[#437F97] text-white' : ($isUser ? 'border border-[#437F97]/30 bg-white text-[#12263A]' : 'bg-[#E2E8F0] text-[#12263A]') }}">
                    {{ $msg->message }}
                </div>
            </div>
        @empty
            <p class="py-8 text-center text-sm text-[#5B6B78]">
                No chat messages recorded for this ticket yet.
            </p>
        @endforelse
    </div>

    {{-- Reply Box --}}
    @if ($canReply)
        <form wire:submit="sendReply" class="flex items-center gap-3 border-t border-[#D7EBF4] bg-white px-4 py-3">
            <input type="text"
                   wire:model="replyMessage"
                   placeholder="Write a message to the customer at {{ $record->device?->asset_tag ?? 'this workstation' }}..."
                   class="h-10 flex-1 rounded-xl border border-[#A9C6D8] bg-[#F8FBFD] px-4 text-sm text-[#12263A] placeholder:text-[#5B6B78] focus:border-[#437F97] focus:outline-none">
            <button type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-xl bg-[#437F97] px-5 text-sm font-semibold text-white transition hover:bg-[#2C5A6C]">
                Send Reply
            </button>
        </form>
    @else
        <div class="border-t border-[#D7EBF4] bg-gray-50 px-5 py-3 text-center text-xs font-medium text-[#5B6B78]">
            This ticket is {{ str_replace('_', ' ', $record->status) }} — chat is read-only.
        </div>
    @endif
</div>