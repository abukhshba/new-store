@extends('layouts.storefront')

@section('title', 'Vibe Tracking ' . $order->order_number . ' - ' . config('app.name'))

@section('content')
<div class="max-w-[1400px] mx-auto px-6 py-24">
    <!-- Breadcrumbs -->
    <nav class="flex text-[10px] font-extrabold uppercase tracking-[0.3em] text-slate-400 mb-20" aria-label="Breadcrumb">
        <ol class="inline-flex items-center gap-4">
            <li><a href="{{ route('home') }}" class="hover:text-brand-primary transition-colors">The Studio</a></li>
            <li><span class="text-slate-200">/</span></li>
            <li><a href="{{ route('orders.index') }}" class="hover:text-brand-primary transition-colors">Archives</a></li>
            <li><span class="text-slate-200">/</span></li>
            <li class="text-brand-dark">Tracking</li>
        </ol>
    </nav>

    <div class="flex flex-col lg:flex-row justify-between items-start mb-24 gap-12 animate-spring-up">
        <div class="space-y-6">
            <h1 class="text-8xl font-display font-extrabold tracking-tightest leading-none">Vibe #{{ $order->order_number }}</h1>
            <p class="text-xl text-slate-400 font-bold max-w-lg leading-relaxed">
                Placed on {{ $order->created_at->format('M d, Y') }}. Syncing with our logistics matrix.
            </p>
        </div>
        <div class="flex flex-col items-end gap-6">
            <div class="modern-btn pointer-events-none group !py-3 !px-8">
                <span class="mr-3 w-2 h-2 rounded-full bg-white animate-ping"></span>
                LIVE: {{ strtoupper($order->status->name) }}
            </div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.4em] text-slate-300">System Trace: V-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</p>
        </div>
    </div>

    <!-- Modern Step Tracking -->
    <section class="mb-32">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @php
                $steps = [
                    ['id' => 'pending', 'label' => 'Drop Sync', 'icon' => '🛰️'],
                    ['id' => 'processing', 'label' => 'Vibe Check', 'icon' => '🧪'],
                    ['id' => 'shipped', 'label' => 'In Orbit', 'icon' => '🛸'],
                    ['id' => 'delivered', 'label' => 'Landed', 'icon' => '💎'],
                ];
                $currentStatusIndex = collect($steps)->search(fn($step) => $step['id'] === $order->status->slug) ?: 0;
            @endphp

            @foreach($steps as $index => $step)
                <div class="modern-card transition-all duration-700 {{ $index <= $currentStatusIndex ? 'scale-100 opacity-100' : 'scale-95 opacity-40 grayscale font-normal' }}">
                    <div class="flex justify-between items-start mb-10">
                        <div class="w-16 h-16 rounded-3xl {{ $index <= $currentStatusIndex ? 'vibe-gradient text-white' : 'bg-slate-50 text-slate-300' }} flex items-center justify-center text-3xl shadow-lg">
                            {{ $step['icon'] }}
                        </div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest {{ $index <= $currentStatusIndex ? 'text-brand-primary' : 'text-slate-300' }}">Phase 0{{ $index + 1 }}</span>
                    </div>
                    <h3 class="text-2xl font-extrabold tracking-tight">{{ $step['label'] }}</h3>
                    @if($index === $currentStatusIndex)
                         <div class="mt-4 flex items-center gap-3">
                            <span class="px-3 py-1 rounded-lg bg-brand-primary/10 text-[9px] font-extrabold text-brand-primary uppercase tracking-widest animate-pulse-soft">Active Node</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <!-- Details Grid -->
    <div class="grid lg:grid-cols-12 gap-20">
        <div class="lg:col-span-8 space-y-12">
            <h2 class="text-3xl font-extrabold tracking-tight mb-10 pb-8 border-b-2 border-slate-50">Archive Data</h2>
            <div class="space-y-8">
                @foreach($order->items as $item)
                    <div class="modern-card p-10 flex flex-col md:flex-row items-center gap-10 group overflow-hidden">
                        <div class="w-32 h-32 rounded-3xl vibe-gradient p-1 flex-shrink-0 group-hover:rotate-6 transition-transform duration-500">
                             @if($item->product->getFirstMediaUrl('gallery'))
                                <img src="{{ $item->product->getFirstMediaUrl('gallery') }}" class="w-full h-full object-cover rounded-2xl shadow-sm">
                            @else
                                <div class="w-full h-full bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl italic font-bold">V</div>
                            @endif
                        </div>
                        <div class="flex-grow space-y-4">
                            <h3 class="text-3xl font-extrabold tracking-tight">{{ $item->name }}</h3>
                            @if($item->options)
                                <div class="flex flex-wrap gap-4">
                                    @foreach($item->options as $type => $name)
                                        <div class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-100 flex flex-col">
                                            <span class="text-[8px] font-extrabold uppercase tracking-widest text-slate-400">{{ __($type) }}</span>
                                            <span class="text-xs font-extrabold uppercase tracking-widest text-brand-dark">{{ __($name) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col items-end gap-2 pr-6">
                             <div class="text-[10px] font-extrabold uppercase tracking-widest text-slate-300">Net Quantity</div>
                             <div class="text-3xl font-extrabold tracking-tighter text-brand-primary">x{{ $item->quantity }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4 space-y-12">
            <!-- Investment Summary -->
            <div class="modern-card !p-12 vibe-gradient text-white space-y-10 shadow-2xl shadow-brand-primary/30">
                <h3 class="text-xl font-extrabold tracking-tight border-b border-white/20 pb-4 flex justify-between items-center">
                    Data Summary
                    <span class="text-xs font-bold uppercase tracking-widest opacity-60">Verified</span>
                </h3>
                <div class="space-y-6">
                    <div class="flex justify-between text-[10px] font-extrabold uppercase tracking-widest opacity-60">
                        <span>Items Value</span>
                        <span>EGP {{ number_format(($order->total_amount - $order->shipping_amount) / 100, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-[10px] font-extrabold uppercase tracking-widest opacity-60">
                        <span>Logistics</span>
                        <span>EGP {{ number_format($order->shipping_amount / 100, 0) }}</span>
                    </div>
                    <div class="pt-8 border-t border-white/20 flex flex-col gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.4em] opacity-60">Total Vibe Value</span>
                        <span class="text-5xl font-extrabold tracking-tightest">EGP {{ number_format($order->total_amount / 100, 0) }}</span>
                    </div>
                </div>
            </div>

            <!-- Destinatio Card -->
            <div class="modern-card p-12 space-y-8">
                 <div class="flex justify-between items-center border-b-2 border-slate-50 pb-6">
                    <h3 class="text-xl font-extrabold tracking-tight">Vibe Point</h3>
                    <div class="w-10 h-10 rounded-2xl bg-slate-50 flex items-center justify-center text-lg">📍</div>
                </div>
                <div class="text-sm font-bold text-slate-500 leading-relaxed space-y-4">
                    @if(is_array($order->shipping_address))
                        <div class="space-y-1">
                            <p class="text-xs font-extrabold uppercase tracking-widest text-brand-dark">{{ $order->shipping_address['shipping_name'] ?? '' }}</p>
                            <p class="text-[10px] font-extrabold uppercase tracking-widest text-brand-primary">{{ $order->shipping_address['shipping_phone'] ?? '' }}</p>
                        </div>
                        <div class="p-6 rounded-2xl bg-slate-50/50 border border-slate-100 italic font-medium leading-loose">
                            {{ $order->shipping_address['street'] ?? '' }}, {{ $order->shipping_address['building'] ?? '' }}<br/>
                            {{ $order->shipping_address['town'] ?? '' }}, {{ $order->shipping_address['city'] ?? '' }}
                        </div>
                    @endif
                </div>
            </div>
            
            <button class="modern-btn w-full !py-5 text-center flex items-center justify-center gap-3">
                <span class="vibe-gradient w-2 h-2 rounded-full animate-ping"></span>
                Contact Support Hub
            </button>
        </div>
    </div>
</div>
@endsection
