<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'X-STORE'))</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-cyber-black flex flex-col relative">
    
    <!-- Futuristic Background Elements -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-cyber-purple/10 blur-[120px] animate-pulse-slow"></div>
        <div class="absolute bottom-[10%] right-[-5%] w-[30%] h-[30%] rounded-full bg-cyber-blue/10 blur-[100px] animate-float"></div>
        <div class="absolute inset-0 bg-mesh-gradient opacity-30"></div>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 border-b border-white/5 glass-card !rounded-none backdrop-blur-2xl" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-display font-black tracking-[0.2em] text-white hover:text-cyber-blue transition-colors">
                        X<span class="text-cyber-purple">.</span>STORE
                    </a>
                </div>
                
                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-10">
                    <a href="{{ route('products.index') }}" class="text-white/60 hover:text-cyber-blue uppercase tracking-widest text-[10px] font-bold transition-all duration-300">{{ __('Collections') }}</a>
                    <a href="#" class="text-white/60 hover:text-cyber-blue uppercase tracking-widest text-[10px] font-bold transition-all duration-300">{{ __('Laboratory') }}</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="text-white/60 hover:text-cyber-blue uppercase tracking-widest text-[10px] font-bold transition-all duration-300">{{ __('Archives') }}</a>
                    @endauth
                </div>

                <div class="flex items-center gap-6">
                    <!-- Search Icon (could be expanded) -->
                    <button class="p-2 text-white/40 hover:text-cyber-blue transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>

                    <a href="{{ route('cart.index') }}" class="relative group p-2 text-white/40 hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="absolute top-0 right-0 bg-cyber-purple text-white text-[9px] w-4 h-4 rounded-full flex items-center justify-center font-bold animate-pulse">
                            {{ \App\Models\Cart::where('session_id', session()->getId())->orWhere('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0 }}
                        </span>
                    </a>

                    @auth
                        <a href="{{ route('profile.edit') }}" class="text-white/40 hover:text-white flex items-center gap-2 border-l border-white/10 ps-6">
                            <span class="text-[10px] font-bold tracking-widest uppercase">{{ auth()->user()->name }}</span>
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-cyber-purple to-cyber-blue p-[1px]">
                                <div class="w-full h-full rounded-full bg-cyber-black flex items-center justify-center">
                                    <span class="text-[10px]">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="cyber-btn cyber-btn-glow !py-1.5 !px-4 !text-[10px]">
                            {{ __('Access') }}
                        </a>
                    @endauth
                    
                    <!-- Mobile Toggle -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-grow z-10">
        <!-- Flash Messages with Glass look -->
        <div class="max-w-3xl mx-auto px-4 mt-8">
            @if(session('success'))
                <div class="glass-card border-l-4 border-l-cyber-blue p-4 flex items-center gap-4 text-cyber-blue">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-sm font-bold tracking-wide">{{ session('success') }}</span>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 border-t border-white/5 z-10 glass-card !rounded-none py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="md:col-span-2">
                    <a href="#" class="text-2xl font-display font-black tracking-[0.2em] text-white">
                        X<span class="text-cyber-purple">.</span>STORE
                    </a>
                    <p class="mt-6 text-white/40 text-sm font-light leading-relaxed max-w-sm">
                        {{ __('Engineering the future of digital retail. Precision-crafted experiences for the next generation of commerce.') }}
                    </p>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-[0.3em] font-bold text-cyber-blue mb-6">{{ __('Navigation') }}</h4>
                    <ul class="space-y-4 text-xs font-medium text-white/40">
                        <li><a href="#" class="hover:text-cyber-purple transition-all">{{ __('Inventory') }}</a></li>
                        <li><a href="#" class="hover:text-cyber-purple transition-all">{{ __('Protocol') }}</a></li>
                        <li><a href="#" class="hover:text-cyber-purple transition-all">{{ __('Network') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-[0.3em] font-bold text-cyber-purple mb-6">{{ __('System') }}</h4>
                    <div class="flex border border-white/10 p-1 rounded-lg">
                        <input type="email" placeholder="{{ __('Email...') }}" class="bg-transparent border-none text-white text-xs px-3 py-2 w-full focus:ring-0">
                        <button class="bg-white/5 hover:bg-cyber-purple transition-colors px-4 py-2 rounded-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="mt-20 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-[10px] text-white/20 uppercase tracking-widest">
                    &copy; {{ date('Y') }} X-STORE SYSTEM. v2.0.4-β
                </div>
                <div class="flex gap-8">
                    <a href="#" class="text-[10px] text-white/20 hover:text-white uppercase tracking-widest transition-colors">{{ __('Privacy') }}</a>
                    <a href="#" class="text-[10px] text-white/20 hover:text-white uppercase tracking-widest transition-colors">{{ __('Terms') }}</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
