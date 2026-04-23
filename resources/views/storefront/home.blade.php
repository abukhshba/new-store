@extends('layouts.storefront')

@section('content')
<!-- Futuristic Hero Section -->
<div class="relative min-h-[85vh] flex items-center justify-center overflow-hidden">
    <!-- Animated background patterns -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[150%] h-[150%] bg-[radial-gradient(circle_at_center,rgba(112,0,255,0.05)_0%,transparent_70%)]"></div>
        <!-- Grid pattern -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: linear-gradient(#fff 1px, transparent 1px), linear-gradient(90deg, #fff 1px, transparent 1px); background-size: 50px 50px;"></div>
    </div>

    <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-cyber-purple/30 bg-cyber-purple/5 mb-8 animate-float">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyber-purple opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-cyber-purple"></span>
            </span>
            <span class="text-[10px] font-bold tracking-[0.2em] text-cyber-purple uppercase">{{ __('System Online: New Collection Detected') }}</span>
        </div>
        
        <h1 class="text-6xl md:text-8xl font-display font-black text-white mb-8 tracking-tighter uppercase leading-none">
            FUTURE<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-cyber-blue to-cyber-purple drop-shadow-[0_0_15px_rgba(0,246,255,0.3)]">SYNTHESIS</span>
        </h1>
        
        <p class="text-sm md:text-base text-white/50 mb-12 font-medium tracking-wide max-w-xl mx-auto uppercase leading-relaxed">
            {{ __('Merging human aesthetic with algorithmic precision. Secure the next phase of your digital identity.') }}
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
            <a href="{{ route('products.index') }}" class="cyber-btn cyber-btn-glow group">
                <span class="relative z-10 flex items-center gap-2">
                    {{ __('Initialize Search') }}
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </span>
            </a>
            <a href="#archives" class="text-[10px] font-bold tracking-[0.3em] text-white/40 hover:text-white uppercase transition-colors">
                {{ __('View Protocol') }}
            </a>
        </div>
    </div>
</div>

<!-- Categories Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
    <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
        <div>
            <h2 class="text-xs font-bold tracking-[0.4em] text-cyber-blue uppercase mb-4">{{ __('Catalog Divisions') }}</h2>
            <h3 class="text-4xl font-display font-black text-white uppercase">{{ __('Select Portal') }}</h3>
        </div>
        <div class="text-[10px] text-white/20 uppercase tracking-widest font-mono">
            CATEGORIES_COUNT: {{ $categories->count() }}
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        @foreach($categories as $index => $category)
            <a href="{{ route('categories.show', $category->slug) }}" 
               class="group relative overflow-hidden glass-card h-[400px] border-white/5 hover:border-cyber-purple/50 transition-all duration-500 {{ $index % 3 == 0 ? 'md:col-span-8' : 'md:col-span-4' }}">
                
                <div class="absolute inset-0 z-0">
                    @if($category->getFirstMediaUrl('gallery'))
                        <img src="{{ $category->getFirstMediaUrl('gallery') }}" alt="{{ $category->name }}" class="object-cover w-full h-full opacity-40 group-hover:scale-110 group-hover:opacity-60 transition-all duration-1000 grayscale group-hover:grayscale-0">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-cyber-dark to-cyber-black"></div>
                    @endif
                </div>

                <div class="absolute inset-0 bg-gradient-to-t from-cyber-black via-transparent to-transparent opacity-80"></div>
                
                <div class="absolute bottom-8 left-8 right-8 z-10">
                    <h4 class="text-2xl font-display font-bold text-white uppercase tracking-wider mb-2">{{ __($category->name) }}</h4>
                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-bold tracking-[0.2em] text-cyber-purple uppercase">{{ __('Access Portal') }}</span>
                        <div class="h-[1px] flex-grow bg-white/10 group-hover:bg-cyber-purple transition-colors"></div>
                    </div>
                </div>
                
                <!-- Tech Accents -->
                <div class="absolute top-4 right-4 text-[8px] font-mono text-white/10 group-hover:text-cyber-purple transition-colors">
                    DIV_{{ sprintf('%03d', $index + 1) }}
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- Latest Drops (Featured) -->
<section id="archives" class="bg-white/[0.02] border-y border-white/5 py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-xs font-bold tracking-[0.4em] text-cyber-purple uppercase mb-4">{{ __('Fresh Intake') }}</h2>
            <h3 class="text-5xl font-display font-black text-white uppercase">{{ __('Latest Archives') }}</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($latestProducts as $product)
                <div class="group relative">
                    <a href="{{ route('products.show', $product->slug) }}" class="block text-center">
                        <div class="relative aspect-[3/4] glass-card overflow-hidden border-white/5 group-hover:border-cyber-blue/30 transition-all duration-500 mb-8">
                            <div class="absolute inset-0 z-0">
                                @if($product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $product->getFirstMediaUrl('gallery') }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-cyber-dark">
                                        <span class="text-[10px] font-mono text-white/20 uppercase tracking-tighter">{{ $product->name }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            @if($product->is_featured)
                                <div class="absolute top-4 left-4 z-10 glass-card !rounded-sm px-2 py-1 border-cyber-blue/20">
                                    <span class="text-[8px] font-black tracking-widest text-cyber-blue uppercase">{{ __('Priority') }}</span>
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-cyber-purple/0 group-hover:bg-cyber-purple/10 transition-colors pointer-events-none"></div>
                        </div>
                        
                        <h4 class="text-sm font-display font-bold text-white uppercase tracking-widest mb-2 group-hover:text-cyber-blue transition-colors">{{ __($product->name) }}</h4>
                        <p class="text-[10px] font-mono text-white/40 tracking-wider">EGP {{ number_format($product->base_price / 100, 2) }}</p>
                    </a>
                </div>
            @endforeach
        </div>
        
        <div class="mt-20 text-center">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-4 text-[10px] font-bold tracking-[0.3em] text-cyber-blue uppercase group hover:text-white transition-all">
                {{ __('View Full Inventory') }}
                <div class="w-12 h-[1px] bg-cyber-blue group-hover:w-20 transition-all"></div>
            </a>
        </div>
    </div>
</section>

<!-- Data Stream / Story -->
<section class="py-32 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
            <div class="relative">
                <div class="absolute -top-12 -left-12 w-32 h-32 border-t-2 border-l-2 border-cyber-purple opacity-20"></div>
                <div class="absolute -bottom-12 -right-12 w-32 h-32 border-b-2 border-r-2 border-cyber-blue opacity-20"></div>
                <div class="relative glass-card overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Laboratory" class="w-full h-[500px] object-cover grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-1000">
                    <div class="absolute inset-0 bg-gradient-to-tr from-cyber-purple/20 to-transparent"></div>
                </div>
            </div>
            
            <div class="space-y-8">
                <h2 class="text-xs font-bold tracking-[0.4em] text-cyber-blue uppercase">{{ __('Core Philosophy') }}</h2>
                <h3 class="text-5xl font-display font-black text-white uppercase leading-tight tracking-tighter">
                    THE FUTURE IS<br/><span class="text-cyber-purple">SELECTIVE</span>
                </h3>
                <p class="text-white/40 text-sm font-medium leading-relaxed font-mono">
                    {{ __('In the age of digital abundance, curation is the ultimate rebellion. We engineer pieces that aren\'t just worn, but integrated. Every stitch is a line of code, every texture a haptic interface.') }}
                </p>
                <div class="pt-8">
                    <a href="#" class="cyber-btn">
                        {{ __('Learn Protocol') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
