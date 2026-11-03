@extends('layouts.app')

@section('title', 'Buy Certified Refurbished Appliances in Chennai - EasySell')

@section('content')
<!-- Header Banner & Category Bar (No secondary banner here as requested - banner is only on Home screen) -->
<section class="w-full bg-surface-container-low py-8 border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
            <div class="max-w-2xl space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-brand-green-deep text-xs font-bold font-headline uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[15px] fill-1">eco</span>
                    Verified Refurbished Storefront
                </div>
                <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface">Buy Certified Refurbished Appliances</h1>
                <p class="text-xs sm:text-sm text-slate-text-body">
                    Thoroughly inspected 24-point quality checked electronics with 6 months warranty, genuine parts, and 7-day hassle-free replacement in Chennai.
                </p>
            </div>
            <!-- Quick Metrics -->
            <div class="flex items-center gap-3 bg-surface-container-lowest p-2.5 rounded-2xl shadow-xs border border-slate-200/60 flex-shrink-0">
                <div class="px-3 py-1 flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary text-[22px]">inventory_2</span>
                    <div>
                        <div class="font-headline font-extrabold text-base text-on-surface leading-tight">142</div>
                        <div class="text-[11px] text-slate-text-subtle font-medium">Ready to Ship</div>
                    </div>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div class="px-3 py-1 flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-brand-lime-muted text-[22px]">thumb_up</span>
                    <div>
                        <div class="font-headline font-extrabold text-base text-on-surface leading-tight">4.8/5</div>
                        <div class="text-[11px] text-slate-text-subtle font-medium">Customer Rating</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Filter Pills Carousel -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 -mb-2 no-scrollbar" id="categoryPillContainer">
            <button onclick="filterCategory('all', this)" class="category-pill active flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white text-xs font-headline font-bold shadow-xs whitespace-nowrap transition-all">
                <span class="material-symbols-outlined text-[18px]">apps</span>
                <span>All Products (142)</span>
            </button>
            <button onclick="filterCategory('ac', this)" class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-white text-slate-700 text-xs font-headline font-semibold shadow-xs whitespace-nowrap transition-all border border-slate-200/60">
                <span class="material-symbols-outlined text-[18px] text-primary">mode_fan</span>
                <span>Air Conditioners (AC)</span>
            </button>
            <button onclick="filterCategory('tv', this)" class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-white text-slate-700 text-xs font-headline font-semibold shadow-xs whitespace-nowrap transition-all border border-slate-200/60">
                <span class="material-symbols-outlined text-[18px] text-primary">tv</span>
                <span>Television (LED/OLED)</span>
            </button>
            <button onclick="filterCategory('fridge', this)" class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-white text-slate-700 text-xs font-headline font-semibold shadow-xs whitespace-nowrap transition-all border border-slate-200/60">
                <span class="material-symbols-outlined text-[18px] text-primary">kitchen</span>
                <span>Refrigerators</span>
            </button>
            <button onclick="filterCategory('washing', this)" class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-white text-slate-700 text-xs font-headline font-semibold shadow-xs whitespace-nowrap transition-all border border-slate-200/60">
                <span class="material-symbols-outlined text-[18px] text-primary">local_laundry_service</span>
                <span>Washing Machines</span>
            </button>
            <button onclick="filterCategory('microwave', this)" class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-white text-slate-700 text-xs font-headline font-semibold shadow-xs whitespace-nowrap transition-all border border-slate-200/60">
                <span class="material-symbols-outlined text-[18px] text-primary">microwave</span>
                <span>Microwave Ovens</span>
            </button>
        </div>
    </div>
</section>

