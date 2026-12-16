<div class="flex min-h-dvh flex-col bg-[#EBEDF2] dark:bg-[#000000]">
    <!-- Apple Translucent Nav Bar -->
    <header class="apple-nav sticky top-0 z-20 flex h-14 shrink-0 items-center px-4 pr-14">
        <a href="{{ route('mobile.scan', $device->nfc_tag_uid) }}" aria-label="Back"
           class="fish-squash flex items-center gap-0.5 text-[15px] font-medium text-[#437F97] dark:text-[#7CC0D8]">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            <span>Back</span>
        </a>
        <h1 class="font-display flex-1 pr-6 text-center text-[17px] font-semibold tracking-tight text-[#1C1C1E] dark:text-[#F2F2F7]">
            Repair History
        </h1>
    </header>

    <div class="flex flex-1 flex-col px-4 py-5">
        <!-- Workstation Pill -->
        <div class="apple-card flex h-11 items-center justify-center gap-2 rounded-2xl px-4">
            <svg class="size-4 shrink-0 text-[#437F97]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            </svg>
            <span class="font-display text-sm font-semibold text-[#1C1C1E] dark:text-[#F2F2F7]">
                PC No. {{ $device->asset_tag }}
            </span>
        </div>

        <!-- Toolbar: Search Expand (#7) + Origin-Aware Category Menu (#6) -->
        <div class="mt-4 flex items-center justify-between gap-2.5"
             x-data="{
                 searchOpen: {{ trim($searchPart) !== '' ? 'true' : 'false' }},
                 menuOpen: false
             }">
            <!-- #7 Search Expand -->
            <div class="apple-card relative flex h-10 items-center overflow-hidden rounded-full transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)]"
                 :class="searchOpen ? 'flex-1 px-3.5' : 'w-10 justify-center cursor-pointer'"
                 @click="if (!searchOpen) { searchOpen = true; $nextTick(() => $refs.searchInput.focus()); }">
                <svg class="size-4 shrink-0 text-[#437F97]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
                <input x-ref="searchInput"
                       x-show="searchOpen"
                       type="text"
                       wire:model.live.debounce.300ms="searchPart"
                       @blur="if ($el.value.trim() === '') searchOpen = false"
                       placeholder="Search parts or action..."
                       class="ml-2 w-full bg-transparent text-xs font-medium text-[#1C1C1E] placeholder:text-[#8E8E93] focus:outline-none">
                <button type="button"
                        x-show="searchOpen && $wire.searchPart.length > 0"
                        @click.stop="$wire.set('searchPart', ''); searchOpen = false"
                        class="ml-1 flex size-5 items-center justify-center rounded-full bg-[#8E8E93]/20 text-xs font-bold text-[#6E6E73]">
                    &times;
                </button>
            </div>

            <!-- #6 Origin-Aware Category Menu -->
            <div class="relative" @click.outside="menuOpen = false">
                <button type="button"
                        @click="menuOpen = !menuOpen"
                        class="fish-squash apple-card flex h-10 items-center gap-1.5 rounded-full px-3.5 text-xs font-semibold text-[#1C1C1E]">
                    <span>{{ $categoryFilter === 'all' ? 'All Categories' : $categoryFilter }}</span>
                    <svg class="size-3.5 text-[#437F97] transition-transform duration-200" :class="menuOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div x-show="menuOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-90"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-90"
                     style="display: none;"
                     class="fish-glass absolute right-0 z-30 mt-2 w-48 origin-top-right rounded-2xl p-1.5 shadow-xl">
                    <button type="button"
                            @click="$wire.set('categoryFilter', 'all'); menuOpen = false"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-left text-xs font-semibold transition {{ $categoryFilter === 'all' ? 'bg-[#437F97] text-white' : 'text-[#1C1C1E] hover:bg-black/5' }}">
                        <span>All Categories</span>
                    </button>
                    @foreach ($categories as $category)
                        <button type="button"
                                @click="$wire.set('categoryFilter', @js($category)); menuOpen = false"
                                class="mt-0.5 flex w-full items-center justify-between rounded-xl px-3 py-2 text-left text-xs font-semibold transition {{ $categoryFilter === $category ? 'bg-[#437F97] text-white' : 'text-[#1C1C1E] hover:bg-black/5' }}">
                            <span>{{ $category }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- #3 Tap Pill Glide (iOS Segmented Control) -->
        @php
            $dateOptions = ['all' => 'All', 'week' => 'Week', 'month' => 'Month', 'year' => 'Year'];
            $activeIdx = array_search($dateFilter, array_keys($dateOptions), true);
            $activeIdx = $activeIdx === false ? 0 : $activeIdx;
        @endphp
        <div class="relative mt-3 grid grid-cols-4 rounded-xl bg-[#767680]/12 p-0.5"
             x-data="{ idx: {{ $activeIdx }} }">
            <div class="pointer-events-none absolute inset-y-0.5 left-0.5 w-[calc(25%-0.125rem)] rounded-[10px] bg-white shadow-[0_1px_3px_rgba(0,0,0,0.12)] transition-transform duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)]"
                 :style="'transform: translateX(' + (idx * 100) + '%)'"></div>

            @foreach ($dateOptions as $key => $label)
                <button type="button"
                        @click="idx = {{ $loop->index }}; $wire.set('dateFilter', '{{ $key }}')"
                        class="relative z-10 rounded-[10px] py-1.5 text-xs font-semibold transition-colors duration-200"
                        :class="idx === {{ $loop->index }} ? 'text-[#1C1C1E]' : 'text-[#6E6E73]'">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- #4 Skeleton Handoff -->
        <div wire:loading.flex wire:target="searchPart,categoryFilter,dateFilter" class="mt-4 flex-col gap-3">
            @for ($i = 0; $i < 3; $i++)
                <div class="fish-skeleton h-28 w-full rounded-2xl"></div>
            @endfor
        </div>

        <!-- Repair Cards List -->
        <div wire:loading.remove wire:target="searchPart,categoryFilter,dateFilter" class="mt-4 flex flex-col gap-3">
            @forelse ($logs as $log)
                <article class="apple-card rounded-2xl px-4 py-3.5 transition duration-200 hover:-translate-y-0.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full bg-[#437F97]/10 px-2.5 py-0.5 text-[11px] font-semibold text-[#437F97]">
                            {{ $log->closed_at?->format('M d, Y · g:i A') ?? $log->created_at?->format('M d, Y') }}
                        </span>
                        <span class="font-mono text-[11px] font-medium text-[#8E8E93]">
                            {{ $log->log_number }}
                        </span>
                    </div>

                    <h4 class="font-display mt-2 text-[15px] font-semibold leading-snug text-[#1C1C1E] dark:text-[#F2F2F7]">
                        {{ $log->action_taken }}
                    </h4>

                    @if ($log->parts_replaced || $log->resolution_notes)
                        <p class="mt-1 text-xs leading-relaxed text-[#6E6E73] dark:text-[#98989D]">
                            {{ $log->parts_replaced ? "Parts: {$log->parts_replaced}" : $log->resolution_notes }}
                        </p>
                    @endif

                    <div class="mt-3 flex items-center gap-2 border-t border-[#3C3C43]/10 pt-2.5 text-[11px] font-medium text-[#6E6E73] dark:border-white/10 dark:text-[#98989D]">
                        <span class="flex size-5 items-center justify-center rounded-full bg-[#437F97] text-[10px] font-semibold text-white">
                            {{ $log->technician?->initials ?? 'ST' }}
                        </span>
                        <span>Tech {{ $log->technician?->full_name ?? 'Staff' }}</span>
                    </div>
                </article>
            @empty
                <div class="apple-card mt-6 flex flex-col items-center justify-center rounded-2xl px-6 py-10 text-center">
                    <p class="font-display text-base font-semibold text-[#1C1C1E]">No Repair Records Found</p>
                    <p class="mt-1 text-xs text-[#6E6E73]">
                        This workstation has no closed maintenance logs matching your filter.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>
