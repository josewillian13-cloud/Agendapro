<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen flex-col items-center bg-gradient-to-br from-indigo-600 via-purple-700 to-indigo-900 pt-6 sm:justify-center sm:pt-0">
            <div class="mb-4 transform transition-transform duration-500 hover:scale-110">
                <a href="/">
                    <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white text-4xl shadow-2xl">📅</div>
                </a>
            </div>
            <div class="mt-6 w-full overflow-hidden rounded-[2.5rem] border border-white/20 bg-white px-8 py-10 shadow-2xl backdrop-blur-sm sm:max-w-md">
                {{ $slot }}
            </div>
            <p class="mt-8 text-sm font-medium text-white/60">&copy; {{ date('Y') }} AgendaPro - Organização Inteligente</p>
        </div>
    </body>
</html>
