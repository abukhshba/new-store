@extends('layouts.storefront')

@section('title', 'Checkout - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-serif text-stone-900 mb-12 border-b border-stone-200 pb-4">{{ __('Checkout') }}</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 flex-col-reverse lg:flex-row">
        
        <div class="lg:col-span-7" x-data="{ addressMode: '{{ $addresses->isNotEmpty() ? 'saved' : 'new' }}' }">
            @if ($errors->any())
                <div class="mb-8 bg-red-50 border border-red-200 p-6 text-red-700 font-light">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-8 bg-red-50 border border-red-200 p-6 text-red-700 font-light">
                    {{ session('error') }}
                </div>
            @endif

            <h2 class="text-2xl font-serif text-stone-900 mb-8">{{ __('Shipping Details') }}</h2>
            
            <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                @csrf
                
                @if($addresses->isNotEmpty())
                    <div class="mb-10 bg-stone-50 p-6 border border-stone-200">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm uppercase tracking-widest font-bold text-stone-900">{{ __('Saved Addresses') }}</h3>
                            <button type="button" @click="addressMode = 'new'" x-show="addressMode === 'saved'" class="text-xs text-stone-500 hover:text-stone-900 underline">{{ __('Add New Address') }}</button>
                            <button type="button" @click="addressMode = 'saved'" x-show="addressMode === 'new'" class="text-xs text-stone-500 hover:text-stone-900 underline">{{ __('Use Saved Address') }}</button>
                        </div>

                        <div x-show="addressMode === 'saved'" class="space-y-4">
                            @foreach($addresses as $address)
                                <label class="block cursor-pointer group">
                                    <input type="radio" name="use_saved_address" value="{{ $address->id }}" 
                                           {{ $address->id === $defaultAddress->id ? 'checked' : '' }}
                                           class="sr-only peer">
                                    <div class="p-4 border border-stone-200 peer-checked:border-stone-900 peer-checked:bg-white transition-all">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-semibold text-stone-900">{{ $address->shipping_name }}</p>
                                                <p class="text-sm text-stone-600 font-light mt-1">{{ $address->full_address }}</p>
                                                <p class="text-sm text-stone-500 mt-1">{{ $address->shipping_phone }}</p>
                                            </div>
                                            @if($address->is_default)
                                                <span class="text-[10px] uppercase tracking-tighter bg-stone-200 px-2 py-1">{{ __('Default') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div x-show="addressMode === 'new' || {{ $addresses->isEmpty() ? 'true' : 'false' }}" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Shipping Name') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', auth()->user()?->name) }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Shipping Phone') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone', auth()->user()?->phone) }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Governorate') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="governorate" value="{{ old('governorate') }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('City') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Town') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="town" value="{{ old('town') }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1">
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Street') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="street" value="{{ old('street') }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Building') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="building" value="{{ old('building') }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Apartment') }} <span class="text-red-500">*</span></label>
                            <input type="text" name="apartment" value="{{ old('apartment') }}" :required="addressMode === 'new'" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2">{{ __('Full Address Details') }} ({{ __('Optional') }})</label>
                        <textarea name="address_details" rows="2" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">{{ old('address_details') }}</textarea>
                    </div>

                    @auth
                        <div class="flex flex-col gap-2 mt-4">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="save_address" value="1" checked class="border-stone-300 text-stone-900 focus:ring-0">
                                <span class="text-sm text-stone-600 font-light group-hover:text-stone-900 transition-colors">{{ __('Save this address for future use') }}</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="set_default" value="1" class="border-stone-300 text-stone-900 focus:ring-0">
                                <span class="text-sm text-stone-600 font-light group-hover:text-stone-900 transition-colors">{{ __('Make this my default address') }}</span>
                            </label>
                        </div>
                    @endauth
                </div>

                <div class="mt-10">
                    <label class="block text-xs uppercase tracking-widest font-semibold text-stone-900 mb-2 mt-2">{{ __('Shipping Notes') }} ({{ __('Optional') }})</label>
                    <textarea name="shipping_notes" rows="2" placeholder="{{ __('e.g. Please leave at the front desk') }}" class="w-full border-stone-300 bg-transparent px-4 py-3 focus:ring-0 focus:border-stone-900 rounded-none">{{ old('shipping_notes') }}</textarea>
                </div>

                <h2 class="text-2xl font-serif text-stone-900 mb-6 mt-12 border-t border-stone-200 pt-8">{{ __('Payment') }}</h2>
                <div class="bg-stone-100 p-6 mb-8 text-stone-500 font-light text-center border border-stone-200">
                    {{ __('Cash on Delivery') }}
                </div>

                <button type="submit" class="w-full bg-stone-900 text-white px-8 py-4 uppercase tracking-widest text-sm font-semibold hover:bg-stone-800 transition-colors">
                    {{ __('Place Order') }}
                </button>
            </form>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-stone-50 border border-stone-200 p-8 sticky top-24">
                <h2 class="text-lg font-serif text-stone-900 mb-6 border-b border-stone-200 pb-4">{{ __('Your Order') }}</h2>
                
                <div class="space-y-6 mb-8 max-h-96 overflow-y-auto pr-2">
                    @foreach($cart->items as $item)
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-20 bg-stone-200 flex-shrink-0 relative">
                                @if($item->product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $item->product->getFirstMediaUrl('gallery') }}" class="w-full h-full object-cover">
                                @endif
                                <span class="absolute -top-2 -right-2 rtl:-right-auto rtl:-left-2 bg-stone-500 text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full">{{ $item->quantity }}</span>
                            </div>
                            <div class="flex-grow">
                                <h3 class="text-sm font-serif text-stone-900">{{ __($item->product->name) }}</h3>
                                @if($item->options)
                                    <div class="flex flex-wrap gap-x-3 gap-y-0.5 mt-1">
                                        @foreach($item->options as $type => $name)
                                            <p class="text-[10px] text-stone-500"><span class="font-medium">{{ __($type) }}:</span> {{ __($name) }}</p>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="text-sm text-stone-900">
                                EGP {{ number_format($item->total_price / 100, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-stone-200 pt-6 space-y-4 mb-6 text-sm text-stone-600 font-light">
                    <div class="flex justify-between">
                        <span>{{ __('Subtotal') }}</span>
                        <span>EGP {{ number_format($totals['subtotal'] / 100, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>{{ __('Shipping') }}</span>
                        <span>{{ __('Free') }}</span>
                    </div>
                </div>

                <div class="border-t border-stone-200 pt-6 flex justify-between items-center text-xl font-serif text-stone-900">
                    <span>{{ __('Total') }}</span>
                    <span>EGP {{ number_format($totals['total'] / 100, 2) }}</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
