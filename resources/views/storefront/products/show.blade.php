@extends('layouts.storefront')

@section('title', $product->name . ' — ' . config('app.name'))

@section('content')
<div class="max-w-[1440px] mx-auto px-6 lg:px-12 py-8 lg:py-12"
     x-data="productOptionSelector({{ $product->base_price / 100 }}, {{ json_encode($groupedOptions) }})">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-[11px] tracking-wider uppercase text-brand-muted mb-10" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-brand-dark transition-colors">Home</a>
        <span class="text-brand-border">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-brand-dark transition-colors">Shop</a>
        <span class="text-brand-border">/</span>
        <span class="text-brand-dark">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-20">

        {{-- ── Images ─────────────────────────────────────────────────── --}}
        <div x-data="{ mainImage: '{{ $product->getFirstMediaUrl('gallery') ?: '' }}' }" class="space-y-3 animate-fade-up">
            <div class="aspect-[3/4] bg-brand-surface overflow-hidden">
                <img :src="mainImage || 'https://placehold.co/800x1000/F3F0EB/8A877F?text={{ urlencode($product->name) }}'"
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover transition-opacity duration-500">
            </div>
            @if($product->getMedia('gallery')->count() > 1)
                <div class="grid grid-cols-5 gap-2">
                    @foreach($product->getMedia('gallery') as $media)
                        <button type="button"
                                @click="mainImage = '{{ $media->getUrl() }}'"
                                class="aspect-square overflow-hidden border-2 transition-all duration-200"
                                :class="mainImage === '{{ $media->getUrl() }}' ? 'border-brand-dark' : 'border-transparent hover:border-brand-muted'">
                            <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ── Product Info ──────────────────────────────────────────── --}}
        <div class="flex flex-col gap-8 animate-fade-up delay-150 py-2 lg:py-6">

            {{-- Name & Price --}}
            <div class="space-y-3">
                <h1 class="font-display text-4xl lg:text-5xl font-light tracking-tighter text-brand-dark leading-tight">
                    {{ $product->name }}
                </h1>
                <p class="font-display text-2xl font-light text-brand-dark">
                    EGP <span x-text="currentPrice"></span>
                </p>
            </div>

            {{-- Divider --}}
            <div class="divider"></div>

            {{-- Description --}}
            @if($product->description)
                <div class="prose text-brand-muted text-sm leading-relaxed font-light">
                    {!! $product->description !!}
                </div>
            @endif

            {{-- Add to Cart Form --}}
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                {{-- Options --}}
                @if($groupedOptions->isNotEmpty())
                    @foreach($groupedOptions as $type => $options)
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <label class="eyebrow">{{ $type }}</label>
                                <span x-show="!selections['{{ $type }}']" class="text-[10px] text-red-400 tracking-wider uppercase font-semibold">Required</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($options as $option)
                                    <button type="button"
                                            @click="selectOption('{{ $type }}', '{{ $option->name }}', {{ $option->price_adjustment / 100 }})"
                                            :class="selections['{{ $type }}'] === '{{ $option->name }}'
                                                ? 'bg-brand-dark text-white border-brand-dark'
                                                : 'bg-transparent text-brand-muted border-brand-border hover:border-brand-dark hover:text-brand-dark'"
                                            class="px-5 py-2.5 border text-xs font-semibold tracking-wider uppercase transition-all duration-200 min-w-[56px] text-center">
                                        {{ $option->name }}
                                    </button>
                                @endforeach
                            </div>
                            <input type="hidden" :name="'options[{{ $type }}]'" :value="selections['{{ $type }}']">
                        </div>
                    @endforeach
                @endif

                {{-- Qty + Add --}}
                <div class="flex items-stretch gap-3">
                    <div class="flex items-center border border-brand-border">
                        <label for="quantity" class="sr-only">Quantity</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="99"
                               class="w-16 text-center bg-transparent border-0 py-4 text-sm text-brand-dark focus:ring-0 focus:outline-none">
                    </div>

                    <button type="submit"
                            :disabled="!isReady"
                            class="flex-1 btn-primary justify-center disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-brand-dark disabled:hover:border-brand-dark">
                        <span x-text="isReady ? '{{ __('Add to Cart') }}' : '{{ __('Select Options First') }}'"></span>
                    </button>

                    {{-- Wishlist --}}
                    @auth
                        @php $isInWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                        <form action="{{ $isInWishlist ? route('wishlist.destroy', $product->id) : route('wishlist.store', $product->id) }}" method="POST">
                            @csrf
                            @if($isInWishlist) @method('DELETE') @endif
                            <button type="submit"
                                    class="w-14 h-full border border-brand-border flex items-center justify-center transition-all duration-200 hover:border-red-300 hover:text-red-500 {{ $isInWishlist ? 'text-red-500 border-red-200' : 'text-brand-muted' }}"
                                    title="{{ $isInWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                                <svg class="w-5 h-5" fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>
            </form>

            {{-- Trust signals --}}
            <div class="divider"></div>
            <div class="grid grid-cols-2 gap-4">
                @foreach([
                    ['icon' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H3m9 0h9.75M9 19.5V7.5m6 12V7.5', 'text' => 'Free Shipping & Returns'],
                    ['icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z', 'text' => 'Secure Checkout'],
                ] as $t)
                    <div class="flex items-center gap-2.5 text-xs text-brand-muted">
                        <svg class="w-4 h-4 flex-shrink-0 text-brand-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $t['icon'] }}"/>
                        </svg>
                        {{ $t['text'] }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Reviews ─────────────────────────────────────────────────────── --}}
    <div class="mt-24 lg:mt-32 border-t border-brand-border pt-16">
        <div class="max-w-4xl">
            <h2 class="font-display text-4xl font-light tracking-tighter text-brand-dark mb-12">Customer Reviews</h2>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                {{-- Rating summary + form --}}
                <div class="space-y-8">
                    <div class="text-center border border-brand-border p-8">
                        <p class="font-display text-6xl font-light text-brand-dark mb-2">
                            {{ number_format($product->reviews()->avg('rating') ?: 0, 1) }}
                        </p>
                        <div class="flex justify-center gap-1 mb-2">
                            @for($i=1; $i<=5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($product->reviews()->avg('rating') ?: 0) ? 'text-brand-gold fill-current' : 'text-brand-border fill-current' }}" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-xs text-brand-muted font-light">{{ $product->reviews()->count() }} reviews</p>
                    </div>

                    @auth
                        <form action="{{ route('reviews.store', $product->id) }}" method="POST" class="space-y-5">
                            @csrf
                            <p class="eyebrow">Write a Review</p>
                            <div>
                                <label class="block text-xs font-semibold text-brand-muted mb-2 uppercase tracking-wider">Rating</label>
                                <select name="rating" class="field text-sm">
                                    @for($i=5; $i>=1; $i--)
                                        <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Star' : 'Stars' }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-muted mb-2 uppercase tracking-wider">Comment</label>
                                <textarea name="comment" rows="4" required placeholder="Share your experience..."
                                          class="field resize-none text-sm"></textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full justify-center">Submit Review</button>
                        </form>
                    @else
                        <div class="border border-dashed border-brand-border p-6 text-center space-y-3">
                            <p class="text-sm text-brand-muted font-light">Sign in to leave a review.</p>
                            <a href="{{ route('login') }}" class="link-underline text-xs font-semibold tracking-wider uppercase">Sign In</a>
                        </div>
                    @endauth
                </div>

                {{-- Reviews list --}}
                <div class="lg:col-span-2">
                    @if($product->reviews->isEmpty())
                        <p class="text-brand-muted text-sm font-light py-12 text-center border border-dashed border-brand-border">
                            No reviews yet — be the first!
                        </p>
                    @else
                        <div class="divide-y divide-brand-border">
                            @foreach($product->reviews as $review)
                                <div class="py-8 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-brand-dark">{{ $review->user->name }}</p>
                                            <p class="text-xs text-brand-muted font-light mt-0.5">{{ $review->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div class="flex gap-0.5">
                                            @for($i=1; $i<=5; $i++)
                                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-brand-gold fill-current' : 'text-brand-border fill-current' }}" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-sm text-brand-muted font-light leading-relaxed">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('productOptionSelector', (basePrice, groupedOptions) => ({
            basePrice, groupedOptions,
            selections: {}, adjustments: {},
            currentPrice: basePrice.toFixed(2),
            init() {
                Object.keys(this.groupedOptions).forEach(t => {
                    this.selections[t] = null;
                    this.adjustments[t] = 0;
                });
            },
            selectOption(type, name, adjustment) {
                this.selections[type] = name;
                this.adjustments[type] = adjustment;
                let total = this.basePrice;
                Object.values(this.adjustments).forEach(a => total += a);
                this.currentPrice = total.toFixed(2);
            },
            get isReady() {
                return Object.keys(this.groupedOptions).length === 0 ||
                       Object.values(this.selections).every(v => v !== null);
            }
        }))
    })
</script>
@endsection
