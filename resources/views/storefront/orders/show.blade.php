@extends('layouts.storefront')

@section('title', 'Track Order ' . $order->order_number . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex text-sm text-stone-500 mb-8 font-light" aria-label="Breadcrumb">
        <ol class="inline-flex items-center gap-2">
            <li><a href="{{ route('orders.index') }}" class="hover:text-stone-900 transition">{{ __('My Orders') }}</a></li>
            <li><span class="mx-2">/</span></li>
            <li aria-current="page" class="text-stone-900 font-medium">{{ __('Order') }} {{ $order->order_number }}</li>
        </ol>
    </nav>

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-4">
        <div>
            <h1 class="text-4xl font-serif text-stone-900 mb-2">{{ __('Order #') }}{{ $order->order_number }}</h1>
            <p class="text-stone-500 font-light">{{ __('Placed on') }} {{ $order->created_at->format('F d, Y') }}</p>
        </div>
        <div class="flex items-center gap-4">
            <span class="px-4 py-2 bg-stone-900 text-white text-xs uppercase tracking-widest font-bold">
                {{ __('Status') }}: {{ __($order->status->name) }}
            </span>
        </div>
    </div>

    <!-- Order Tracking Visual -->
    <div class="bg-white border border-stone-200 p-8 md:p-12 mb-12">
        <div class="relative">
            <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-stone-100 -translate-y-1/2"></div>
            
            @php
                $steps = [
                    ['id' => 'pending', 'label' => __('Ordered'), 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['id' => 'processing', 'label' => __('Processing'), 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                    ['id' => 'shipped', 'label' => __('Shipped'), 'icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
                    ['id' => 'delivered', 'label' => __('Delivered'), 'icon' => 'M5 13l4 4L19 7'],
                ];
                $currentStatusIndex = collect($steps)->search(fn($step) => $step['id'] === $order->status->slug) ?: 0;
            @endphp

            <div class="relative flex flex-col md:flex-row justify-between items-center gap-8 md:gap-0">
                @foreach($steps as $index => $step)
                    <div class="flex flex-col items-center z-10 bg-white px-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center border-2 transition-colors
                            {{ $index <= $currentStatusIndex ? 'bg-stone-900 border-stone-900 text-white' : 'bg-white border-stone-200 text-stone-300' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"></path>
                            </svg>
                        </div>
                        <span class="mt-4 text-xs uppercase tracking-widest font-semibold 
                            {{ $index <= $currentStatusIndex ? 'text-stone-900' : 'text-stone-300' }}">
                            {{ $step['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2">
            <div class="bg-white border border-stone-200 overflow-hidden">
                <div class="px-8 py-6 bg-stone-50 border-b border-stone-200">
                    <h2 class="font-serif text-xl text-stone-900">{{ __('Order Items') }}</h2>
                </div>
                <div class="divide-y divide-stone-100">
                    @foreach($order->items as $item)
                        <div class="p-8 flex items-center gap-6">
                            <div class="w-20 h-24 bg-stone-100 flex-shrink-0">
                                @if($item->product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $item->product->getFirstMediaUrl('gallery') }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-grow">
                                <h3 class="font-serif text-stone-900">{{ __($item->name) }}</h3>
                                @if($item->options)
                                    <div class="flex flex-wrap gap-x-3 gap-y-0.5 mt-1">
                                        @foreach($item->options as $type => $name)
                                            <p class="text-[10px] text-stone-500 uppercase tracking-widest"><span class="font-medium text-stone-700">{{ __($type) }}:</span> {{ __($name) }}</p>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="text-stone-500 font-light text-sm">x {{ $item->quantity }}</div>
                            <div class="text-stone-900 font-medium">EGP {{ number_format($item->total / 100, 2) }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="p-8 bg-stone-50 border-t border-stone-200 flex justify-end rtl:justify-start">
                    <div class="w-64 space-y-3">
                        <div class="flex justify-between text-sm text-stone-500">
                            <span>{{ __('Subtotal') }}</span>
                            <span>EGP {{ number_format(($order->total_amount - $order->shipping_amount) / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-stone-500">
                            <span>{{ __('Shipping') }}</span>
                            <span>EGP {{ number_format($order->shipping_amount / 100, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-xl font-serif text-stone-900 pt-3 border-t border-stone-200">
                            <span>{{ __('Total') }}</span>
                            <span>EGP {{ number_format($order->total_amount / 100, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-white border border-stone-200 p-8">
                <h3 class="font-serif text-lg text-stone-900 mb-4">{{ __('Shipping Address') }}</h3>
                <div class="text-stone-600 text-sm font-light leading-relaxed">
                    @if(is_array($order->shipping_address))
                        {{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}<br>
                        {{ $order->shipping_address['address'] ?? '' }}<br>
                        {{ $order->shipping_address['city'] ?? '' }}<br>
                        {{ $order->shipping_address['email'] ?? '' }}
                    @else
                        {{ $order->shipping_address }}
                    @endif
                </div>
            </div>

            <div class="bg-stone-100 p-8">
                <h3 class="font-serif text-lg text-stone-900 mb-4">{{ __('Need Help?') }}</h3>
                <p class="text-sm text-stone-600 font-light mb-6">{{ __('If you have any questions regarding your order, please contact our support team.') }}</p>
                <a href="#" class="block w-full text-center border border-stone-900 py-3 text-xs uppercase tracking-widest font-semibold text-stone-900 hover:bg-stone-900 hover:text-white transition-colors">{{ __('Contact Support') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
