@extends('layouts.storefront')

@section('title', 'My Orders - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-serif text-stone-900 mb-12 border-b border-stone-200 pb-4">{{ __('My Orders') }}</h1>

    @if($orders->isEmpty())
        <div class="text-center py-24">
            <p class="text-xl font-light text-stone-500 mb-8">{{ __("You haven't placed any orders yet.") }}</p>
            <a href="{{ route('home') }}" class="inline-block border-b border-stone-900 text-stone-900 pb-1 uppercase tracking-widest text-sm font-semibold hover:text-stone-600 hover:border-stone-600 transition-colors">{{ __('Start Shopping') }}</a>
        </div>
    @else
        <div class="bg-white border border-stone-200">
            <table class="w-full text-left border-collapse rtl:text-right">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200">
                        <th class="px-8 py-4 text-xs uppercase tracking-widest font-semibold text-stone-900">{{ __('Order #') }}</th>
                        <th class="px-8 py-4 text-xs uppercase tracking-widest font-semibold text-stone-900">{{ __('Date') }}</th>
                        <th class="px-8 py-4 text-xs uppercase tracking-widest font-semibold text-stone-900">{{ __('Status') }}</th>
                        <th class="px-8 py-4 text-xs uppercase tracking-widest font-semibold text-stone-900">{{ __('Total') }}</th>
                        <th class="px-8 py-4 text-xs uppercase tracking-widest font-semibold text-stone-900 text-right rtl:text-left">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach($orders as $order)
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="px-8 py-6 font-serif text-stone-900">{{ $order->order_number }}</td>
                            <td class="px-8 py-6 text-sm text-stone-500 font-light">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 text-[10px] uppercase tracking-widest font-bold rounded-full 
                                    @if($order->status->slug === 'delivered') bg-green-100 text-green-700 
                                    @elseif($order->status->slug === 'cancelled') bg-red-100 text-red-700
                                    @else bg-stone-100 text-stone-700 @endif">
                                    {{ __($order->status->name) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-sm text-stone-900">EGP {{ number_format($order->total_amount / 100, 2) }}</td>
                            <td class="px-8 py-6 text-right rtl:text-left flex items-center justify-end rtl:justify-start gap-6">
                                <a href="{{ route('orders.show', $order->order_number) }}" class="text-[10px] uppercase tracking-widest font-bold text-stone-400 hover:text-stone-900 transition-colors">{{ __('View Details') }}</a>
                                <a href="{{ route('orders.show', $order->order_number) }}" class="text-[10px] uppercase tracking-widest font-bold text-stone-900 hover:text-stone-600 transition-colors border-b border-stone-900 pb-0.5">{{ __('Track Order') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
