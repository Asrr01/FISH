<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>F.I.S.H. — Fault and Inventory System Hub</title>
    <link rel="icon" type="image/png" href="{{ asset('fish-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#D7EBF4] text-[#12263A] antialiased">
    <div class="mx-auto flex min-h-dvh max-w-5xl flex-col justify-between px-6 py-10">
        <!-- Header -->
        <header class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('fish-logo.png') }}" alt="F.I.S.H. Logo" class="h-10 w-auto">
                <div>
                    <p class="text-lg font-extrabold tracking-tight text-[#12263A]">F.I.S.H.</p>
                    <p class="text-xs font-medium text-[#437F97]">Fault &amp; Inventory System Hub</p>
                </div>
            </div>

            <a href="{{ url('/admin') }}"
               class="rounded-xl border border-[#437F97] bg-white px-4 py-2 text-sm font-semibold text-[#437F97] shadow-xs transition hover:bg-[#437F97] hover:text-white">
                Staff Login
            </a>
        </header>

        <!-- Hero -->
        <main class="my-12 rounded-3xl border border-[#437F97]/20 bg-white/85 p-8 shadow-sm backdrop-blur sm:p-12">
            <span class="inline-flex items-center rounded-full bg-[#D7EBF4] px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#437F97]">
                TheNet.Com (TNC) · NFC + AI Servicing
            </span>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[#12263A] sm:text-4xl">
                Tap an NFC tag. Diagnose in seconds. Dispatch in real time.
            </h1>

            <p class="mt-3 max-w-2xl text-base leading-relaxed text-[#475569]">
                F.I.S.H. connects workstation NFC tags to AI-assisted hardware triage, live technician dispatch via Laravel Reverb, immutable maintenance logs, and spare-parts inventory tracking.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                @if (Route::has('mobile.demo'))
                    <a href="{{ route('mobile.demo') }}"
                       class="inline-flex items-center justify-center rounded-2xl bg-[#437F97] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#35697E]">
                        Open NFC Demo Portal
                    </a>
                @endif
                <a href="{{ url('/admin') }}"
                   class="inline-flex items-center justify-center rounded-2xl border-2 border-[#437F97] bg-white px-6 py-3.5 text-sm font-bold text-[#437F97] transition hover:bg-[#D7EBF4]/50">
                    Open Technician &amp; Admin Panel
                </a>
            </div>

            <!-- 3-step cards -->
            <div class="mt-10 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-[#CBD5E1] bg-[#F8FAFC] p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#437F97]">01 · NFC Scan</p>
                    <p class="mt-1 text-sm font-bold text-[#12263A]">Instant Workstation Lookup</p>
                    <p class="mt-1 text-xs text-[#64748B]">
                        Customers tap the station tag to view PC specs, active tickets, or repair history.
                    </p>
                </div>
                <div class="rounded-2xl border border-[#CBD5E1] bg-[#F8FAFC] p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#437F97]">02 · AI Triage</p>
                    <p class="mt-1 text-sm font-bold text-[#12263A]">Gemini Guided Troubleshooting</p>
                    <p class="mt-1 text-xs text-[#64748B]">
                        Resolves simple issues automatically or escalates with structured symptoms &amp; priority.
                    </p>
                </div>
                <div class="rounded-2xl border border-[#CBD5E1] bg-[#F8FAFC] p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#437F97]">03 · Live Dispatch</p>
                    <p class="mt-1 text-sm font-bold text-[#12263A]">Real-Time Admin &amp; Logs</p>
                    <p class="mt-1 text-xs text-[#64748B]">
                        Technicians claim tickets, log parts replaced, and freeze closed maintenance records.
                    </p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#437F97]">
            <span>F.I.S.H. · Fault and Inventory System Hub</span>
            <span>Powered by Laravel, Filament, Livewire, Reverb &amp; Gemini</span>
        </footer>
    </div>
</body>
</html>