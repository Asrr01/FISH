<div class="flex min-h-dvh flex-col bg-[#D7EBF4]">
    <!-- 3.1 Nav bar -->
    <header class="flex h-14 shrink-0 items-center bg-[#437F97] px-5 text-white">
        <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}" aria-label="Back" class="flex size-8 items-center justify-center rounded-lg hover:bg-white/10">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
        </a>
        <h1 class="font-display flex-1 pr-8 text-center text-xl font-bold leading-7 tracking-[-0.5px]">
            Repair History
        </h1>
    </header>

    <div class="flex flex-1 flex-col px-6 py-5">
        <!-- PC Header Strip (3.13) -->
        <div class="flex h-12 items-center justify-center gap-2.5 rounded-2xl border-2 border-[#437F97] bg-white/60 px-4 text-[#437F97]">
            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            </svg>
            <span class="font-display text-base font-bold text-[#12263A]">
                PC No. {{ $device->asset_tag }}
            </span>
        </div>

        <!-- Filter Row (3.13) -->
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <input type="text"
                   wire:model.live.debounce.300ms="searchPart"
                   placeholder="Filter parts or action..."
                   class="h-9 min-w-[140px] flex-1 rounded-[6.8px] border border-[#CBD5E1] bg-white px-3 text-xs font-medium text-[#12263A] placeholder:text-[#437F97] focus:border-[#437F97] focus:outline-none">

            <select wire:model.live="categoryFilter"
                    class="h-9 rounded-[6.8px] border border-[#CBD5E1] bg-white px-2.5 text-xs font-medium text-[#437F97] focus:border-[#437F97] focus:outline-none">
                <option value="all">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </select>

            <select wire:model.live="dateFilter"
                    class="h-9 rounded-[6.8px] border border-[#CBD5E1] bg-white px-2.5 text-xs font-medium text-[#437F97] focus:border-[#437F97] focus:outline-none">
                <option value="all">All Dates</option>
                <option value="week">Past Week</option>
                <option value="month">Past Month</option>
                <option value="year">Past Year</option>
            </select>
        </div>
        <!-- Repair Cards List -->
        <div class="mt-5 flex flex-col gap-3">
            @forelse ($logs as $log)
                <article class="relative rounded-lg border border-[#AC0000] bg-[#639BB6] px-4 py-3 text-white">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <p class="text-[11px] font-bold text-[#E2E8F0]">
                                {{ $log->closed_at?->format('M d, Y · g:i A') ?? $log->created_at?->format('M d, Y') }}
                            </p>
                            <span class="h-[1px] w-8 bg-[#AC0000]"></span>
                        </div>

                        <!-- Profile Circle Icon -->
                        <div class="flex size-7 shrink-0 items-center justify-center rounded-full border border-[#AC0000] bg-[#D9D9D9] text-[#AC0000]">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                            </svg>
                        </div>
                    </div>

                    <h4 class="font-display mt-1 text-base font-bold leading-snug text-white">
                        {{ $log->action_taken }}
                    </h4>

                    @if ($log->parts_replaced || $log->resolution_notes)
                        <p class="mt-1 text-xs font-medium text-white/90">
                            {{ $log->parts_replaced ? "Parts: {$log->parts_replaced}" : $log->resolution_notes }}
                        </p>
                    @endif

                    <div class="mt-2 flex items-center justify-between text-[11px] font-semibold text-[#E2E8F0]">
                        <span>{{ $log->log_number }}</span>
                        <span>Tech {{ $log->technician?->full_name ?? 'Staff' }}</span>
                    </div>
                </article>
            @empty
                <div class="mt-8 flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#437F97]/40 bg-white/40 px-6 py-10 text-center">
                    <p class="font-display text-base font-bold text-[#12263A]">No Repair Records Found</p>
                    <p class="mt-1 text-xs text-[#64748B]">
                        This workstation has no closed maintenance logs matching your filter.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>
