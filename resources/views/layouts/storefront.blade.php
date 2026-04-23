<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Awesome Store'))</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Cairo', 'Lato', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-serif { font-family: 'Amiri', 'Playfair Display', serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-stone-50 text-stone-900 antialiased flex flex-col min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-stone-200" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-serif font-bold tracking-tighter text-stone-900">
                        L'ÉLÉGANCE
                    </a>
                </div>
                
                <div x-data="{ open: false }" class="flex-1 flex justify-center items-center px-4 relative">
                    <!-- Unified Search Component -->
                    <div class="flex items-center gap-2 group w-full max-w-[200px] md:max-w-[250px]">
                        

                        <!-- Mobile Toggle Icon (Hidden on Desktop) -->
                        <button @click="open = !open" class="md:hidden p-2 text-stone-600 hover:text-stone-900 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </div>

                    <!-- Mobile Expandable Search (Overlay) -->
                    <div x-show="open" x-cloak @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute inset-x-0 top-full bg-white border-b border-stone-200 p-4 shadow-xl z-50 md:hidden">
                        <form action="{{ route('products.index') }}" method="GET" class="flex items-center gap-4">
                            <svg class="h-5 w-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" name="search" placeholder="{{ __('Search products...') }}" 
                                   class="flex-1 bg-stone-50 border-none focus:ring-0 text-sm font-light py-2" autofocus>
                            <button @click="open = false" type="button" class="text-xs uppercase tracking-widest font-bold text-stone-400">{{ __('Close') }}</button>
                        </form>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('products.index') }}" class="text-stone-600 hover:text-stone-900 uppercase tracking-widest text-xs font-semibold transition-colors">{{ __('Shop') }}</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="text-stone-600 hover:text-stone-900 uppercase tracking-widest text-xs font-semibold transition-colors">{{ __('My Orders') }}</a>
                    @endauth
                    
                    <div class="flex items-center border-s border-stone-200 ps-8 mx-8">
                        @if(app()->getLocale() == 'en')
                            <a href="{{ route('language.switch', 'ar') }}" class="text-stone-400 hover:text-stone-900 text-[10px] uppercase tracking-widest font-serif transition-colors">عربي</a>
                        @else
                            <a href="{{ route('language.switch', 'en') }}" class="text-stone-400 hover:text-stone-900 text-[10px] uppercase tracking-widest font-sans transition-colors">EN</a>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-8 ms-16">
                    <a href="{{ route('cart.index') }}" class="text-stone-600 hover:text-stone-900 relative group">
                        <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="absolute -top-2 -right-2 bg-stone-900 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold">
                            {{ \App\Models\Cart::where('session_id', session()->getId())->orWhere('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0 }}
                        </span>
                    </a>
                    @auth
                        <a href="{{ route('profile.edit') }}" class="text-stone-600 hover:text-stone-900 flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="hidden md:inline uppercase tracking-widest text-[10px] font-semibold">{{ auth()->user()->name }}</span>
                        </a>
                    @else
                        <div class="flex items-center gap-4">
                            <!-- Desktop Links -->
                            <div class="hidden sm:flex items-center gap-4">
                                <a href="{{ route('login') }}" class="text-stone-600 hover:text-stone-900 uppercase tracking-widest text-[10px] font-semibold">{{ __('Login') }}</a>
                                <span class="text-stone-300">|</span>
                                <a href="{{ route('register') }}" class="text-stone-600 hover:text-stone-900 uppercase tracking-widest text-[10px] font-semibold">{{ __('Register') }}</a>
                            </div>
                            <!-- Mobile Icon -->
                            <a href="{{ route('login') }}" class="sm:hidden text-stone-600 hover:text-stone-900">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative max-w-3xl mx-auto mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative max-w-3xl mx-auto mt-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-stone-900 text-stone-300 py-16 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-left rtl:md:text-right">
            <div>
                <h3 class="text-2xl font-serif font-bold text-white mb-4">L'ÉLÉGANCE</h3>
                <p class="text-sm font-light leading-relaxed text-stone-400">{{ __('Curating the finest timeless pieces for the modern aesthete. Quality over quantity, always.') }}</p>
            </div>
            <div>
                <h4 class="text-sm uppercase tracking-widest font-semibold text-white mb-4">{{ __('Customer Care') }}</h4>
                <ul class="space-y-2 text-sm font-light text-stone-400">
                    <li><a href="#" class="hover:text-white transition">{{ __('Contact Us') }}</a></li>
                    <li><a href="#" class="hover:text-white transition">{{ __('Shipping & Returns') }}</a></li>
                    <li><a href="#" class="hover:text-white transition">{{ __('FAQ') }}</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm uppercase tracking-widest font-semibold text-white mb-4">{{ __('Newsletter') }}</h4>
                <p class="text-sm font-light text-stone-400 mb-4">{{ __('Subscribe for exclusive offers and updates.') }}</p>
                <div class="flex rtl:flex-row-reverse">
                    <input type="email" placeholder="{{ __('Your email address') }}" class="bg-stone-800 border-none text-white px-4 py-2 w-full focus:ring-1 focus:ring-stone-500">
                    <button class="bg-white text-stone-900 px-4 py-2 font-semibold uppercase tracking-widest text-xs hover:bg-stone-200 transition">{{ __('Subscribe') }}</button>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-stone-800 text-sm font-light text-center text-stone-500">
            &copy; {{ date('Y') }} L'Élégance. {{ __('All rights reserved.') }}
        </div>
    </footer>
</body>
</html>
