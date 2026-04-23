@extends('layouts.storefront')

@section('title', __('My Wishlist') . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-serif text-stone-900 mb-12 border-b border-stone-200 pb-4">{{ __('My Wishlist') }}</h1>

    @if($wishlistItems->isEmpty())
        <div class="text-center py-24">
            <p class="text-xl font-light text-stone-500 mb-8">{{ __('Your wishlist is currently empty.') }}</p>
            <a href="{{ route('products.index') }}" class="inline-block border-b border-stone-900 text-stone-900 pb-1 uppercase tracking-widest text-sm font-semibold hover:text-stone-600 hover:border-stone-600 transition-colors">{{ __('Return to Shop') }}</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($wishlistItems as $item)
                <div class="group">
                    <div class="aspect-[3/4] bg-stone-100 overflow-hidden mb-4 relative">
                        @if($item->product->getFirstMediaUrl('gallery'))
                            <img src="{{ $item->product->getFirstMediaUrl('gallery') }}" alt="{{ $item->product->name }}" class="object-cover w-full h-full">
                        @else
                            <img src="https://placehold.co/600x800?text={{ urlencode($item->product->name) }}" alt="{{ $item->product->name }}" class="object-cover w-full h-full opacity-30">
                        @endif
                        
                        <form action="{{ route('wishlist.destroy', $item->product->id) }}" method="POST" class="absolute top-4 right-4 rtl:right-auto rtl:left-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 bg-white rounded-full text-red-500 shadow-sm hover:bg-red-50 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                            </button>
                        </form>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('products.show', $item->product->slug) }}" class="block">
                            <h3 class="text-sm font-serif text-stone-900 mb-1">{{ __($item->product->name) }}</h3>
                            <p class="text-xs text-stone-500">EGP {{ number_format($item->product->base_price / 100, 2) }}</p>
                        </a>
                        <form action="{{ route('cart.add') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="text-[10px] uppercase tracking-widest font-bold text-stone-900 border-b border-stone-900 pb-0.5 hover:text-stone-600 hover:border-stone-600 transition-colors">
                                {{ __('Add to Cart') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