<!-- Assurance Strip -->
<section class="w-full bg-brand-green-surface py-3.5 px-4 sm:px-6 lg:px-8 border-b border-brand-green-surface">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-brand-green-deep text-white flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[18px]">local_shipping</span>
            </div>
            <div>
                <span class="text-xs font-headline font-bold text-on-surface block">Free Insured Doorstep Delivery</span>
                <span class="text-[11px] text-slate-text-body">Zero transit damages or 100% refund in Chennai</span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-brand-green-deep text-white flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[18px]">build_circle</span>
            </div>
            <div>
                <span class="text-xs font-headline font-bold text-on-surface block">Complimentary Installation</span>
                <span class="text-[11px] text-slate-text-body">Certified technician setup within 24 hours</span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-brand-green-deep text-white flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[18px]">verified_user</span>
            </div>
            <div>
                <span class="text-xs font-headline font-bold text-on-surface block">7-Day Replacement Guarantee</span>
                <span class="text-[11px] text-slate-text-body">6 months warranty backed by EasySell</span>
            </div>
        </div>
    </div>
</section>

<!-- Main Product Catalog & Filter Layout -->
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Filter Sidebar (Col 1-3) -->
        <aside class="lg:col-span-3 flex flex-col gap-6">
            <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">tune</span>
                        <h2 class="font-headline font-bold text-base text-on-surface">Filters</h2>
                    </div>
                    <button id="resetFilters" type="button" class="text-xs text-primary font-bold hover:underline">
                        Reset All
                    </button>
                </div>

                <!-- Price Slider -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-on-surface">Max Price</span>
                        <span id="priceDisplay" class="text-xs font-bold font-headline text-primary">₹35,000</span>
                    </div>
                    <input id="priceRange" type="range" min="3000" max="35000" step="500" value="35000" class="w-full accent-primary h-1.5 bg-surface-container rounded-lg appearance-none cursor-pointer" />
                    <div class="flex justify-between text-[10px] text-slate-text-subtle font-medium">
                        <span>₹3,000</span>
                        <span>₹18,000</span>
                        <span>₹35,000</span>
                    </div>
                </div>

                <!-- Brand Filter -->
                <div class="space-y-2.5 pt-2 border-t border-slate-100">
                    <span class="text-xs font-bold text-on-surface block">Brand</span>
                    <div class="space-y-2 text-xs text-slate-text-body">
                        <label class="flex items-center gap-2.5 cursor-pointer hover:text-on-surface">
                            <input type="checkbox" checked class="brand-filter w-4 h-4 rounded text-primary accent-primary" value="Samsung" />
                            <span>Samsung</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer hover:text-on-surface">
                            <input type="checkbox" checked class="brand-filter w-4 h-4 rounded text-primary accent-primary" value="LG" />
                            <span>LG</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer hover:text-on-surface">
                            <input type="checkbox" checked class="brand-filter w-4 h-4 rounded text-primary accent-primary" value="Voltas" />
                            <span>Voltas</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer hover:text-on-surface">
                            <input type="checkbox" checked class="brand-filter w-4 h-4 rounded text-primary accent-primary" value="Whirlpool" />
                            <span>Whirlpool</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer hover:text-on-surface">
                            <input type="checkbox" checked class="brand-filter w-4 h-4 rounded text-primary accent-primary" value="Sony" />
                            <span>Sony</span>
                        </label>
                    </div>
                </div>

                <!-- Certified Condition -->
                <div class="space-y-2.5 pt-2 border-t border-slate-100">
                    <span class="text-xs font-bold text-on-surface block">Certified Condition</span>
                    <div class="space-y-2 text-xs text-slate-text-body">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" checked class="condition-filter w-4 h-4 rounded text-primary accent-primary" value="Grade A+" />
                            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary"></span> Grade A+ (Like New)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" checked class="condition-filter w-4 h-4 rounded text-primary accent-primary" value="Grade A" />
                            <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-brand-lime-muted"></span> Grade A (Very Good)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- 24-Point Audit Card -->
            <div class="bg-gradient-to-br from-brand-green-surface to-surface-container-low p-6 rounded-3xl border border-primary/10 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[22px]">health_and_safety</span>
                    <h3 class="font-headline font-bold text-sm text-on-surface">The 24-Point Audit</h3>
                </div>
                <p class="text-xs text-slate-text-body leading-relaxed">
                    Every device passes voltage stress tests, compressor checks, PCB diagnostics, and ultrasonic sanitization before listing.
                </p>
                <div class="space-y-1.5 text-xs text-primary font-semibold">
                    <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> 100% Genuine OEM Parts</div>
                    <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> Full Refrigerant & Gas Recharge</div>
                    <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> Factory Certified Thermal Check</div>
                </div>
            </div>
        </aside>

        <!-- Catalog Grid (Col 4-12) -->
        <main class="lg:col-span-9 flex flex-col gap-6">
            <!-- Controls Topbar -->
            <div class="bg-surface-container-lowest p-4 rounded-2xl border border-slate-100 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="text-xs text-slate-text-subtle font-medium">
                    Showing <strong id="productCount" class="text-on-surface font-bold">{{ count($products) }} appliances</strong> matching criteria
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <label for="sortDropdown" class="text-xs text-slate-text-subtle whitespace-nowrap">Sort by:</label>
                    <select id="sortDropdown" onchange="sortProducts(this.value)" class="bg-surface-container-low text-xs font-semibold text-on-surface rounded-xl px-3 py-2 border border-slate-200/80 focus:outline-none cursor-pointer">
                        <option value="featured">Featured & Recommended</option>
                        <option value="price-asc">Price: Low to High</option>
                        <option value="price-desc">Price: High to Low</option>
                        <option value="discount">Highest Discount</option>
                    </select>
                </div>
            </div>

            <!-- Product Cards Grid -->
            <div id="productGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $prod)
                <div class="product-card bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden relative group"
                     data-category="{{ $prod['category'] }}"
                     data-price="{{ $prod['price'] }}"
                     data-brand="{{ $prod['brand'] }}"
                     data-grade="{{ $prod['grade'] }}">
                    <!-- Badges -->
                    <div class="absolute top-3 left-3 z-10 flex flex-col gap-1.5 items-start">
                        <span class="px-2.5 py-0.5 rounded-full bg-brand-green-deep text-white text-[11px] font-headline font-bold shadow-xs">
                            {{ $prod['discount'] }}
                        </span>
                        <span class="px-2 py-0.5 rounded bg-white/95 backdrop-blur text-primary text-[10px] font-bold shadow-xs flex items-center gap-1">
                            <span class="material-symbols-outlined text-[13px]">verified</span> {{ $prod['grade'] }}
                        </span>
                    </div>

                    <!-- Image -->
                    <div class="relative bg-surface-container-low h-52 flex items-center justify-center p-4 overflow-hidden">
                        <img src="{{ $prod['image'] }}" alt="{{ $prod['title'] }}" class="max-h-44 w-auto object-contain group-hover:scale-105 transition-transform duration-300" />
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[11px] text-primary uppercase font-bold tracking-wider font-headline">{{ $prod['category_name'] }}</span>
                                <span class="text-slate-text-subtle">•</span>
                                <span class="text-[11px] text-slate-text-subtle font-medium">{{ $prod['subtitle'] }}</span>
                            </div>
                            <h3 class="font-headline font-bold text-sm text-on-surface line-clamp-2 group-hover:text-primary transition-colors">
                                {{ $prod['title'] }}
                            </h3>
                            <!-- Specs Chips -->
                            <div class="flex flex-wrap gap-1.5 mt-2.5">
                                @foreach($prod['specs'] as $spec)
                                <span class="px-2 py-0.5 rounded-md bg-surface-container text-on-surface-variant text-[10px] font-medium">{{ $spec }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between py-2 text-xs text-slate-text-subtle border-t border-slate-100">
                                <span class="flex items-center gap-1 text-brand-green-deep font-semibold">
                                    <span class="material-symbols-outlined text-[15px]">verified_user</span>
                                    {{ $prod['warranty'] }}
                                </span>
                                <span class="text-[11px] text-slate-text-subtle">{{ $prod['delivery'] }}</span>
                            </div>

                            <!-- Price Row -->
                            <div class="flex items-baseline gap-2 pt-1 mb-3">
                                <span class="text-xl font-headline font-extrabold text-on-surface">₹{{ number_format($prod['price']) }}</span>
                                <span class="text-xs text-slate-text-subtle line-through">₹{{ number_format($prod['original_price']) }}</span>
                                <span class="text-[11px] text-primary font-bold">Save ₹{{ number_format($prod['savings']) }}</span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" onclick="guardAction(() => showCartToast('{{ addslashes($prod['title']) }}'))" class="btn-cart flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold font-headline transition-all">
                                    <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                                    <span>Add Cart</span>
                                </button>
                                <button type="button" onclick="guardAction(() => window.location.href='{{ route('cart') }}')" class="btn-buy flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-bold font-headline transition-all shadow-xs">
                                    <span>Buy Now</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-surface-container-lowest p-4 rounded-2xl border border-slate-100 shadow-xs">
                <span class="text-xs text-slate-text-subtle">
                    Showing <strong class="text-on-surface">1 - {{ count($products) }}</strong> of 142 items
                </span>
                <div class="flex items-center gap-1">
                    <button class="w-8 h-8 rounded-lg bg-primary text-white text-xs font-bold flex items-center justify-center">1</button>
                    <button class="w-8 h-8 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-xs font-bold flex items-center justify-center">2</button>
                    <button class="w-8 h-8 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-xs font-bold flex items-center justify-center">3</button>
                    <span class="px-2 text-xs text-slate-text-subtle">...</span>
                    <button class="w-8 h-8 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface text-xs font-bold flex items-center justify-center">18</button>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Interactive Toast Notification -->
<div id="cartToast" class="fixed bottom-6 right-6 bg-surface-container-lowest text-on-surface px-4 py-3 rounded-2xl shadow-2xl border border-slate-100 flex items-center gap-3 transform translate-y-24 opacity-0 transition-all duration-300 z-50 pointer-events-none">
    <div class="w-9 h-9 rounded-xl bg-brand-green-surface flex items-center justify-center text-primary">
        <span class="material-symbols-outlined text-[20px]">check_circle</span>
    </div>
    <div>
        <div class="font-headline font-bold text-xs text-on-surface">Added to Cart!</div>
        <div id="toastItemName" class="text-xs text-slate-text-subtle">Samsung 43" 4K Smart Crystal TV</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function showCartToast(title) {
        const toast = document.getElementById('cartToast');
        const toastName = document.getElementById('toastItemName');
        toastName.textContent = title;
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.add('translate-y-24', 'opacity-0');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }, 3000);
    }

    const priceRange = document.getElementById('priceRange');
    const priceDisplay = document.getElementById('priceDisplay');
    const cards = document.querySelectorAll('.product-card');

    priceRange?.addEventListener('input', function(e) {
        const val = parseInt(e.target.value, 10);
        priceDisplay.textContent = '₹' + val.toLocaleString('en-IN');
        filterAll();
    });

    function filterCategory(cat, btn) {
        document.querySelectorAll('.category-pill').forEach(p => {
            p.classList.remove('bg-primary', 'text-white');
            p.classList.add('bg-surface-container-lowest', 'text-slate-700');
        });
        btn.classList.remove('bg-surface-container-lowest', 'text-slate-700');
        btn.classList.add('bg-primary', 'text-white');
        currentCategory = cat;
        filterAll();
    }

    let currentCategory = 'all';

    function filterAll() {
        const maxPrice = parseInt(priceRange.value, 10);
        let visibleCount = 0;

        cards.forEach(card => {
            const cardPrice = parseInt(card.getAttribute('data-price') || '0', 10);
            const cardCat = card.getAttribute('data-category');
            const matchPrice = cardPrice <= maxPrice;
            const matchCat = (currentCategory === 'all' || cardCat === currentCategory);

            if (matchPrice && matchCat) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('productCount').textContent = visibleCount + ' appliances';
    }

    document.getElementById('resetFilters')?.addEventListener('click', () => {
        priceRange.value = 35000;
        priceDisplay.textContent = '₹35,000';
        currentCategory = 'all';
        const pills = document.querySelectorAll('.category-pill');
        if (pills.length) filterCategory('all', pills[0]);
    });
</script>
@endpush
