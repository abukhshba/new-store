@extends('layouts.storefront')

@section('title', $product->name . ' - ' . config('app.name', 'Awesome Store'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16" 
     x-data="productOptionSelector({{ $product->base_price / 100 }}, {{ json_encode($groupedOptions) }})">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-sm text-stone-500 mb-6 font-light" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2 rtl:space-x-reverse">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition">{{ __('Home') }}</a>
            </li>
            <li><span class="mx-2">/</span></li>
            <li aria-current="page" class="text-stone-900 font-medium">{{ __($product->name) }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-16">
        
        <!-- Images -->
        <div class="space-y-4" x-data="{ mainImage: '{{ $product->getFirstMediaUrl('gallery') ?: 'https://placehold.co/800x1000?text=' . urlencode($product->name) }}' }">
            <div class="aspect-[3/4] w-full bg-stone-100 overflow-hidden relative">
                <img :src="mainImage" alt="{{ $product->name }}" class="object-cover w-full h-full transition-opacity duration-300">
            </div>
            @if($product->getMedia('gallery')->count() > 1)
                <div class="grid grid-cols-4 gap-4">
                    @foreach($product->getMedia('gallery') as $media)
                        <div class="aspect-square bg-stone-100 overflow-hidden cursor-pointer border-2 transition-all"
                             :class="mainImage === '{{ $media->getUrl() }}' ? 'border-stone-900' : 'border-transparent hover:border-stone-300'"
                             @click="mainImage = '{{ $media->getUrl() }}'">
                            <img src="{{ $media->getUrl() }}" class="object-cover w-full h-full">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="flex flex-col pt-4">
            <h1 class="text-4xl font-serif text-stone-900 mb-4">{{ __($product->name) }}</h1>
            
            <p class="text-2xl font-light text-stone-900 mb-8">
                EGP <span x-text="currentPrice"></span>
            </p>

            <div class="prose prose-stone font-light text-stone-600 mb-10">
                {!! __($product->description) !!}
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="mt-auto">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                @if($groupedOptions->isNotEmpty())
                    <div class="space-y-8 mb-10">
                        @foreach($groupedOptions as $type => $options)
                            <div>
                                <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-4">
                                    {{ __($type) }}
                                    <span x-show="!selections['{{ $type }}']" class="text-red-400 font-light text-[10px] ml-2">({{ __('Required') }})</span>
                                </label>
                                <div class="flex flex-wrap gap-3">
                                    @foreach($options as $option)
                                        <button type="button" 
                                                @click="selectOption('{{ $type }}', '{{ $option->name }}', {{ $option->price_adjustment / 100 }})"
                                                :class="selections['{{ $type }}'] == '{{ $option->name }}' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-200 text-stone-600 hover:border-stone-400'"
                                                class="px-6 py-3 border text-sm font-light transition-all duration-300 min-w-[60px] text-center">
                                            {{ __($option->name) }}
                                        </button>
                                    @endforeach
                                </div>
                                <input type="hidden" :name="'options[' + '{{ $type }}' + ']'" :value="selections['{{ $type }}']">
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="flex items-end gap-4 rtl:flex-row-reverse">
                    <div class="w-24">
                        <label for="quantity" class="block text-sm uppercase tracking-widest font-semibold text-stone-900 mb-3">{{ __('Qty') }}</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="10" 
                               class="block w-full bg-transparent border border-stone-300 px-4 py-3 text-center text-stone-900 focus:outline-none focus:ring-0 focus:border-stone-900 rounded-none">
                    </div>
                    
                    <button type="submit" 
                            :disabled="!isReady"
                            class="flex-1 bg-stone-900 text-white px-8 py-4 uppercase tracking-widest text-sm font-semibold hover:bg-stone-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-text="isReady ? '{{ __('Add to Cart') }}' : '{{ __('Select Options') }}'"></span>
                    </button>

                    @auth
                        @php
                            $isInWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists();
                        @endphp
                        <form action="{{ $isInWishlist ? route('wishlist.destroy', $product->id) : route('wishlist.store', $product->id) }}" method="POST">
                            @csrf
                            @if($isInWishlist) @method('DELETE') @endif
                            <button type="submit" 
                                    class="p-4 border border-stone-300 hover:border-stone-900 transition-colors {{ $isInWishlist ? 'text-red-500' : 'text-stone-400 hover:text-red-500' }}"
                                    title="{{ $isInWishlist ? __('Remove from Wishlist') : __('Add to Wishlist') }}">
                                <svg class="w-6 h-6" fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>
            </form>
            
            <div class="mt-12 pt-8 border-t border-stone-200">
                <div class="flex items-center space-x-4 rtl:space-x-reverse text-sm text-stone-500 font-light">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ __('Free shipping & returns') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-24 border-t border-stone-200 pt-16">
        <h2 class="text-3xl font-serif text-stone-900 mb-12 text-center">{{ __('Customer Reviews') }}</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <!-- Review Stats -->
            <div class="lg:col-span-1">
                <div class="bg-stone-50 p-8 text-center">
                    <p class="text-5xl font-serif text-stone-900 mb-2">{{ number_format($product->reviews()->avg('rating') ?: 5, 1) }}</p>
                    <div class="flex justify-center text-stone-900 mb-4">
                        @for($i=1; $i<=5; $i++)
                            <svg class="w-5 h-5 {{ $i <= ($product->reviews()->avg('rating') ?: 5) ? 'fill-current' : 'text-stone-300' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-sm text-stone-500 font-light">{{ __('Based on') }} {{ $product->reviews()->count() }} {{ __('reviews') }}</p>
                </div>

                @auth
                    <div class="mt-8">
                        <h3 class="text-lg font-serif text-stone-900 mb-4">{{ __('Write a Review') }}</h3>
                        <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Rating') }}</label>
                                <select name="rating" class="w-full bg-transparent border-stone-300 focus:border-stone-900 rounded-none text-sm">
                                    <option value="5">5 {{ __('Stars') }}</option>
                                    <option value="4">4 {{ __('Stars') }}</option>
                                    <option value="3">3 {{ __('Stars') }}</option>
                                    <option value="2">2 {{ __('Stars') }}</option>
                                    <option value="1">1 {{ __('Star') }}</option>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Your Review') }}</label>
                                <textarea name="comment" rows="4" required class="w-full bg-transparent border-stone-300 focus:border-stone-900 rounded-none text-sm font-light" placeholder="{{ __('Share your thoughts...') }}"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-stone-900 text-white py-3 uppercase tracking-widest text-xs font-semibold hover:bg-stone-800 transition-colors">
                                {{ __('Submit Review') }}
                            </button>
                        </form>
                    </div>
                @else
                    <div class="mt-8 p-6 border border-dashed border-stone-300 text-center">
                        <p class="text-sm text-stone-500 font-light mb-4">{{ __('Please log in to leave a review.') }}</p>
                        <a href="{{ route('login') }}" class="text-xs uppercase tracking-widest font-bold text-stone-900 border-b border-stone-900 pb-0.5">{{ __('Login') }}</a>
                    </div>
                @endauth
            </div>

            <!-- Reviews List -->
            <div class="lg:col-span-2">
                @if($product->reviews->isEmpty())
                    <p class="text-center text-stone-400 font-light py-12">{{ __('No reviews yet. Be the first to review this product!') }}</p>
                @else
                    <div class="space-y-12">
                        @foreach($product->reviews as $review)
                            <div class="border-b border-stone-100 pb-8">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <p class="font-serif text-stone-900">{{ $review->user->name }}</p>
                                        <p class="text-xs text-stone-400 mt-1">{{ $review->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="flex text-stone-900">
                                        @for($i=1; $i<=5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'fill-current' : 'text-stone-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-stone-600 font-light leading-relaxed">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('productOptionSelector', (basePrice, groupedOptions) => ({
            basePrice: basePrice,
            groupedOptions: groupedOptions,
            selections: {},
            adjustments: {},
            currentPrice: basePrice.toFixed(2),

            init() {
                Object.keys(this.groupedOptions).forEach(type => {
                    this.selections[type] = null;
                    this.adjustments[type] = 0;
                });
            },

            selectOption(type, name, adjustment) {
                this.selections[type] = name;
                this.adjustments[type] = adjustment;
                this.calculatePrice();
            },

            calculatePrice() {
                let total = this.basePrice;
                Object.values(this.adjustments).forEach(adj => total += adj);
                this.currentPrice = total.toFixed(2);
            },

            get isReady() {
                return Object.values(this.selections).every(val => val !== null);
            }
        }))
    })
</script>
@endsection
