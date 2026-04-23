@extends('layouts.storefront')

@section('content')
<!-- Hero Section -->
<div class="relative bg-stone-900 h-[70vh] flex items-center justify-center">
    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Hero Background" class="absolute inset-0 w-full h-full object-cover opacity-50 mix-blend-overlay">
    <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <h1 class="text-5xl md:text-7xl font-serif text-white mb-6 tracking-tight">{{ __('The Art of Subtlety') }}</h1>
        <p class="text-lg md:text-xl text-stone-200 mb-10 font-light max-w-2xl mx-auto">{{ __('Discover our new collection of meticulously crafted essentials, designed for the modern connoisseur.') }}</p>
        
        <div class="max-w-xl mx-auto mb-10">
            <form action="{{ route('products.index') }}" method="GET" class="relative group">
                <input type="text" name="search" placeholder="{{ __('What are you looking for?') }}" 
                       class="w-full bg-white/10 backdrop-blur-md border border-white/20 px-8 py-5 text-white placeholder-stone-300 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all rounded-full text-lg font-light">
                <button type="submit" class="absolute inset-y-0 right-2 rtl:right-auto rtl:left-2 flex items-center pr-4 rtl:pl-4">
                    <svg class="h-6 w-6 text-white group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>
        </div>

        <a href="#collection" class="inline-block bg-white text-stone-900 px-8 py-4 uppercase tracking-widest text-sm font-semibold hover:bg-stone-200 transition-colors duration-300">{{ __('Explore Collection') }}</a>
    </div>
</div>

<!-- Categories Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center mb-12 mt-6">
        <h2 class="text-3xl font-serif text-stone-900 mb-4">{{ __('Explore Categories') }}</h2>
        <div class="w-24 h-px bg-stone-300 mx-auto"></div>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->slug) }}" class="group relative block aspect-[16/9] overflow-hidden bg-stone-200">
                @if($category->getFirstMediaUrl('gallery'))
                    <img src="{{ $category->getFirstMediaUrl('gallery') }}" alt="{{ $category->name }}" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-1000">
                @else
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="{{ $category->name }}" class="object-cover w-full h-full opacity-60">
                @endif
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <h3 class="text-2xl font-serif text-white uppercase tracking-widest">{{ __($category->name) }}</h3>
                </div>
            </a>
        @endforeach
    </div>
</div>

<!-- Featured Products -->
<div id="collection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-serif text-stone-900 mb-4">{{ __('Curated Selection') }}</h2>
        <div class="w-24 h-px bg-stone-300 mx-auto"></div>
    </div>

    @if($latestProducts->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">
            @foreach($latestProducts as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="group block">
                    <div class="relative w-full aspect-[3/4] bg-stone-100 mb-6 overflow-hidden">
                        @if($product->getFirstMediaUrl('gallery'))
                            <img src="{{ $product->getFirstMediaUrl('gallery') }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-700 ease-in-out">
                        @else
                            <img src="https://placehold.co/400x500?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="object-cover w-full h-full opacity-50">
                        @endif
                        @if($product->is_featured)
                            <div class="absolute top-4 left-4 bg-white px-3 py-1 text-xs uppercase tracking-widest font-semibold text-stone-900">{{ __('Featured') }}</div>
                        @endif
                    </div>
                    <div class="text-center">
                        <h3 class="text-lg font-serif text-stone-900 mb-2">{{ __($product->name) }}</h3>
                        <p class="text-stone-500 font-light">EGP {{ number_format($product->base_price / 100, 2) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center text-stone-500 py-12">
            <p class="font-serif italic">{{ __('Check back soon for our new arrivals.') }}</p>
        </div>
    @endif
</div>

<!-- Story Section -->
<div class="bg-stone-100 py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div>
                <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Our Story" class="w-full h-auto object-cover rounded-sm shadow-xl">
            </div>
            <div>
                <h2 class="text-4xl font-serif text-stone-900 mb-6">{{ __('Uncompromising Quality') }}</h2>
                <div class="w-16 h-px bg-stone-400 mb-8"></div>
                <p class="text-stone-600 font-light leading-relaxed mb-6">
                    {{ __('Every piece in our collection is thoughtfully sourced and meticulously crafted. We believe in the power of simplicity, where the quality of materials and the integrity of design speak for themselves.') }}
                </p>
                <p class="text-stone-600 font-light leading-relaxed mb-8">
                    {{ __('Our commitment is to bring you enduring style that transcends seasonal trends, building a wardrobe that lasts a lifetime.') }}
                </p>
                <a href="#" class="inline-block border-b border-stone-900 text-stone-900 pb-1 uppercase tracking-widest text-xs font-semibold hover:text-stone-600 hover:border-stone-600 transition-colors">{{ __('Read Our Story') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
