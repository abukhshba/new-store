@extends('layouts.storefront')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────────────────── --}}
<section class="relative overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-0 items-stretch min-h-[88vh]">

            {{-- Left: Editorial Copy --}}
            <div class="flex flex-col justify-center py-20 lg:py-32 lg:pr-16 space-y-8 animate-fade-up">
                <div class="flex items-center gap-3">
                    <span class="gold-bar"></span>
                    <span class="eyebrow text-brand-gold">Summer Collection 2026</span>
                </div>

                <h1 class="font-display text-[clamp(4rem,9vw,8rem)] font-light leading-none tracking-tighter text-brand-dark">
                    Style,<br/>
                    <em class="not-italic text-brand-gold">Refined.</em>
                </h1>

                <p class="text-brand-muted text-base lg:text-lg leading-relaxed max-w-md font-light">
                    A curated edit of contemporary essentials for those who value simplicity, quality, and effortless elegance.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('products.index') }}" class="btn-primary group">
                        Explore Collection
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                    <a href="#new-arrivals" class="btn-ghost">New Arrivals</a>
                </div>

                {{-- Stats --}}
                <div class="flex gap-12 pt-8 border-t border-brand-border">
                    <div>
                        <p class="font-display text-4xl font-light text-brand-dark">500+</p>
                        <p class="eyebrow mt-1">Products</p>
                    </div>
                    <div class="border-l border-brand-border pl-12">
                        <p class="font-display text-4xl font-light text-brand-dark">Free</p>
                        <p class="eyebrow mt-1">Shipping</p>
                    </div>
                    <div class="border-l border-brand-border pl-12">
                        <p class="font-display text-4xl font-light text-brand-dark">24h</p>
                        <p class="eyebrow mt-1">Delivery</p>
                    </div>
                </div>
            </div>

            {{-- Right: Hero Image --}}
            <div class="relative flex items-center justify-center py-8 lg:py-0 animate-fade-up delay-150">
                <div class="relative w-full max-w-lg lg:max-w-none h-[500px] lg:h-full overflow-hidden">
                    <img src="/images/vibe_fashion_lifestyle_1776956967745.png" alt="Hero"
                         class="w-full h-full object-cover object-center">
                    {{-- Overlay caption --}}
                    <div class="absolute bottom-8 left-8 right-8 bg-white/90 backdrop-blur-sm px-6 py-5 flex justify-between items-center">
                        <div>
                            <p class="eyebrow mb-1">Featured Look</p>
                            <p class="font-display text-xl font-medium text-brand-dark">Summer Edit — Cobalt</p>
                        </div>
                        <a href="{{ route('products.index') }}" class="w-10 h-10 border border-brand-border flex items-center justify-center hover:bg-brand-dark hover:text-white hover:border-brand-dark transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Categories ─────────────────────────────────────────────────────── --}}
