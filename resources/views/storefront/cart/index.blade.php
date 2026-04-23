@extends('layouts.storefront')

@section('title', 'Shopping Bag — ' . config('app.name'))

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16">

    {{-- Header --}}
    <div class="mb-10 pb-8 border-b border-brand-border animate-fade-up">
        <p class="eyebrow mb-2">Your Bag</p>
        <h1 class="font-display text-5xl lg:text-6xl font-light tracking-tighter text-brand-dark">
            Shopping Bag
            @if(!$cart->items->isEmpty())
                <span class="text-brand-muted text-3xl font-light ml-3">({{ $cart->items->sum('quantity') }})</span>
            @endif
        </h1>
    </div>

    @if($cart->items->isEmpty())
        {{-- Empty State --}}
        <div class="text-center py-32 border border-dashed border-brand-border animate-fade-up">
            <svg class="w-12 h-12 text-brand-muted mx-auto mb-6" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
            </svg>
            <p class="font-display text-3xl font-light text-brand-dark mb-2">Your bag is empty</p>
            <p class="text-sm text-brand-muted font-light mb-10">Discover our curated collection and find something you love.</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Explore Collection</a>
        </div>

    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16">

            {{-- Cart Items --}}
            <div class="lg:col-span-7 xl:col-span-8 animate-fade-up">
                <div class="divide-y divide-brand-border">
                    @foreach($cart->items as $item)
                        <div class="flex gap-6 py-8">
                            {{-- Image --}}
                            <a href="{{ route('products.show', $item->product->slug) }}"
                               class="w-24 lg:w-28 flex-shrink-0 bg-brand-surface overflow-hidden block">
                                @if($item->product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $item->product->getFirstMediaUrl('gallery') }}"
                                         alt="{{ $item->product->name }}"
                                         class="w-full aspect-[3/4] object-cover">
                                @else
                                    <div class="w-full aspect-[3/4] bg-brand-cream"></div>
                                @endif
                            </a>

                            {{-- Info --}}
                            <div class="flex-1 flex flex-col justify-between py-1">
                                <div class="space-y-2">
                                    <a href="{{ route('products.show', $item->product->slug) }}"
                                       class="font-display text-xl lg:text-2xl font-light text-brand-dark tracking-tight hover:text-brand-gold transition-colors">
                                        {{ $item->product->name }}
                                    </a>

                                    @if($item->options)
                                        <div class="flex flex-wrap gap-x-4 gap-y-1">
                                            @foreach($item->options as $type => $name)
                                                <span class="text-xs text-brand-muted font-light">
                                                    <span class="font-medium">{{ $type }}:</span> {{ $name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <p class="text-sm text-brand-muted font-light">
                                        EGP {{ number_format($item->unit_price / 100, 2) }} each
                                    </p>
                                </div>

                                <div class="flex items-center justify-between mt-4">
                                    {{-- Qty --}}
                                    <div class="flex items-center gap-3">
                                        <span class="eyebrow">Qty:</span>
                                        <span class="text-sm font-semibold text-brand-dark">{{ $item->quantity }}</span>
                                    </div>

                                    <div class="flex items-center gap-6">
                                        {{-- Line total --}}
                                        <span class="font-display text-lg font-light text-brand-dark">
                                            EGP {{ number_format($item->total_price / 100, 2) }}
                                        </span>
                                        {{-- Remove --}}
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('POST')
                                            <button type="submit"
                                                    class="text-[10px] tracking-ultra uppercase text-brand-muted hover:text-red-500 transition-colors">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-8">
                    <a href="{{ route('products.index') }}" class="link-underline text-xs font-semibold tracking-wider uppercase">
                        ← Continue Shopping
                    </a>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-5 xl:col-span-4 animate-fade-up delay-150">
                <div class="bg-brand-surface p-8 lg:p-10 sticky top-28">
                    <p class="eyebrow mb-6">Order Summary</p>

                    <div class="space-y-4 pb-6 border-b border-brand-border">
                        <div class="flex justify-between text-sm">
                            <span class="text-brand-muted font-light">Subtotal</span>
                            <span class="text-brand-dark">EGP {{ number_format($totals['subtotal'] / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-brand-muted font-light">Shipping</span>
                            <span class="text-brand-dark">Calculated at checkout</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-baseline pt-6 mb-8">
                        <span class="font-display text-xl font-light text-brand-dark">Total</span>
                        <span class="font-display text-2xl font-light text-brand-dark">
                            EGP {{ number_format($totals['total'] / 100, 2) }}
                        </span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full justify-center">
                        Proceed to Checkout
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>

                    <p class="text-center text-xs text-brand-muted font-light mt-5">
                        Taxes and shipping calculated at checkout
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
