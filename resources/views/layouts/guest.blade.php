<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center bg-white px-4 py-10">

        <!-- Logo PSTI.Log -->
        <a href="/" class="mb-3">
            <img src="{{ asset('images/logo-pstilog.png') }}" alt="Logo PSTI.Log" class="w-28 h-28 object-contain">
        </a>

        <!-- Identitas Website -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-[#0A1E3C]">
                PSTI.Log
            </h1>

            <p class="text-sm text-cyan-300 mt-2">
                Portal Media Digital Kampus
            </p>
        </div>

        <!-- Kotak Login dan Registrasi -->
        <div class="w-full sm:max-w-md rounded-2xl bg-[#0A1E3C] px-8 py-8 shadow-xl">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <p class="text-sm text-slate-500 mt-6 text-center">
            &copy; 2026 PSTI.Log. Portal Media Digital Kampus.
        </p>

    </div>
</body>

</html>
