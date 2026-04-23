@extends('layouts.storefront')

@section('title', (isset($category) ? $category->name : __('All Products')) . ' — ' . config('app.name'))

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16">

    {{-- ── Page Header ──────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-10 pb-8 border-b border-brand-border">
        <div class="space-y-2 animate-fade-up">
            <p class="eyebrow">
                @if(request('search'))
                    Search results
                @elseif(isset($category))
                    {{ $category->name }}
                @else
                    The Collection
                @endif
            </p>
            <h1 class="font-display text-5xl lg:text-6xl font-light tracking-tighter text-brand-dark">
                @if(request('search'))
                    "{{ request('search') }}"
                @elseif(isset($category))
                    {{ $category->name }}
                @else
                    All Products
                @endif
            </h1>
        </div>
        <p class="text-sm text-brand-muted font-light animate-fade-up">
            {{ $products->total() }} {{ Str::plural('item', $products->total()) }}
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-10 lg:gap-16">

        {{-- ── Sidebar ──────────────────────────────────────────────── --}}
        <aside class="w-full lg:w-52 flex-shrink-0">
            <div class="sticky top-28 space-y-8">
                <div>
                    <p class="eyebrow mb-5">Categories</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('products.index') }}"
                               class="flex items-center justify-between py-2 text-sm transition-colors duration-200 border-b border-transparent
                                      {{ !isset($category) ? 'text-brand-dark font-semibold border-brand-gold' : 'text-brand-muted hover:text-brand-dark' }}">
                                <span>All</span>
                                @if(!isset($category))
                                    <span class="w-1.5 h-1.5 bg-brand-gold rounded-full"></span>
                                @endif
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('categories.show', $cat->slug) }}"
                                   class="flex items-center justify-between py-2 text-sm transition-colors duration-200
                                          {{ isset($category) && $category->id === $cat->id ? 'text-brand-dark font-semibold' : 'text-brand-muted hover:text-brand-dark' }}">
                                    <span>{{ $cat->name }}</span>
                                    @if(isset($category) && $category->id === $cat->id)
                                        <span class="w-1.5 h-1.5 bg-brand-gold rounded-full"></span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>

        {{-- ── Product Grid ─────────────────────────────────────────── --}}
        <div class="flex-grow">

            @if($products->isEmpty())
                <div class="text-center py-32 border border-dashed border-brand-border animate-fade-up">
                    <svg class="w-10 h-10 text-brand-muted mx-auto mb-6" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                    </svg>
                    <p class="font-display text-3xl text-brand-dark mb-2 font-light">Nothing here yet</p>
                    <p class="text-brand-muted text-sm mb-8 font-light">Check back soon for new arrivals.</p>
                    <a href="{{ route('products.index') }}" class="btn-ghost">Browse All</a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-10 lg:gap-x-6 lg:gap-y-14">
                    @foreach($products as $product)
                        <a href="{{ route('products.show', $product->slug) }}"
                           class="group block animate-fade-up"
                           style="animation-delay: {{ ($loop->index % 6) * 60 }}ms">

                            {{-- Image --}}
                            <div class="product-image-wrap aspect-[3/4] mb-4 relative overflow-hidden">
                                @if($product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $product->getFirstMediaUrl('gallery') }}"
                                         alt="{{ $product->name }}"
                                         class="product-image">
                                @else
                                    <div class="w-full h-full bg-brand-cream flex items-center justify-center">
                                        <svg class="w-8 h-8 text-brand-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                                {{-- Hover CTA --}}
                                <div class="absolute inset-x-0 bottom-0 h-11 bg-brand-dark flex items-center justify-center translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-luxury">
                                    <span class="eyebrow text-white">View Product</span>
                                </div>
                            </div>

                            {{-- Info --}}
                            <div class="space-y-1">
                                <h3 class="text-sm font-medium text-brand-dark leading-snug group-hover:text-brand-gold transition-colors duration-200">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-sm text-brand-muted font-light">
                                    EGP {{ number_format($product->base_price / 100, 0) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($products->hasPages())
                    <div class="mt-16 pt-8 border-t border-brand-border">
                        {{ $products->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
