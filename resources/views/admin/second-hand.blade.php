@extends('layouts.admin')

@section('title', '2nd Hand Products Inventory - EasySell Console')
@section('page_title', '2nd Hand Refurbished Products')

@section('content')
<div class="space-y-6">

    <!-- Top Card & Add Button -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-50 text-purple-700 text-xs font-bold font-headline uppercase tracking-wider mb-2">
                <span class="material-symbols-outlined text-[16px]">storefront</span>
                <span>Refurbished Appliance Store</span>
            </div>
            <h2 class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">2nd Hand Products We Sell</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Manage stock, prices, condition grades, and inventory for pre-owned appliances in Chennai.</p>
        </div>
        <button onclick="toggleSecondHandModal()" class="px-5 py-3 rounded-2xl bg-purple-600 hover:bg-purple-700 text-white font-headline font-bold text-xs transition-all apple-btn shadow-md shadow-purple-600/30 flex items-center gap-2 flex-shrink-0">
            <span class="material-symbols-outlined text-[18px]">add_circle</span>
            <span>+ Add 2nd Hand Product</span>
        </button>
    </div>

    <!-- 2nd Hand Products Grid (Grid-like structure once added) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $item)
        <div class="bg-white rounded-3xl border border-apple-border shadow-xs hover:shadow-lg transition-all apple-btn flex flex-col justify-between overflow-hidden group">
            
            <!-- Product Image & Badges -->
            <div class="relative bg-apple-bg h-52 flex items-center justify-center p-4 overflow-hidden">
                <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-purple-800 text-[10px] font-bold font-headline px-2.5 py-1 rounded-full shadow-xs border border-purple-100 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[13px] text-purple-600">verified</span>
                    {{ $item['condition'] }}
                </span>
                <span class="absolute top-3 right-3 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-xs">
                    {{ $item['stock'] }} in stock
                </span>
                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="max-h-44 w-auto object-contain group-hover:scale-105 transition-transform duration-300" />
            </div>

            <!-- Card Body -->
            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[10px] uppercase font-bold text-apple-blue font-headline">{{ $item['brand'] }}</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-[11px] font-semibold text-slate-600">{{ $item['size'] }}</span>
                    </div>
                    <h3 class="font-headline font-bold text-base text-apple-text line-clamp-2">{{ $item['title'] }}</h3>
                    
                    <div class="mt-2.5 flex items-center gap-2 text-xs text-apple-subtle font-medium">
                        <span class="flex items-center gap-1 text-emerald-700">
                            <span class="material-symbols-outlined text-[15px]">verified_user</span>
                            {{ $item['warranty'] }}
                        </span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-baseline justify-between">
                    <div>
                        <div class="font-headline text-2xl font-extrabold text-apple-text">₹{{ number_format($item['price']) }}</div>
                        <span class="text-xs text-apple-subtle line-through">₹{{ number_format($item['original_price']) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-800 text-xs font-headline font-bold">
                            {{ $item['orders_received'] }} Orders
                        </span>
                    </div>
                </div>
            </div>

            <!-- Action Strip -->
            <div class="px-6 py-3 bg-apple-bg/50 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-[11px] text-apple-subtle">Chennai 24h Delivery</span>
                <button onclick="alert('Stock management updated for {{ $item['title'] }}')" class="font-headline font-bold text-apple-blue hover:underline">
                    Edit Stock / Price
                </button>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- Modal: Add 2nd Hand Product -->
<div id="secondHandModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4 transition-all">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xl overflow-hidden border border-apple-border animate-fadeIn">
        <div class="p-6 bg-purple-50 border-b border-purple-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-purple-600 text-white flex items-center justify-center shadow-xs">
                    <span class="material-symbols-outlined text-[20px]">storefront</span>
                </div>
                <h3 class="font-headline font-bold text-base text-purple-950">Add 2nd Hand Product for Sale</h3>
            </div>
            <button onclick="toggleSecondHandModal()" class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-slate-600 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <form action="{{ route('admin.store-second-hand') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Product Title *</label>
                <input type="text" name="title" required placeholder="e.g. Samsung 260L Digital Inverter Frost Free Fridge" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-purple-500/20" />
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Brand *</label>
                    <input type="text" name="brand" required placeholder="e.g. Samsung, LG, Daikin" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Size / Capacity *</label>
                    <input type="text" name="size" required placeholder="e.g. 55 Inch / 1.5 Ton / 260 Litres" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white" />
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Selling Price (₹) *</label>
                    <input type="number" name="price" required placeholder="15200" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">MRP Original (₹)</label>
                    <input type="number" name="original_price" placeholder="31900" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Available Stock</label>
                    <input type="number" name="stock" value="5" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Condition Grade</label>
                    <select name="condition" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white">
                        <option value="Grade A+ (Like New)">Grade A+ (Like New)</option>
                        <option value="Grade A (Certified Tested)">Grade A (Certified Tested)</option>
                        <option value="Grade B+ (Good)">Grade B+ (Good)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Warranty Offer</label>
                    <select name="warranty" class="w-full px-3.5 py-2.5 rounded-xl bg-apple-bg border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:bg-white">
                        <option value="6 Months Standard">6 Months Standard Warranty</option>
                        <option value="1 Year Extended">1 Year Comprehensive Warranty</option>
                        <option value="3 Months Limited">3 Months Limited Warranty</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-apple-text uppercase mb-1 font-headline">Product Photo (Device Upload)</label>
                <input type="file" name="picture" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200" />
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" onclick="toggleSecondHandModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-headline font-bold text-xs">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-headline font-bold text-xs transition-all apple-btn shadow-md shadow-purple-600/30">
                    Publish 2nd Hand Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleSecondHandModal() {
        const modal = document.getElementById('secondHandModal');
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }
</script>
@endpush
