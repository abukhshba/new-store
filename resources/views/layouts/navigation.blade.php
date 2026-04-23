<nav x-data="{ open: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 px-6 py-6 font-display">
    
    <div :class="scrolled ? 'bg-white shadow-soft py-3' : 'bg-transparent'"
         class="max-w-[1400px] mx-auto flex justify-between items-center px-8 rounded-3xl transition-all duration-500">
        
        <div class="flex items-center gap-12">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-3xl font-extrabold tracking-tighter text-brand-dark flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl vibe-gradient flex items-center justify-center text-white text-lg">⚡</span>
                VIBE<span class="text-brand-primary">.</span>
            </a>

            <!-- Links -->
            <div class="hidden lg:flex items-center gap-10 text-[11px] font-bold uppercase tracking-[0.2em] text-brand-muted">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('dashboard') ? 'text-brand-primary' : '' }} hover:text-brand-primary transition-colors">
                    Control Center
                </a>
            </div>
        </div>

        <!-- User Dropdown -->
        <div class="hidden lg:flex items-center gap-8">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-3 p-1 pr-6 bg-white rounded-2xl shadow-soft group hover:bg-brand-primary transition-all duration-500">
                        <div class="w-10 h-10 rounded-xl vibe-gradient flex items-center justify-center text-white font-bold">{{ substr(auth()->user()->name, 0, 1) }}</div>
                        <span class="text-xs font-extrabold text-brand-dark group-hover:text-white transition-colors uppercase tracking-widest">{{ Auth::user()->name }}</span>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-2xl p-4 overflow-hidden">
                        <x-dropdown-link :href="route('profile.edit')" class="text-[10px] font-bold uppercase tracking-widest hover:bg-brand-primary hover:text-white rounded-xl py-3 px-6 transition-all">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-[10px] font-bold uppercase tracking-widest text-red-500 hover:bg-red-50 rounded-xl py-3 px-6 transition-all">
                                {{ __('Sign Out') }}
                            </x-dropdown-link>
                        </form>
                    </div>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>
