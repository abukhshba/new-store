@extends('layouts.storefront')

@section('title', 'Your Cart - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <h1 class="text-4xl font-serif text-stone-900 mb-12 border-b border-stone-200 pb-4">{{ __('Your Shopping Cart') }}</h1>

    @if($cart->items->isEmpty())
        <div class="text-center py-24">
            <p class="text-xl font-light text-stone-500 mb-8">{{ __('Your cart is currently empty.') }}</p>
            <a href="{{ route('home') }}" class="inline-block border-b border-stone-900 text-stone-900 pb-1 uppercase tracking-widest text-sm font-semibold hover:text-stone-600 hover:border-stone-600 transition-colors">{{ __('Return to Shop') }}</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-8">
                <table class="w-full text-left border-collapse rtl:text-right">
                    <thead>
                        <tr class="border-b border-stone-200">
                            <th class="pb-4 text-sm uppercase tracking-widest font-semibold text-stone-900">{{ __('Product') }}</th>
                            <th class="pb-4 text-sm uppercase tracking-widest font-semibold text-stone-900 text-center">{{ __('Quantity') }}</th>
                            <th class="pb-4 text-sm uppercase tracking-widest font-semibold text-stone-900 text-right rtl:text-left">{{ __('Total') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @foreach($cart->items as $item)
                            <tr>
                                <td class="py-8 flex items-center gap-6">
                                    <div class="w-24 h-32 bg-stone-100 flex-shrink-0">
                                        @if($item->product->getFirstMediaUrl('gallery'))
                                            <img src="{{ $item->product->getFirstMediaUrl('gallery') }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('products.show', $item->product->slug) }}" class="text-lg font-serif text-stone-900 hover:text-stone-600 transition-colors">{{ __($item->product->name) }}</a>
                                        
                                        @if($item->options)
                                            <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1">
                                                @foreach($item->options as $type => $name)
                                                    <p class="text-xs font-light text-stone-500"><span class="font-medium text-stone-700">{{ __($type) }}:</span> {{ __($name) }}</p>
                                                @endforeach
                                            </div>
                                        @endif

                                        <p class="text-sm text-stone-900 mt-2">EGP {{ number_format($item->unit_price / 100, 2) }}</p>
                                        
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="mt-4">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" class="text-xs uppercase tracking-widest text-stone-500 hover:text-red-600 transition-colors border-b border-transparent hover:border-red-600 pb-0.5">{{ __('Remove') }}</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="py-8 text-center align-middle">
                                    <span class="text-stone-900">{{ $item->quantity }}</span>
                                </td>
                                <td class="py-8 text-right rtl:text-left align-middle text-stone-900">
                                    EGP {{ number_format($item->total_price / 100, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="lg:col-span-4">
                <div class="bg-stone-100 p-8">
                    <h2 class="text-lg font-serif text-stone-900 mb-6 border-b border-stone-300 pb-4">{{ __('Order Summary') }}</h2>
                    
                    <div class="space-y-4 mb-8 text-stone-600 font-light">
                        <div class="flex justify-between">
                            <span>{{ __('Subtotal') }}</span>
                            <span>EGP {{ number_format($totals['subtotal'] / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>{{ __('Shipping') }}</span>
                            <span>{{ __('Calculated at checkout') }}</span>
                        </div>
                    </div>
                    
                    <div class="border-t border-stone-300 pt-6 mb-8 flex justify-between items-center text-lg font-serif text-stone-900">
                        <span>{{ __('Total') }}</span>
                        <span>EGP {{ number_format($totals['total'] / 100, 2) }}</span>
                    </div>
                    
                    <a href="{{ route('checkout.index') }}" class="block w-full bg-stone-900 text-white text-center px-8 py-4 uppercase tracking-widest text-sm font-semibold hover:bg-stone-800 transition-colors">
                        {{ __('Proceed to Checkout') }}
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
