<div class="min-h-screen w-full grid grid-cols-1 md:grid-cols-2 font-sans">
    {{-- Left Brand Panel (#437F97) --}}
    <div class="hidden md:flex flex-col items-center justify-center bg-sidebar px-8 py-12 gap-6">
        <div class="flex size-[125px] items-center justify-center rounded-lg bg-white p-1">
            <img src="{{ asset('fish-logo.png') }}"
                 alt="F.I.S.H. logo"
                 class="h-[103px] w-[106px] object-contain">
        </div>

        <div class="flex max-w-[576px] flex-col items-center gap-4">
            <h1 class="text-center text-2xl font-bold leading-8 tracking-[-0.25px] text-white">
                Fault and Inventory System Hub
            </h1>
            <div class="h-1 w-[394px] max-w-full rounded-full bg-danger"></div>
        </div>
    </div>

    {{-- Right Sign-In Panel (#EAF4F9) --}}
    <div class="flex min-h-screen items-center justify-center bg-page px-6 py-12">
        <form wire:submit="authenticate" class="flex w-full max-w-[448px] flex-col gap-6">
            {{-- Mobile-only compact brand header --}}
            <div class="flex items-center gap-3 md:hidden">
                <div class="flex size-10 items-center justify-center rounded-lg bg-white p-1">
                    <img src="{{ asset('fish-logo.png') }}" alt="F.I.S.H." class="size-8 object-contain">
                </div>
                <span class="font-heading text-base font-bold text-ink">Fault and Inventory System Hub</span>
            </div>

            {{-- Error pill (Section C / E1) --}}
            @if ($errors->any())
                <div role="alert"
                     class="flex h-10 items-center gap-2 rounded-xl bg-danger-bg px-4 py-2 text-[13px] font-medium leading-[18px] text-error">
                    <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5M12 16v.01" stroke-linecap="round"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <header class="flex flex-col gap-1">
                <h2 class="font-heading text-2xl font-bold leading-8 tracking-[-0.25px] text-ink">
                    Sign in
                </h2>
                <p class="text-[15px] leading-[22px] text-muted">
                    For IT technicians and admins
                </p>
            </header>

            <div class="flex flex-col gap-4">
                {{-- Username / Email --}}
                <label class="flex flex-col gap-1">
                    <span class="text-[13px] font-semibold leading-[18px] text-ink">Username</span>
                    <input type="text"
                           wire:model="data.login"
                           autocomplete="username"
                           autofocus
                           placeholder="Enter your username."
                           class="h-10 rounded-xl border-[3px] {{ $errors->has('data.login') ? 'border-danger' : 'border-primary' }} bg-white px-4 text-[15px] text-black placeholder:text-muted focus:outline-none">
                </label>

                {{-- Password with Eye Toggle --}}
                <label class="flex flex-col gap-1" x-data="{ show: false }">
                    <span class="text-[13px] font-semibold leading-[18px] text-ink">Password</span>
                    <span class="relative flex items-center">
                        <input :type="show ? 'text' : 'password'"
                               wire:model="data.password"
                               autocomplete="current-password"
                               placeholder="Enter your password."
                               class="h-10 w-full rounded-xl border-[3px] {{ $errors->has('data.login') || $errors->has('data.password') ? 'border-danger' : 'border-primary' }} bg-white pl-4 pr-10 text-[15px] text-black placeholder:text-muted focus:outline-none">
                        <button type="button"
                                @click="show = !show"
                                :aria-label="show ? 'Hide password' : 'Show password'"
                                class="absolute right-1 flex size-8 items-center justify-center rounded-lg {{ $errors->has('data.login') || $errors->has('data.password') ? 'text-danger' : 'text-muted' }}">
                            <svg x-show="!show" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg x-show="show" x-cloak class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M3 3l18 18M10.58 10.58a2 2 0 1 0 2.83 2.83M9.88 5.09A9.77 9.77 0 0 1 12 5c6.5 0 10 7 10 7a18.5 18.5 0 0 1-3.16 4.19M6.61 6.61A18.5 18.5 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </span>
                </label>

                <div class="pt-1">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="h-10 w-full cursor-pointer rounded-[10px] border-2 border-primary bg-primary text-[15px] font-semibold text-white shadow-sm transition hover:border-primary-hover hover:bg-primary-hover disabled:opacity-60">
                        <span wire:loading.remove wire:target="authenticate">Login</span>
                        <span wire:loading wire:target="authenticate">Signing in...</span>
                    </button>
                </div>
            </div>

            <p class="text-center text-[13px] font-medium leading-[18px] text-muted">
                Forgot your password? Contact your admin.
            </p>
        </form>
    </div>
</div>
