<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-[#f8fafd] relative overflow-x-hidden">
        {{-- Ambient Soft Blue Gradient Glow --}}
        <div class="pointer-events-none fixed inset-x-0 -top-24 -z-10 flex justify-center overflow-hidden blur-3xl">
            <div class="h-64 w-[38rem] rounded-full bg-gradient-to-r from-blue-400/20 via-indigo-400/15 to-sky-300/20"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center py-10 px-4 sm:px-6">
            {{-- Brand Logo & Title --}}
            <div class="flex flex-col items-center mb-6 text-center">
                <a href="/" class="group flex flex-col items-center">
                    <div class="h-16 w-16 rounded-2xl bg-white border border-slate-200/90 p-2.5 shadow-md shadow-blue-900/5 flex items-center justify-center transition transform group-hover:scale-105 group-hover:border-blue-300">
                        <x-application-logo class="w-full h-full object-contain" />
                    </div>
                    <span class="mt-3 text-lg font-extrabold tracking-tight text-slate-900">
                        PT HASKON CITRA PERDANA
                    </span>
                </a>
            </div>

            {{-- Card Container --}}
            <div class="w-full sm:max-w-md bg-white border border-slate-200/90 shadow-lg shadow-slate-900/5 rounded-2xl overflow-hidden">
                <div class="h-1.5 w-full bg-gradient-to-r from-blue-600 via-indigo-500 to-sky-500"></div>
                <div class="p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>

            {{-- Footer Note --}}
            <p class="mt-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} PT HASKON CITRA PERDANA. All rights reserved.
            </p>
        </div>
    </body>
</html>
