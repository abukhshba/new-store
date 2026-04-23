@extends('layouts.storefront')

@section('title', (isset($category) ? $category->name : __('Shop')) . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
    <div class="flex flex-col md:flex-row gap-12">
        
        <!-- Sidebar Filters -->
        <div class="w-full md:w-64 flex-shrink-0">
            <h2 class="text-xs uppercase tracking-widest font-bold text-stone-900 mb-6">{{ __('Categories') }}</h2>
            <ul class="space-y-4">
                <li>
                    <a href="{{ route('products.index') }}" 
                       class="text-sm {{ !isset($category) ? 'text-stone-900 font-bold' : 'text-stone-500 hover:text-stone-900' }} transition-colors">
                        {{ __('All Products') }}
                    </a>
                </li>
                @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('categories.show', $cat->slug) }}" 
                           class="text-sm {{ isset($category) && $category->id === $cat->id ? 'text-stone-900 font-bold' : 'text-stone-500 hover:text-stone-900' }} transition-colors">
                            {{ __($cat->name) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Product Grid -->
        <div class="flex-grow">
            <div class="flex justify-between items-end mb-12 border-b border-stone-100 pb-8">
                <div>
                    <h1 class="text-4xl font-serif text-stone-900">
                        @if(request('search'))
                            {{ __('Search Results for') }} "{{ request('search') }}"
                        @elseif(isset($category))
                            {{ __($category->name) }}
                        @else
                            {{ __('All Products') }}
                        @endif
                    </h1>
                    <p class="text-stone-500 font-light mt-2">{{ $products->total() }} {{ __('products found') }}</p>
                </div>
            </div>

            @if($products->isEmpty())
                <div class="text-center py-24 bg-stone-50">
                    <p class="text-xl font-light text-stone-500">{{ __('No products found matching your criteria.') }}</p>
                    <a href="{{ route('products.index') }}" class="mt-4 inline-block border-b border-stone-900 pb-1 text-sm font-semibold uppercase tracking-widest text-stone-900">{{ __('Clear Filters') }}</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
                    @foreach($products as $product)
                        <a href="{{ route('products.show', $product->slug) }}" class="group block">
                            <div class="aspect-[3/4] bg-stone-100 overflow-hidden mb-6 relative">
                                @if($product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $product->getFirstMediaUrl('gallery') }}" alt="{{ $product->name }}" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-700">
                                @else
                                    <img src="https://placehold.co/600x800?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="object-cover w-full h-full opacity-30">
                                @endif
                                
                                <!-- Wishlist Button -->
                                <button type="button" class="absolute top-4 right-4 rtl:right-auto rtl:left-4 p-2 bg-white/80 backdrop-blur rounded-full opacity-0 group-hover:opacity-100 transition-opacity hover:bg-white text-stone-400 hover:text-red-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                </button>
                            </div>
                            <div class="text-center">
                                <h3 class="text-lg font-serif text-stone-900 mb-2">{{ __($product->name) }}</h3>
                                <p class="text-stone-500 font-light">EGP {{ number_format($product->base_price / 100, 2) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-16 border-t border-stone-100 pt-12">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
