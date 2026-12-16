<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'F.I.S.H. — Mobile Support Portal' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('fish-logo.png') }}">

    <script>
        if (localStorage.getItem('fishDark') === '1') {
            document.documentElement.classList.add('dark');
        }
        window.toggleFishDark = function () {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('fishDark', isDark ? '1' : '0');
            window.dispatchEvent(new CustomEvent('fish-dark-changed', { detail: isDark }));
        };
    </script>

    <!-- Fonts: Lexend (Headings) + Inter (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lexend:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh bg-[#DFE3EA] antialiased font-sans text-[#1C1C1E] dark:bg-[#000000] dark:text-[#F2F2F7]">
    <!-- Fluid Mobile Shell -->
    <div class="relative mx-auto flex min-h-dvh w-full max-w-[430px] flex-col bg-[#EBEDF2] shadow-2xl overflow-x-hidden dark:bg-[#000000]">
        <!-- Subtle Floating Dark-Mode Pill -->
        <button type="button"
                onclick="window.toggleFishDark()"
                aria-label="Toggle dark mode"
                x-data="{ dark: document.documentElement.classList.contains('dark') }"
                @fish-dark-changed.window="dark = $event.detail"
                class="fish-squash fixed right-3 top-2.5 z-40 flex size-9 items-center justify-center rounded-full border border-[#3C3C43]/15 bg-[#F8F9FB]/85 text-[#437F97] shadow-xs backdrop-blur-md dark:border-white/15 dark:bg-[#1C1C1E]/85 dark:text-[#7CC0D8]">
            <svg x-show="!dark" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
            </svg>
            <svg x-show="dark" style="display: none;" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
            </svg>
        </button>

        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
