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
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Modern Dashboard Header -->
            @isset($header)
                <header class="pt-32 pb-6 px-6">
                    <div class="max-w-[1400px] mx-auto animate-spring-up">
                        <div class="bg-white rounded-4xl p-10 shadow-soft border border-slate-50 flex flex-col md:flex-row justify-between items-center gap-6">
                            <h2 class="text-5xl font-extrabold tracking-tightest text-brand-dark animate-spring-up">{{ $header }}</h2>
                            <div class="px-6 py-3 rounded-2xl bg-brand-primary/10 text-brand-primary text-[10px] font-extrabold uppercase tracking-widest">
                                Studio Control Node
                            </div>
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="py-12 px-6">
                <div class="max-w-[1400px] mx-auto animate-spring-up animation-delay-200">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Flash Messages (Vibe Style) -->
        @if(session('success') || session('error'))
            <div x-data="{ show: true }" 
                 x-show="show" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-init="setTimeout(() => show = false, 8000)"
                 class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[100] w-full max-w-md px-6">
                <div class="modern-card !p-6 flex items-center justify-between gap-6 {{ session('success') ? 'border-brand-primary/20 bg-white' : 'border-brand-accent/20 bg-white' }} shadow-2xl shadow-brand-dark/10">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center {{ session('success') ? 'bg-green-50 text-green-500' : 'bg-brand-accent/10 text-brand-accent' }}">
                            @if(session('success'))
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-widest text-brand-dark">{{ session('success') ? 'Action Synced' : 'System Error' }}</p>
                            <p class="text-xs font-bold text-slate-400 mt-1">{{ session('success') ?: session('error') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="p-2 hover:bg-slate-50 rounded-xl transition-colors">
                        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        @endif
    </body>

</html>
