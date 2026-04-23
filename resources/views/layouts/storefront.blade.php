<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'VIBE'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg text-brand-dark antialiased">

    {{-- ── Announcement Bar ─────────────────────────────────────────── --}}
    <div class="announce-bar">
        {{ __('Free shipping & returns on all orders') }}
    </div>

    {{-- ── Header ──────────────────────────────────────────────────── --}}
    @php $cartCount = \App\Models\Cart::where('session_id', session()->getId())->orWhere('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0; @endphp

    <header x-data="{ open: false, scrolled: false }"
            @scroll.window="scrolled = window.pageYOffset > 40"
            class="sticky top-0 z-50 bg-brand-bg/95 backdrop-blur-sm transition-shadow duration-300"
            :class="scrolled ? 'shadow-luxury' : ''">

        <div class="max-w-[1440px] mx-auto px-6 lg:px-12">

            {{-- Top bar --}}
            <div class="flex items-center justify-between h-16 lg:h-20 border-b border-brand-border">

                {{-- Logo --}}
                <a href="{{ route('home') }}"
                   class="font-display text-2xl lg:text-3xl font-semibold tracking-tighter text-brand-dark">
                    VIBE
                </a>

                {{-- Desktop Nav (centred) --}}
                <nav class="hidden lg:flex items-center gap-10">
                    <a href="{{ route('products.index') }}" class="nav-link">Shop</a>
                    <a href="#" class="nav-link">Collections</a>
                    <a href="#" class="nav-link">About</a>
                </nav>

                {{-- Actions --}}
                <div class="flex items-center gap-3 lg:gap-5">

                    {{-- Search --}}
                    <button class="hidden md:flex p-2 text-brand-muted hover:text-brand-dark transition-colors" aria-label="Search">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0015.803 15.803z"/>
                        </svg>
                    </button>

                    {{-- Auth --}}
                    @auth
                        <a href="{{ route('profile.edit') }}" class="hidden md:flex items-center gap-2 text-brand-muted hover:text-brand-dark transition-colors" aria-label="Account">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                            <span class="nav-link">{{ explode(' ', auth()->user()->name)[0] }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden md:block nav-link">Sign In</a>
                    @endauth

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-brand-muted hover:text-brand-dark transition-colors" aria-label="Cart">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                        </svg>
                        @if($cartCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-brand-gold text-white text-[9px] font-bold flex items-center justify-center leading-none">
                            {{ $cartCount }}
                        </span>
                        @endif
                    </a>

                    {{-- Hamburger --}}
                    <button @click="open = !open" class="lg:hidden p-2 text-brand-dark" aria-label="Menu">
                        <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                        <svg x-show="open" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Nav --}}
            <div x-show="open" x-cloak
                 x-transition:enter="transition ease-luxury duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="lg:hidden py-6 space-y-4 border-b border-brand-border">
                <a href="{{ route('products.index') }}" class="block nav-link py-1">Shop</a>
                <a href="#" class="block nav-link py-1">Collections</a>
                <a href="#" class="block nav-link py-1">About</a>
                @auth
                    <a href="{{ route('profile.edit') }}" class="block nav-link py-1">Account</a>
                @else
                    <a href="{{ route('login') }}" class="block nav-link py-1">Sign In</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ── Flash Messages ───────────────────────────────────────────── --}}
    @if(session('success') || session('error'))
        <div x-data="{ show: true }"
             x-show="show"
             x-cloak
             x-transition:enter="transition ease-luxury duration-500"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition duration-300"
             x-transition:leave-end="opacity-0 translate-y-4"
             x-init="setTimeout(() => show = false, 5000)"
             class="fixed bottom-8 left-1/2 -translate-x-1/2 z-[100] w-full max-w-sm px-4">
            <div class="flex items-center gap-4 bg-white border border-brand-border shadow-elevated px-5 py-4">
                @if(session('success'))
                    <span class="w-8 h-8 flex items-center justify-center bg-brand-success/10 text-brand-success flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <p class="text-xs font-medium text-brand-dark flex-1">{{ session('success') }}</p>
                @else
                    <span class="w-8 h-8 flex items-center justify-center bg-red-50 text-red-500 flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <p class="text-xs font-medium text-brand-dark flex-1">{{ session('error') }}</p>
                @endif
                <button @click="show = false" class="text-brand-muted hover:text-brand-dark transition-colors flex-shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif

    {{-- ── Main Content ──────────────────────────────────────────────── --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- ── Footer ───────────────────────────────────────────────────── --}}
    <footer class="bg-brand-dark text-white/60 mt-32">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-20">

            {{-- Top --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 pb-16 border-b border-white/10">
                {{-- Brand --}}
                <div class="md:col-span-2 space-y-6">
                    <a href="{{ route('home') }}" class="font-display text-3xl text-white font-semibold tracking-tighter">
                        VIBE
                    </a>
                    <p class="text-sm leading-relaxed max-w-xs">
                        A curated edit of contemporary fashion and lifestyle essentials. Refined taste, effortless style.
                    </p>
                    <div class="flex gap-3 pt-2">
                        <a href="#" class="w-9 h-9 border border-white/20 flex items-center justify-center hover:border-brand-gold hover:text-brand-gold transition-all duration-300 text-[10px] font-bold tracking-widest">IG</a>
                        <a href="#" class="w-9 h-9 border border-white/20 flex items-center justify-center hover:border-brand-gold hover:text-brand-gold transition-all duration-300 text-[10px] font-bold tracking-widest">TK</a>
                        <a href="#" class="w-9 h-9 border border-white/20 flex items-center justify-center hover:border-brand-gold hover:text-brand-gold transition-all duration-300 text-[10px] font-bold tracking-widest">FB</a>
                    </div>
                </div>

                {{-- Shop --}}
                <div>
                    <h5 class="eyebrow text-white/40 mb-6">Shop</h5>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('products.index') }}" class="hover:text-white hover:text-brand-gold-lt transition-colors duration-200">All Products</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">New Arrivals</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Best Sellers</a></li>
                    </ul>
                </div>

                {{-- Help --}}
                <div>
                    <h5 class="eyebrow text-white/40 mb-6">Help</h5>
                    <ul class="space-y-3 text-sm">
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="hover:text-white transition-colors duration-200">My Orders</a></li>
                        @endauth
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Shipping & Returns</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-200">Contact</a></li>
                    </ul>
                </div>
            </div>

            {{-- Bottom --}}
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-10 text-[10px] tracking-ultra uppercase">
                <span>&copy; {{ date('Y') }} VIBE. All rights reserved.</span>
                <div class="flex gap-8">
                    <a href="#" class="hover:text-white transition-colors">Privacy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
