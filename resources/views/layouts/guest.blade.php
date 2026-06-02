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
    <body class="font-sans text-gray-900 antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-6">
                <a href="/" class="inline-flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-600/20">
                        <span class="text-white font-bold text-sm">S</span>
                    </div>
                    <span class="text-lg font-bold text-slate-900">{{ config('app.name', 'StockMate') }}</span>
                </a>
            </div>

            <div class="w-full {{ $wide ? 'max-w-7xl px-4 sm:px-6 py-8 bg-transparent shadow-none rounded-none overflow-visible' : 'max-w-md mt-6 px-8 py-8 bg-white shadow-lg shadow-slate-200/50 rounded-2xl border border-slate-100' }}">
                {{ $slot }}
            </div>
        </div>
        <x-chatbot />
    </body>
</html>
