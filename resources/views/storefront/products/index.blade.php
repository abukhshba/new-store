@extends('layouts.storefront')

@section('title', (isset($category) ? $category->name : __('Shop')) . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col lg:flex-row gap-16">
        
        <!-- Futuristic Sidebar Filters -->
        <aside class="w-full lg:w-72 flex-shrink-0">
            <div class="glass-card p-8 border-white/5 sticky top-32">
                <h2 class="text-[10px] uppercase tracking-[0.4em] font-black text-cyber-blue mb-8">{{ __('Inventory Sectors') }}</h2>
                <ul class="space-y-6">
                    <li>
                        <a href="{{ route('products.index') }}" 
                           class="group flex items-center justify-between text-xs font-bold uppercase tracking-widest transition-all {{ !isset($category) ? 'text-white' : 'text-white/40 hover:text-cyber-purple' }}">
                            {{ __('All Inventory') }}
                            <div class="w-1 h-1 rounded-full {{ !isset($category) ? 'bg-cyber-blue animate-pulse' : 'bg-transparent' }}"></div>
                        </a>
                    </li>
                    @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('categories.show', $cat->slug) }}" 
                               class="group flex items-center justify-between text-xs font-bold uppercase tracking-widest transition-all {{ isset($category) && $category->id === $cat->id ? 'text-white' : 'text-white/40 hover:text-cyber-purple' }}">
                                {{ __($cat->name) }}
                                <div class="w-1 h-1 rounded-full {{ isset($category) && $category->id === $cat->id ? 'bg-cyber-blue animate-pulse' : 'bg-transparent' }}"></div>
                            </a>
                        </li>
                    @endforeach
                </ul>
                
                <div class="mt-12 pt-8 border-t border-white/5">
                    <h3 class="text-[9px] uppercase tracking-[0.3em] font-bold text-white/20 mb-4">{{ __('Status') }}</h3>
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-1 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-[9px] font-mono text-white/40 uppercase">{{ __('Network_Secure') }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Product Grid Overlay -->
        <div class="flex-grow">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-6">
                <div>
                    <h1 class="text-4xl md:text-5xl font-display font-black text-white uppercase tracking-tighter">
                        @if(request('search'))
                            {{ __('Search Result') }}: <span class="text-cyber-blue">{{ request('search') }}</span>
                        @elseif(isset($category))
                            {{ __($category->name) }}
                        @else
                            {{ __('Full Inventory') }}
                        @endif
                    </h1>
                    <div class="flex items-center gap-3 mt-4">
                        <span class="text-[10px] font-mono text-white/30 uppercase tracking-[0.2em]">{{ $products->total() }} {{ __('Units Detected') }}</span>
                        <div class="h-[1px] w-12 bg-white/10"></div>
                    </div>
                </div>
            </div>

            @if($products->isEmpty())
                <div class="glass-card border-dashed border-white/10 py-32 text-center">
                    <svg class="w-12 h-12 text-white/10 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <p class="text-sm font-medium text-white/40 uppercase tracking-widest">{{ __('No units found in this sector.') }}</p>
                    <a href="{{ route('products.index') }}" class="mt-8 cyber-btn !py-2 !px-6 !text-[10px]">{{ __('Reset Protocol') }}</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
                    @foreach($products as $product)
                        <div class="group">
                            <a href="{{ route('products.show', $product->slug) }}" class="block">
                                <div class="aspect-[3/4] glass-card overflow-hidden mb-8 relative border-white/5 group-hover:border-cyber-purple/30 transition-all duration-500">
                                    <div class="absolute inset-0 z-0">
                                        @if($product->getFirstMediaUrl('gallery'))
                                            <img src="{{ $product->getFirstMediaUrl('gallery') }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700 grayscale group-hover:grayscale-0">
                                        @else
                                            <div class="w-full h-full bg-cyber-dark flex items-center justify-center">
                                                <span class="text-[10px] font-mono text-white/10 uppercase">{{ $product->name }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Quick Action Overlay -->
                                    <div class="absolute inset-0 bg-cyber-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-6">
                                        <div class="cyber-btn !bg-white !text-cyber-black !border-none !text-[9px] translate-y-4 group-hover:translate-y-0 transition-transform">
                                            {{ __('Verify Details') }}
                                        </div>
                                    </div>

                                    @if($product->is_featured)
                                        <div class="absolute top-4 left-4 z-10 glass-card !rounded-sm px-2 py-1 border-cyber-blue/20">
                                            <span class="text-[8px] font-black tracking-widest text-cyber-blue uppercase">{{ __('Priority') }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="px-2">
                                    <h3 class="text-sm font-display font-bold text-white uppercase tracking-widest mb-2 group-hover:text-cyber-blue transition-colors">{{ __($product->name) }}</h3>
                                    <p class="text-[10px] font-mono text-white/30 tracking-wider">CODE://{{ substr(md5($product->id), 0, 8) }} | EGP {{ number_format($product->base_price / 100, 2) }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-24 pt-12 border-t border-white/5">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
