@extends('layouts.admin')

@section('title', 'Products Catalog - EasySell Console')
@section('page_title', 'Configured Products Catalog')

@section('content')
<!-- Header Bar -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-apple-border shadow-xs">
    <div>
        <h2 class="font-headline text-xl sm:text-2xl font-extrabold text-apple-text tracking-tight">Main Products List</h2>
        <p class="text-xs text-apple-subtle mt-0.5">All appliances configured with dynamic size options and tiered pricing.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.product-details') }}" class="px-4 py-2.5 rounded-xl bg-apple-bg hover:bg-slate-200/80 text-apple-text font-headline font-bold text-xs transition-all apple-btn border border-apple-border flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]">tune</span>
            <span>Size Configurator</span>
        </a>
        <a href="{{ route('admin.add-product') }}" class="px-4 py-2.5 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-sm shadow-apple-blue/30 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Add New Product</span>
        </a>
    </div>
</div>

<!-- Products Grid / Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($products as $prod)
    <div class="bg-white rounded-3xl p-6 border border-apple-border shadow-xs hover:shadow-md transition-all apple-btn flex flex-col justify-between gap-5 group">
        <div>
            <!-- Top Card Bar -->
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-16 h-16 rounded-2xl bg-apple-bg p-2 flex items-center justify-center border border-slate-100 flex-shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ $prod['image'] }}" alt="{{ $prod['name'] }}" class="w-full h-full object-contain" />
                    </div>
                    <div>
                        <span class="px-2 py-0.5 rounded-md bg-apple-blue/10 text-apple-blue text-[10px] font-bold uppercase tracking-wider font-headline">
                            {{ $prod['category'] }}
                        </span>
                        <h3 class="font-headline font-bold text-base text-apple-text mt-1 leading-snug">{{ $prod['name'] }}</h3>
                        <div class="flex items-center gap-2 mt-0.5 text-xs text-apple-subtle">
                            <span class="font-semibold text-slate-700">{{ $prod['brand'] }}</span>
                            <span>•</span>
                            <span class="text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-full text-[10px]">{{ $prod['status'] }}</span>
                        </div>
                    </div>
                </div>
                <span class="text-xs font-mono text-apple-subtle">#PRD-{{ $prod['id'] }}</span>
            </div>

            <!-- Dynamic Sizes & Prices Matrix for this product -->
            <div class="mt-5 space-y-2">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-apple-subtle pb-1 border-b border-slate-100 font-headline">
                    <span>Available Sizes / Capacities</span>
                    <span>Selling Price / Scrap Base</span>
                </div>
                <div class="space-y-1.5 pt-1">
                    @foreach($prod['sizes'] as $sz)
                    <div class="flex items-center justify-between py-1.5 px-3 rounded-xl bg-apple-bg/70 hover:bg-apple-bg transition-colors text-xs">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px] text-apple-blue">straighten</span>
                            <span class="font-headline font-bold text-apple-text">{{ $sz['size'] }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-right">
                            <span class="font-headline font-extrabold text-apple-text">₹{{ number_format($sz['price']) }}</span>
                            <span class="text-[10px] text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-bold">Scrap: ₹{{ number_format($sz['scrap_price'] ?? 0) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Footer Action Controls -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
            <span class="text-[11px] text-apple-subtle">Configured: {{ count($prod['sizes']) }} size variants</span>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.product-details') }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-headline font-bold text-xs transition-colors">
                    Edit Sizes
                </a>
                <button onclick="alert('Product status updated successfully.')" class="px-3 py-1.5 rounded-xl bg-apple-blue/10 text-apple-blue hover:bg-apple-blue hover:text-white font-headline font-bold text-xs transition-colors">
                    Quick Adjust
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
