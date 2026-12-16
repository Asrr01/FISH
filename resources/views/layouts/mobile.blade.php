<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'F.I.S.H. — Mobile Support Portal' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('fish-logo.png') }}">

    <!-- Fonts: Lexend (Headings) + Inter (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lexend:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh bg-[#1E3A4C]/10 antialiased font-sans text-[#12263A]">
    <!-- Fluid Mobile Shell (centered on desktop for presentation, full width on phone) -->
    <div class="relative mx-auto flex min-h-dvh w-full max-w-[430px] flex-col bg-[#D7EBF4] shadow-2xl overflow-x-hidden">
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
