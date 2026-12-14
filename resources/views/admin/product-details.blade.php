@extends('layouts.admin')

@section('title', 'Product Details & Size Matrix - Sellorax Console')
@section('page_title', 'Product Details & Size Configurator')

@section('content')
<div class="space-y-6">

    <!-- Top Card Overview -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-apple-blue/10 text-apple-blue text-xs font-bold font-headline uppercase tracking-wider">
                <span class="material-symbols-outlined text-[16px]">straighten</span>
                <span>Size & Specification Matrix</span>
            </div>
            <h2 class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">Appliance Size Variations & Details</h2>
            <p class="text-xs text-apple-subtle max-w-xl">
                Define and manage dynamic size options for all appliances (e.g. TV 22" / 32" / 43" / 55" / 65", AC 1.0T / 1.5T / 2.0T, Fridge 190L / 260L / 350L).
            </p>
        </div>
        <a href="{{ route('admin.add-product') }}" class="px-5 py-3 rounded-2xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-md shadow-apple-blue/20 flex items-center gap-2 flex-shrink-0">
            <span class="material-symbols-outlined text-[18px]">add_circle</span>
            <span>Create New Product Entry</span>
        </a>
    </div>

    <!-- Quick Size Variation Creator Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs space-y-6">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-[20px]">tune</span>
                </div>
                <h3 class="font-headline font-bold text-base text-apple-text">Quick Size Generator for Appliances</h3>
            </div>
            <span class="text-xs text-apple-subtle font-medium">Instant Presets</span>
        </div>

        <!-- Preset Templates Selector -->
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-apple-subtle mb-2 font-headline">Load Industry Size Template</label>
            <div class="flex flex-wrap gap-2.5">
                <button type="button" onclick="loadSizePreset('tv')" class="px-3.5 py-2 rounded-xl bg-apple-bg hover:bg-slate-200 text-xs font-headline font-bold text-apple-text transition-colors flex items-center gap-1.5 apple-btn">
                    <span class="material-symbols-outlined text-[16px] text-apple-blue">tv</span>
                    <span>TV Sizes (22", 32", 43", 55", 65")</span>
                </button>
                <button type="button" onclick="loadSizePreset('ac')" class="px-3.5 py-2 rounded-xl bg-apple-bg hover:bg-slate-200 text-xs font-headline font-bold text-apple-text transition-colors flex items-center gap-1.5 apple-btn">
                    <span class="material-symbols-outlined text-[16px] text-emerald-600">ac_unit</span>
                    <span>AC Tonnage (1.0 Ton, 1.5 Ton, 2.0 Ton)</span>
                </button>
                <button type="button" onclick="loadSizePreset('fridge')" class="px-3.5 py-2 rounded-xl bg-apple-bg hover:bg-slate-200 text-xs font-headline font-bold text-apple-text transition-colors flex items-center gap-1.5 apple-btn">
                    <span class="material-symbols-outlined text-[16px] text-purple-600">kitchen</span>
                    <span>Fridge Capacity (190L, 260L, 350L, 500L)</span>
                </button>
                <button type="button" onclick="loadSizePreset('wm')" class="px-3.5 py-2 rounded-xl bg-apple-bg hover:bg-slate-200 text-xs font-headline font-bold text-apple-text transition-colors flex items-center gap-1.5 apple-btn">
                    <span class="material-symbols-outlined text-[16px] text-amber-600">local_laundry_service</span>
                    <span>Washing Machine (6.5 Kg, 7.5 Kg, 8.5 Kg)</span>
                </button>
            </div>
        </div>

        <!-- Custom Add Size Box -->
        <div class="p-5 rounded-2xl bg-apple-bg/70 border border-apple-border space-y-4">
            <h4 class="font-headline font-bold text-xs text-apple-text uppercase tracking-wider">Configure New Size Variant</h4>
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-4">
                    <label class="block text-[11px] font-bold text-apple-text mb-1">Select Product Entry</label>
                    <select id="quickProductSelect" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none">
                        @foreach($products as $p)
                        <option value="{{ $p['name'] }}">{{ $p['name'] }} ({{ $p['brand'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-bold text-apple-text mb-1">New Size / Dimension</label>
                    <input type="text" id="quickSizeName" placeholder="e.g. 75 Inch / 3.0 Ton" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none" />
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-bold text-apple-text mb-1">Selling Value (₹)</label>
                    <input type="number" id="quickSizePrice" placeholder="59000" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none" />
                </div>
                <div class="sm:col-span-2 flex items-end">
                    <button type="button" onclick="applyQuickSize()" class="w-full py-2.5 px-3 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs">
                        + Add Size
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Products & Complete Size Matrix Breakdown -->
    <div class="bg-white rounded-3xl border border-apple-border shadow-xs p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold">
                    <span class="material-symbols-outlined text-[18px]">format_list_bulleted</span>
                </div>
                <h3 class="font-headline font-bold text-base text-apple-text">Active Products & Size Options</h3>
            </div>
            <span class="text-xs text-apple-subtle font-medium">{{ count($products) }} Products Configured</span>
        </div>

        <div class="space-y-6">
            @foreach($products as $prod)
            <div class="p-6 rounded-3xl bg-apple-bg/50 border border-apple-border/70 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200/60">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ $prod['image'] }}" alt="{{ $prod['name'] }}" class="w-14 h-14 rounded-2xl bg-white p-1.5 border border-slate-200 object-contain shadow-xs flex-shrink-0" />
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-wider text-apple-blue font-headline">{{ $prod['category'] }}</span>
                            <h4 class="font-headline font-bold text-base text-apple-text">{{ $prod['name'] }}</h4>
                            <span class="text-xs text-apple-subtle font-medium">{{ $prod['brand'] }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold font-headline">
                            {{ count($prod['sizes']) }} Sizes Configured
                        </span>
                        <a href="{{ route('admin.add-product') }}" class="px-3 py-1 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text hover:bg-slate-100 transition-colors">
                            Manage
                        </a>
                    </div>
                </div>

                <!-- Sizes Chips & Price Badges Grid -->
                <div>
                    <span class="text-[11px] font-bold text-apple-subtle uppercase tracking-wider block mb-2 font-headline">Size Variations Configured for this Model:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @foreach($prod['sizes'] as $sz)
                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col justify-between gap-2">
                            <div class="flex items-center justify-between">
                                <span class="font-headline font-extrabold text-sm text-apple-text">{{ $sz['size'] }}</span>
                                <span class="w-2 h-2 rounded-full bg-apple-green"></span>
                            </div>
                            <div class="pt-2 border-t border-slate-100 flex items-baseline justify-between">
                                <span class="text-[10px] text-apple-subtle uppercase font-bold">Selling Price:</span>
                                <span class="font-headline font-bold text-xs text-apple-text">₹{{ number_format($sz['price']) }}</span>
                            </div>
                            <div class="flex items-baseline justify-between text-[11px]">
                                <span class="text-[10px] text-apple-subtle uppercase font-bold">Scrap Base:</span>
                                <span class="font-headline font-bold text-emerald-700">₹{{ number_format($sz['scrap_price'] ?? 0) }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function loadSizePreset(type) {
        if (type === 'tv') {
            alert('Loaded TV preset sizes: 22", 32", 43", 55", 65". You can now add these to any product in Add Product page.');
        } else if (type === 'ac') {
            alert('Loaded AC preset capacities: 1.0 Ton, 1.5 Ton, 2.0 Ton, 2.5 Ton.');
        } else if (type === 'fridge') {
            alert('Loaded Refrigerator capacities: 190L Single Door, 260L Double Door, 350L Frost Free, 500L Multi-Door.');
        } else if (type === 'wm') {
            alert('Loaded Washing Machine sizes: 6.5 Kg, 7.5 Kg, 8.5 Kg, 10 Kg.');
        }
    }

    function applyQuickSize() {
        const prod = document.getElementById('quickProductSelect').value;
        const size = document.getElementById('quickSizeName').value.trim();
        const price = document.getElementById('quickSizePrice').value.trim();

        if (!size || !price) {
            alert('Please enter both size and selling value.');
            return;
        }

        alert(`Success! Size variant "${size}" (₹${price}) has been attached to ${prod}.`);
        document.getElementById('quickSizeName').value = '';
        document.getElementById('quickSizePrice').value = '';
    }
</script>
@endpush
