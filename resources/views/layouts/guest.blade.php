<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'VIBE') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-brand-surface antialiased font-display">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 p-6">
            <div class="animate-spring-up">
                <a href="/" class="text-4xl font-extrabold tracking-tighter text-brand-dark flex items-center gap-3">
                    <span class="w-10 h-10 rounded-2xl vibe-gradient flex items-center justify-center text-white text-xl">⚡</span>
                    VIBE<span class="text-brand-primary">.</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-12 animate-spring-up animation-delay-200">
                <div class="bg-white rounded-5xl p-12 shadow-soft border border-slate-50">
                    {{ $slot }}
                </div>
            </div>
            
            <div class="mt-12 animate-spring-up animation-delay-400">
                <a href="/" class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 hover:text-brand-primary transition-all flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-white shadow-soft flex items-center justify-center">←</span>
                    Back to Studio
                </a>
            </div>
        </div>
    </body>
</html>