@if($categories->isNotEmpty())
<section class="py-24 lg:py-32">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-12 gap-4">
            <div class="space-y-2">
                <p class="eyebrow">Browse by</p>
                <h2 class="font-display text-5xl lg:text-6xl font-light tracking-tighter text-brand-dark">Categories</h2>
            </div>
            <a href="{{ route('products.index') }}" class="link-underline text-xs font-semibold tracking-wider uppercase">
                View All
            </a>
        </div>

        {{-- Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            @foreach($categories->take(3) as $category)
                <a href="{{ route('categories.show', $category->slug) }}"
                   class="group relative block overflow-hidden bg-brand-surface aspect-[3/4] animate-fade-up"
                   style="animation-delay: {{ $loop->index * 100 }}ms">
                    @if($category->getFirstMediaUrl('gallery'))
                        <img src="{{ $category->getFirstMediaUrl('gallery') }}"
                             alt="{{ $category->name }}"
                             class="product-image absolute inset-0 w-full h-full">
                    @else
                        <div class="absolute inset-0 bg-brand-cream flex items-center justify-center">
                            <span class="font-display text-2xl text-brand-muted">{{ $category->name }}</span>
                        </div>
                    @endif
                    {{-- Overlay --}}
                    <div class="absolute inset-0 bg-brand-dark/0 group-hover:bg-brand-dark/30 transition-all duration-500"></div>
                    {{-- Label --}}
                    <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-brand-dark/70 to-transparent">
                        <p class="eyebrow text-white/60 mb-1">Category {{ sprintf('%02d', $loop->iteration) }}</p>
                        <h3 class="font-display text-2xl font-medium text-white tracking-tight">{{ $category->name }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── New Arrivals ────────────────────────────────────────────────────── --}}
@if($latestProducts->isNotEmpty())
<section id="new-arrivals" class="py-24 lg:py-32 bg-brand-surface">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-12 gap-4">
            <div class="space-y-2">
                <p class="eyebrow">Just landed</p>
                <h2 class="font-display text-5xl lg:text-6xl font-light tracking-tighter text-brand-dark">New Arrivals</h2>
            </div>
            <a href="{{ route('products.index') }}" class="link-underline text-xs font-semibold tracking-wider uppercase">
                Shop All
            </a>
        </div>

        {{-- Product Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            @foreach($latestProducts as $product)
                <a href="{{ route('products.show', $product->slug) }}"
                   class="group block animate-fade-up"
                   style="animation-delay: {{ $loop->index * 75 }}ms">
                    {{-- Image --}}
                    <div class="product-image-wrap aspect-[3/4] mb-4 relative">
                        @if($product->getFirstMediaUrl('gallery'))
                            <img src="{{ $product->getFirstMediaUrl('gallery') }}"
                                 alt="{{ $product->name }}"
                                 class="product-image">
                        @else
                            <div class="w-full h-full bg-brand-cream flex items-center justify-center">
                                <svg class="w-8 h-8 text-brand-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        {{-- Quick shop overlay --}}
                        <div class="absolute inset-x-0 bottom-0 h-12 bg-brand-dark flex items-center justify-center translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-luxury">
                            <span class="eyebrow text-white">Quick Shop</span>
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="space-y-1">
                        <h4 class="text-sm font-medium text-brand-dark leading-snug group-hover:text-brand-gold transition-colors duration-200">
                            {{ $product->name }}
                        </h4>
                        <p class="text-sm text-brand-muted">EGP {{ number_format($product->base_price / 100, 0) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── Brand Banner ────────────────────────────────────────────────────── --}}
<section class="py-24 lg:py-32">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="bg-brand-dark overflow-hidden">
            <div class="grid lg:grid-cols-2 items-center">
                {{-- Image --}}
                <div class="relative h-64 lg:h-auto lg:min-h-[480px] overflow-hidden order-2 lg:order-1">
                    <img src="/images/vibe_perfume_modern_1776956944660.png" alt="Signature"
                         class="absolute inset-0 w-full h-full object-cover opacity-80">
                </div>

                {{-- Copy --}}
                <div class="p-12 lg:p-20 space-y-8 order-1 lg:order-2">
                    <div class="flex items-center gap-3">
                        <span class="gold-bar bg-brand-gold"></span>
                        <span class="eyebrow text-brand-gold">Signature Line</span>
                    </div>
                    <h2 class="font-display text-5xl lg:text-6xl font-light text-white tracking-tighter leading-none">
                        Crafted for<br/>
                        <em class="not-italic text-brand-gold">the Discerning.</em>
                    </h2>
                    <p class="text-white/50 text-sm leading-relaxed max-w-sm font-light">
                        Every piece in our signature line is thoughtfully designed to bring quiet luxury into the everyday.
                    </p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-3 text-white border-b border-white/30 pb-1 text-[11px] font-semibold tracking-ultra uppercase hover:border-brand-gold hover:text-brand-gold transition-all duration-300 group">
                        Discover More
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── USP Strip ───────────────────────────────────────────────────────── --}}
<section class="border-t border-brand-border">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-brand-border py-12">
            @foreach([
                ['icon' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H3m9 0h9.75M9 19.5V7.5m6 12V7.5m0 0a3 3 0 010-6m0 6a3 3 0 000-6m0 0V3', 'label' => 'Free Returns', 'sub' => '30-day hassle-free returns'],
                ['icon' => 'M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5', 'label' => 'Fast Delivery', 'sub' => 'Delivered in 24–48 hours'],
                ['icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z', 'label' => 'Secure Payment', 'sub' => 'Your data is always protected'],
            ] as $item)
            <div class="flex items-start gap-5 px-0 sm:px-8 lg:px-12 py-6 sm:py-0 first:pl-0 last:pr-0">
                <div class="w-10 h-10 border border-brand-border flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-brand-dark">{{ $item['label'] }}</p>
                    <p class="text-xs text-brand-muted mt-0.5 font-light">{{ $item['sub'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
