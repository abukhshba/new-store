<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Aurora | Premium Storefront</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="selection:bg-primary-500/30 selection:text-white antialiased">
        <!-- Aurora Background -->
        <div class="aurora-bg">
            <div class="aurora-dot w-[600px] h-[600px] -top-1/4 -left-1/4 bg-primary-600"></div>
            <div class="aurora-dot w-[500px] h-[500px] top-1/2 -right-1/4 bg-accent-rose"></div>
            <div class="aurora-dot w-[400px] h-[400px] -bottom-1/4 left-1/2 bg-accent-indigo"></div>
        </div>

        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 px-6 py-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between premium-glass rounded-2xl px-6 py-3">
                <div class="flex items-center gap-8">
                    <a href="/" class="text-2xl font-display font-bold text-white tracking-tighter">AURORA<span class="text-primary-500">.</span></a>
                    <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-400">
                        <a href="#" class="hover:text-white transition-colors">Collection</a>
                        <a href="#" class="hover:text-white transition-colors">Categories</a>
                        <a href="#" class="hover:text-white transition-colors">Lookbook</a>
                        <a href="#" class="hover:text-white transition-colors">About</a>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="premium-btn text-xs px-6 py-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white px-4 py-2 transition-colors">Sign In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="premium-btn text-xs px-6 py-2">Get Started</a>
                        @endif
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center pt-20 px-6 overflow-hidden">
            <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-fade-up">
                    <span class="inline-block px-4 py-1.5 rounded-full premium-glass text-xs font-semibold text-primary-300 mb-6 border-primary-500/20">
                        NEW COLLECTION 2026
                    </span>
                    <h1 class="text-6xl md:text-8xl font-display font-bold text-white mb-6 leading-tight tracking-tight">
                        Experience <br/><span class="text-gradient italic">Pure Luxury</span>
                    </h1>
                    <p class="text-lg text-slate-400 mb-10 max-w-lg leading-relaxed">
                        Discover a curated collection of premium tech and designer lifestyle products. Crafted for those who demand excellence in every detail.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <button class="premium-btn group">
                            Explore Shop
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                        <button class="premium-btn-outline">Watch Film</button>
                    </div>
                </div>

                <div class="relative animate-float flex justify-center items-center">
                    <div class="absolute w-[120%] h-[120%] bg-primary-500/10 blur-[100px] rounded-full"></div>
                    <img src="/images/hero_product_premium_1776953241868.png" alt="Aetherius Phone" class="relative z-10 w-full max-w-[500px] drop-shadow-2xl">
                </div>
            </div>
        </section>

        <!-- Featured Section -->
        <section class="py-32 px-6 relative z-10">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-4">
                    <div>
                        <h2 class="text-4xl font-display font-bold text-white mb-4 italic">The Essentials</h2>
                        <p class="text-slate-400">Handpicked highlights from our latest release.</p>
                    </div>
                    <a href="#" class="text-primary-400 font-semibold hover:text-primary-300 transition-colors inline-flex items-center">
                        View All Collection
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Product Card 1 -->
                    <div class="group relative premium-glass rounded-3xl overflow-hidden p-8 hover:border-primary-500/50 transition-all duration-500 hover:shadow-2xl hover:shadow-primary-500/10">
                        <div class="relative h-[400px] w-full mb-8 flex items-center justify-center">
                            <div class="absolute inset-0 bg-gradient-to-br from-primary-500/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <img src="/images/product_headphones_1776953268258.png" alt="Headphones" class="h-full object-contain transform group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="flex justify-between items-end">
                            <div>
                                <h3 class="text-2xl font-display font-bold text-white mb-2">Aethereal Pro</h3>
                                <p class="text-slate-400">Deep Space Obsidian</p>
                            </div>
                            <div class="text-right">
                                <span class="block text-2xl font-display text-white mb-2">$899</span>
                                <button class="p-4 bg-white/5 rounded-full border border-white/10 hover:bg-white hover:text-black transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card 2 -->
                    <div class="group relative premium-glass rounded-3xl overflow-hidden p-8 hover:border-accent-emerald/50 transition-all duration-500 hover:shadow-2xl hover:shadow-accent-emerald/10">
                        <div class="relative h-[400px] w-full mb-8 flex items-center justify-center">
                            <div class="absolute inset-0 bg-gradient-to-br from-accent-emerald/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <img src="/images/product_watch_1776953304566.png" alt="Watch" class="h-full object-contain transform group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="flex justify-between items-end">
                            <div>
                                <h3 class="text-2xl font-display font-bold text-white mb-2">Aurora Horizon</h3>
                                <p class="text-slate-400">Emerald Edition</p>
                            </div>
                            <div class="text-right">
                                <span class="block text-2xl font-display text-white mb-2">$2,450</span>
                                <button class="p-4 bg-white/5 rounded-full border border-white/10 hover:bg-white hover:text-black transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-20 px-6 border-y border-white/5 bg-white/[0.02]">
            <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-12">
                <div class="text-center">
                    <span class="block text-4xl font-display font-bold text-white mb-2 italic">25k+</span>
                    <span class="text-slate-500 text-sm tracking-widest uppercase">Premium Members</span>
                </div>
                <div class="text-center">
                    <span class="block text-4xl font-display font-bold text-white mb-2 italic">140+</span>
                    <span class="text-slate-500 text-sm tracking-widest uppercase">Global Awards</span>
                </div>
                <div class="text-center">
                    <span class="block text-4xl font-display font-bold text-white mb-2 italic">99%</span>
                    <span class="text-slate-500 text-sm tracking-widest uppercase">Satisfaction</span>
                </div>
                <div class="text-center">
                    <span class="block text-4xl font-display font-bold text-white mb-2 italic">24h</span>
                    <span class="text-slate-500 text-sm tracking-widest uppercase">Luxury Service</span>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-20 px-6 border-t border-white/5 relative z-10">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="text-2xl font-display font-bold text-white tracking-tighter">AURORA<span class="text-primary-500">.</span></div>
                <div class="flex gap-8 text-sm text-slate-500">
                    <a href="#" class="hover:text-white transition-colors">Privacy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms</a>
                    <a href="#" class="hover:text-white transition-colors">Shipping</a>
                    <a href="#" class="hover:text-white transition-colors">Contact</a>
                </div>
                <p class="text-sm text-slate-600">© 2026 Aurora Luxury. All rights reserved.</p>
            </div>
        </footer>
    </body>
</html>
