@extends('layouts.app')

@section('title', 'Your Shopping Cart - EasySell')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center gap-3 pb-6 border-b border-slate-100">
        <h1 class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface">Your Shopping Cart</h1>
        <span class="px-2.5 py-0.5 rounded-full bg-brand-green-surface text-primary text-xs font-bold font-headline">2 Items</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mt-8">
        <!-- Cart Items List (8 cols) -->
        <div class="lg:col-span-8 space-y-4">
            @foreach($cartItems as $index => $item)
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row items-center gap-5">
                <div class="w-28 h-28 rounded-2xl bg-surface-container-low p-2 flex items-center justify-center flex-shrink-0">
                    <img src="{{ $item['product']['image'] }}" alt="{{ $item['product']['title'] }}" class="w-full h-full object-contain" />
                </div>
                <div class="flex-1 min-w-0 space-y-2 text-center sm:text-left">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-primary font-headline">{{ $item['product']['category_name'] }}</span>
                        <span class="text-xs text-slate-300">•</span>
                        <span class="text-xs text-slate-text-subtle">{{ $item['product']['grade'] }}</span>
                    </div>
                    <h3 class="font-headline font-bold text-sm sm:text-base text-on-surface">{{ $item['product']['title'] }}</h3>
                    <div class="flex items-baseline justify-center sm:justify-start gap-2">
                        <span class="font-headline text-lg font-extrabold text-on-surface">₹{{ number_format($item['product']['price']) }}</span>
                        <span class="text-xs text-slate-text-subtle line-through">₹{{ number_format($item['product']['original_price']) }}</span>
                    </div>
                    <div class="flex items-center justify-center sm:justify-start gap-4 pt-1">
                        <!-- Quantity Controller -->
                        <div class="flex items-center rounded-xl bg-surface-container border border-slate-200/80 overflow-hidden">
                            <button type="button" class="px-2.5 py-1 text-slate-600 hover:bg-slate-200 transition-colors">-</button>
                            <span class="px-3 py-1 text-xs font-bold text-on-surface">{{ $item['quantity'] }}</span>
                            <button type="button" class="px-2.5 py-1 text-slate-600 hover:bg-slate-200 transition-colors">+</button>
                        </div>
                        <button type="button" class="text-xs text-rose-600 font-semibold hover:underline">Remove</button>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Chennai Delivery Assurance Box -->
            <div class="p-5 rounded-3xl bg-brand-green-surface border border-primary/10 flex items-center gap-4">
                <div class="w-10 h-10 rounded-2xl bg-primary text-white flex items-center justify-center flex-shrink-0 shadow-xs">
                    <span class="material-symbols-outlined text-[22px]">local_shipping</span>
                </div>
                <div>
                    <h4 class="text-xs font-bold font-headline text-on-surface">Free Insured Doorstep Delivery in Chennai</h4>
                    <p class="text-[11px] text-slate-text-body mt-0.5">Dispatched from our Chennai central warehouse within 24 hours of order confirmation.</p>
                </div>
            </div>
        </div>

        <!-- Order Summary (4 cols) -->
        <aside class="lg:col-span-4 space-y-4">
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 space-y-5">
                <h3 class="font-headline font-bold text-base text-on-surface pb-3 border-b border-slate-100">Order Summary</h3>
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Items Subtotal</span>
                        <span class="font-bold text-on-surface">₹35,498</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Chennai Delivery Fee</span>
                        <span class="text-primary font-bold">FREE</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">24-Point Diagnostic Certification</span>
                        <span class="text-primary font-bold">Free</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Extended Warranty (1 Year)</span>
                        <span class="font-bold text-on-surface">₹799</span>
                    </div>
                </div>

                <div class="flex items-baseline justify-between pt-3 border-t border-slate-100">
                    <span class="text-xs font-bold font-headline uppercase text-on-surface">Total Amount</span>
                    <span class="font-headline text-2xl font-extrabold text-primary">₹36,297</span>
                </div>

                <button onclick="guardAction(() => alert('Proceeding to checkout with Chennai delivery slot selection!'))" class="w-full py-4 rounded-2xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-sm transition-all shadow-md active:scale-95">
                    Proceed to Doorstep Checkout
                </button>
            </div>
        </aside>
    </div>
</div>
@endsection
