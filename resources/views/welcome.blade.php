<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>F.I.S.H. — Fault and Inventory System Hub</title>
    <link rel="icon" type="image/png" href="{{ asset('fish-logo.png') }}">
    <script>
        if (localStorage.getItem('fishDark') === '1') {
            document.documentElement.classList.add('dark');
        }
        window.toggleFishDark = function () {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('fishDark', isDark ? '1' : '0');
            const sun = document.getElementById('icon-sun');
            const moon = document.getElementById('icon-moon');
            if (sun && moon) {
                sun.style.display = isDark ? 'block' : 'none';
                moon.style.display = isDark ? 'none' : 'block';
            }
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#EBEDF2] text-[#1C1C1E] antialiased dark:bg-[#000000] dark:text-[#F2F2F7]">
    <header class="apple-nav sticky top-0 z-30">
        <div class="mx-auto flex h-14 max-w-5xl items-center justify-between px-6">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('fish-logo.png') }}" alt="F.I.S.H. Logo" class="h-8 w-auto">
                <span class="font-display text-[17px] font-semibold tracking-tight">F.I.S.H.</span>
            </div>

            <div class="flex items-center gap-2">
                <button type="button"
                        onclick="window.toggleFishDark()"
                        aria-label="Toggle dark mode"
                        class="fish-squash flex size-8 items-center justify-center rounded-full border border-[#3C3C43]/15 bg-[#F8F9FB]/80 text-[#437F97] dark:border-white/15 dark:bg-[#2C2C2E] dark:text-[#7CC0D8]">
                    <svg id="icon-moon" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                    </svg>
                    <svg id="icon-sun" style="display: none;" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                    </svg>
                </button>

                <a href="{{ url('/admin') }}"
                   class="fish-squash rounded-full bg-[#437F97] px-4 py-1.5 text-xs font-semibold text-white shadow-xs hover:bg-[#35697E]">
                    Staff Sign In
                </a>
            </div>
        </div>
    </header>

    <div class="mx-auto flex min-h-[calc(100dvh-3.5rem)] max-w-5xl flex-col justify-between px-6 py-12">
        <main class="apple-card rounded-3xl p-8 sm:p-14">
            <span class="inline-flex items-center rounded-full bg-[#437F97]/12 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-[#437F97] dark:text-[#7CC0D8]">
                TheNet.Com · NFC &amp; AI Servicing
            </span>

            <h1 class="font-display mt-4 max-w-2xl text-3xl font-bold tracking-tight sm:text-5xl sm:leading-[1.08]">
                Tap an NFC tag. Diagnose in seconds.
            </h1>

            <p class="mt-4 max-w-xl text-base leading-relaxed text-[#6E6E73] dark:text-[#98989D]">
                F.I.S.H. connects workstation NFC tags to Gemini AI triage, live technician dispatch via Reverb, immutable maintenance logs, and spare-parts inventory.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                @if (Route::has('mobile.demo'))
                    <a href="{{ route('mobile.demo') }}"
                       class="fish-squash inline-flex h-12 items-center justify-center rounded-full bg-[#437F97] px-7 text-sm font-semibold text-white shadow-sm hover:bg-[#35697E]">
                        Open NFC Demo Portal
                    </a>
                @endif
                <a href="{{ url('/admin') }}"
                   class="fish-squash inline-flex h-12 items-center justify-center rounded-full border border-[#3C3C43]/15 bg-[#EBEDF2] px-7 text-sm font-semibold text-[#1C1C1E] hover:bg-[#DFE3EA] dark:border-white/15 dark:bg-[#2C2C2E] dark:text-[#F2F2F7]">
                    Technician &amp; Admin Panel
                </a>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-[#EBEDF2]/80 p-5 transition duration-200 hover:-translate-y-0.5 dark:bg-[#2C2C2E]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#437F97] dark:text-[#7CC0D8]">01 · NFC Scan</p>
                    <p class="font-display mt-1.5 text-[15px] font-semibold">Instant Workstation Specs</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#6E6E73] dark:text-[#98989D]">
                        Tap any station tag to view hardware specs, active tickets, and repair logs.
                    </p>
                </div>
                <div class="rounded-2xl bg-[#EBEDF2]/80 p-5 transition duration-200 hover:-translate-y-0.5 dark:bg-[#2C2C2E]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#437F97] dark:text-[#7CC0D8]">02 · AI Triage</p>
                    <p class="font-display mt-1.5 text-[15px] font-semibold">Guided Troubleshooting</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#6E6E73] dark:text-[#98989D]">
                        Resolves simple faults automatically or escalates with structured diagnostics.
                    </p>
                </div>
                <div class="rounded-2xl bg-[#EBEDF2]/80 p-5 transition duration-200 hover:-translate-y-0.5 dark:bg-[#2C2C2E]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#437F97] dark:text-[#7CC0D8]">03 · Live Dispatch</p>
                    <p class="font-display mt-1.5 text-[15px] font-semibold">Real-Time Admin &amp; Logs</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#6E6E73] dark:text-[#98989D]">
                        Claim tickets, deduct spare parts, and lock closed maintenance records.
                    </p>
                </div>
            </div>
        </main>

        <footer class="mt-8 flex flex-wrap items-center justify-between gap-2 text-xs text-[#8E8E93]">
            <span>F.I.S.H. · Fault and Inventory System Hub</span>
            <span>Only the Dead Fish Goes with the Flow</span>
        </footer>
    </div>
    <script>
        if (document.documentElement.classList.contains('dark')) {
            document.getElementById('icon-sun').style.display = 'block';
            document.getElementById('icon-moon').style.display = 'none';
        }
    </script>
</body>
</html>
