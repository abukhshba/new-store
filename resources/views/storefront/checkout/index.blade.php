@extends('layouts.storefront')

@section('title', 'Checkout — ' . config('app.name'))

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-12 lg:py-16">

    {{-- Header --}}
    <div class="mb-10 pb-8 border-b border-brand-border animate-fade-up">
        <p class="eyebrow mb-2">Almost there</p>
        <h1 class="font-display text-5xl lg:text-6xl font-light tracking-tighter text-brand-dark">Checkout</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16">

        {{-- ── Form ────────────────────────────────────────────────────── --}}
        <div class="lg:col-span-7 animate-fade-up"
             x-data="{ addressMode: '{{ $addresses->isNotEmpty() ? 'saved' : 'new' }}' }">

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-8 border border-red-200 bg-red-50 p-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <p class="text-xs text-red-600">{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            @if(session('error'))
                <div class="mb-8 border border-red-200 bg-red-50 p-5">
                    <p class="text-xs text-red-600">{{ session('error') }}</p>
                </div>
            @endif

            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-10">
                @csrf

                {{-- Saved Addresses --}}
                @if($addresses->isNotEmpty())
                    <div class="bg-brand-surface border border-brand-border p-6 space-y-5">
                        <div class="flex items-center justify-between">
                            <p class="eyebrow">Saved Addresses</p>
                            <button type="button"
                                    x-show="addressMode === 'saved'"
                                    @click="addressMode = 'new'"
                                    class="text-[10px] tracking-ultra uppercase text-brand-muted hover:text-brand-dark underline transition-colors">
                                Add New
                            </button>
                            <button type="button"
                                    x-show="addressMode === 'new'"
                                    x-cloak
                                    @click="addressMode = 'saved'"
                                    class="text-[10px] tracking-ultra uppercase text-brand-muted hover:text-brand-dark underline transition-colors">
                                Use Saved
                            </button>
                        </div>

                        <div x-show="addressMode === 'saved'" class="space-y-3">
                            @foreach($addresses as $address)
                                <label class="block cursor-pointer">
                                    <input type="radio" name="use_saved_address" value="{{ $address->id }}"
                                           {{ $address->id === $defaultAddress->id ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="p-4 border border-brand-border peer-checked:border-brand-dark bg-white peer-checked:bg-brand-bg transition-all duration-200 cursor-pointer">
                                        <div class="flex justify-between items-start gap-4">
                                            <div class="space-y-1">
                                                <p class="text-sm font-semibold text-brand-dark">{{ $address->shipping_name }}</p>
                                                <p class="text-xs text-brand-muted font-light">{{ $address->full_address }}</p>
                                                <p class="text-xs text-brand-muted font-light">{{ $address->shipping_phone }}</p>
                                            </div>
                                            @if($address->is_default)
                                                <span class="chip">Default</span>
                                            @endif
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- New Address Form --}}
                <div x-show="addressMode === 'new' || {{ $addresses->isEmpty() ? 'true' : 'false' }}"
                     class="space-y-8">

                    <div>
                        <p class="eyebrow mb-6">Shipping Details</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
                            <div>
                                <label class="block text-[10px] tracking-ultra uppercase font-semibold text-brand-muted mb-2">
                                    Full Name <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="shipping_name"
                                       value="{{ old('shipping_name', auth()->user()?->name) }}"
                                       :required="addressMode === 'new'"
                                       class="field">
                            </div>
                            <div>
                                <label class="block text-[10px] tracking-ultra uppercase font-semibold text-brand-muted mb-2">
                                    Phone <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="shipping_phone"
                                       value="{{ old('shipping_phone', auth()->user()?->phone) }}"
                                       :required="addressMode === 'new'"
                                       class="field">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-6 gap-y-6">
                        @foreach(['governorate' => 'Governorate', 'city' => 'City', 'town' => 'Town'] as $name => $label)
                            <div>
                                <label class="block text-[10px] tracking-ultra uppercase font-semibold text-brand-muted mb-2">
                                    {{ $label }} <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="{{ $name }}" value="{{ old($name) }}" :required="addressMode === 'new'" class="field">
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-6 gap-y-6">
                        @foreach(['street' => 'Street', 'building' => 'Building', 'apartment' => 'Apartment'] as $name => $label)
                            <div>
                                <label class="block text-[10px] tracking-ultra uppercase font-semibold text-brand-muted mb-2">
                                    {{ $label }} <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="{{ $name }}" value="{{ old($name) }}" :required="addressMode === 'new'" class="field">
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <label class="block text-[10px] tracking-ultra uppercase font-semibold text-brand-muted mb-2">
                            Additional Details <span class="text-brand-muted font-light normal-case tracking-normal">(optional)</span>
                        </label>
                        <textarea name="address_details" rows="2" class="field resize-none">{{ old('address_details') }}</textarea>
                    </div>

                    @auth
                        <div class="space-y-3 pt-2">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="save_address" value="1" checked
                                       class="w-4 h-4 border-brand-border text-brand-dark rounded-none focus:ring-0 focus:ring-offset-0">
                                <span class="text-sm text-brand-muted font-light group-hover:text-brand-dark transition-colors">Save address for future orders</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="set_default" value="1"
                                       class="w-4 h-4 border-brand-border text-brand-dark rounded-none focus:ring-0 focus:ring-offset-0">
                                <span class="text-sm text-brand-muted font-light group-hover:text-brand-dark transition-colors">Set as default address</span>
                            </label>
                        </div>
                    @endauth
                </div>

                {{-- Notes --}}
                <div>
                    <label class="block text-[10px] tracking-ultra uppercase font-semibold text-brand-muted mb-2">
                        Delivery Notes <span class="text-brand-muted font-light normal-case tracking-normal">(optional)</span>
                    </label>
                    <textarea name="shipping_notes" rows="2" placeholder="e.g. Leave at front door" class="field resize-none">{{ old('shipping_notes') }}</textarea>
                </div>

                {{-- Payment --}}
                <div>
                    <p class="eyebrow mb-4">Payment</p>
                    <div class="flex items-center gap-4 p-5 border border-brand-border bg-brand-surface">
                        <div class="w-8 h-8 border border-brand-border flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-brand-dark">Cash on Delivery</p>
                            <p class="text-xs text-brand-muted font-light">Pay when your order arrives</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-4 text-sm">
                    Place Order
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </form>
        </div>

        {{-- ── Order Summary ────────────────────────────────────────────── --}}
        <div class="lg:col-span-5 animate-fade-up delay-150">
            <div class="bg-brand-surface border border-brand-border p-8 lg:p-10 sticky top-28">
                <p class="eyebrow mb-6">Your Order</p>

                {{-- Items --}}
                <div class="space-y-5 pb-6 border-b border-brand-border max-h-72 overflow-y-auto">
                    @foreach($cart->items as $item)
                        <div class="flex gap-4">
                            <div class="w-14 flex-shrink-0 bg-white overflow-hidden relative">
                                @if($item->product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $item->product->getFirstMediaUrl('gallery') }}" class="w-full aspect-[3/4] object-cover">
                                @else
                                    <div class="w-full aspect-[3/4] bg-brand-cream"></div>
                                @endif
                                <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-brand-dark text-white text-[9px] font-bold flex items-center justify-center">
                                    {{ $item->quantity }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-brand-dark truncate">{{ $item->product->name }}</p>
                                @if($item->options)
                                    @foreach($item->options as $type => $name)
                                        <p class="text-[10px] text-brand-muted font-light">{{ $type }}: {{ $name }}</p>
                                    @endforeach
                                @endif
                            </div>
                            <p class="text-sm text-brand-dark flex-shrink-0 font-light">EGP {{ number_format($item->total_price / 100, 2) }}</p>
                        </div>
                    @endforeach
                </div>

                {{-- Totals --}}
                <div class="space-y-3 py-6 border-b border-brand-border">
                    <div class="flex justify-between text-sm">
                        <span class="text-brand-muted font-light">Subtotal</span>
                        <span class="text-brand-dark">EGP {{ number_format($totals['subtotal'] / 100, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-brand-muted font-light">Shipping</span>
                        <span class="text-brand-success font-medium">Free</span>
                    </div>
                </div>

                <div class="flex justify-between items-baseline pt-6">
                    <span class="font-display text-xl font-light text-brand-dark">Total</span>
                    <span class="font-display text-2xl font-light text-brand-dark">
                        EGP {{ number_format($totals['total'] / 100, 2) }}
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
