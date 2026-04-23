@extends('layouts.storefront')

@section('title', 'Vibe Archives - ' . config('app.name'))

@section('content')
<div class="max-w-[1400px] mx-auto px-6 py-24">
    <!-- Breadcrumbs -->
    <nav class="flex text-[10px] font-extrabold uppercase tracking-[0.3em] text-slate-400 mb-12" aria-label="Breadcrumb">
        <ol class="inline-flex items-center gap-4">
            <li><a href="{{ route('home') }}" class="hover:text-brand-primary transition-colors">The Studio</a></li>
            <li><span class="text-slate-200">/</span></li>
            <li class="text-brand-dark">Archives</li>
        </ol>
    </nav>

    <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-8 animate-spring-up">
        <div class="space-y-4">
            <h1 class="text-7xl font-display font-extrabold tracking-tightest leading-none">Your Vibe</h1>
            <p class="text-lg text-slate-400 font-bold">Past drops and electric history.</p>
        </div>
        <div class="px-6 py-3 rounded-2xl bg-white shadow-soft text-[10px] font-extrabold uppercase tracking-widest text-brand-primary">
            Sync Count: {{ $orders->total() }}
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="py-40 text-center bg-white rounded-5xl shadow-soft animate-spring-up">
            <div class="w-20 h-20 rounded-3xl vibe-gradient mx-auto mb-8 flex items-center justify-center text-white text-3xl">🏜️</div>
            <p class="text-xl font-bold tracking-tight text-slate-400 uppercase tracking-widest mb-10">Desolated archive. No history found.</p>
            <a href="{{ route('products.index') }}" class="modern-btn">Shop New Drops</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-10">
            @foreach($orders as $order)
                <div class="modern-card group animate-spring-up">
                    <div class="flex flex-col lg:flex-row justify-between gap-12">
                        <div class="space-y-6">
                            <div class="flex items-center gap-6">
                                <span class="text-4xl font-extrabold tracking-tighter">#{{ $order->order_number }}</span>
                                <div class="px-5 py-2 rounded-xl text-[10px] font-extrabold uppercase tracking-widest 
                                    @if($order->status->slug === 'delivered') bg-green-50 text-green-500 
                                    @elseif($order->status->slug === 'cancelled') bg-red-50 text-red-500
                                    @else bg-brand-primary/10 text-brand-primary @endif">
                                    {{ __($order->status->name) }}
                                </div>
                            </div>
                            <div class="flex items-center gap-8 text-xs font-bold text-slate-400">
                                <span class="flex items-center gap-2 italic">Ref: {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-200"></span>
                                <span>{{ $order->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col lg:items-end justify-between gap-8">
                            <div class="lg:text-right">
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-slate-300 mb-2">Total investment</p>
                                <p class="text-3xl font-extrabold tracking-tighter text-brand-primary">EGP {{ number_format($order->total_amount / 100, 0) }}</p>
                            </div>
                            <div class="flex flex-wrap gap-4">
                                <a href="{{ route('orders.show', $order->order_number) }}" class="modern-btn-outline px-10 !py-3 !text-[10px]">Track</a>
                                <a href="{{ route('orders.show', $order->order_number) }}" class="modern-btn px-10 !py-3 !text-[10px]">Details</a>
                            </div>
                        </div>
                    </div>

                    <!-- Modern Item Previews -->
                    <div class="mt-12 flex gap-4 overflow-x-auto pb-4 custom-scrollbar">
                        @foreach($order->items as $item)
                            <div class="w-20 h-20 rounded-2xl bg-slate-50 border-2 border-slate-100 p-1 flex-shrink-0 group-hover:scale-110 transition-transform">
                                @if($item->product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $item->product->getFirstMediaUrl('gallery') }}" class="w-full h-full object-cover rounded-xl shadow-sm">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-32 pt-16 border-t border-slate-100">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
