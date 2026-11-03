@extends('layouts.admin')

@section('title', 'Add Product - EasySell Console')
@section('page_title', 'Create New Product')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- Top Card Heading -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs mb-6">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-2xl bg-apple-blue/10 text-apple-blue flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">add_circle</span>
            </div>
            <div>
                <h2 class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">Add New Appliance Product</h2>
                <p class="text-xs text-apple-subtle">Configure appliance details, upload photos, and set dynamic prices based on product sizes.</p>
            </div>
        </div>
    </div>

    <!-- Main Creation Form -->
    <form action="{{ route('admin.store-product') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Section 1: Basic Information -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs space-y-5">
            <h3 class="font-headline font-bold text-base text-apple-text pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-apple-blue text-white text-xs flex items-center justify-center font-bold">1</span>
                <span>General Product Details</span>
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Product Name -->
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold text-apple-text uppercase tracking-wider mb-1.5 font-headline">Product Name *</label>
                    <input type="text" id="name" name="name" required placeholder="e.g. Sony Bravia 4K Ultra HD Smart TV" class="w-full px-4 py-3 rounded-2xl bg-apple-bg border border-apple-border text-sm font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/30 transition-all" />
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-xs font-bold text-apple-text uppercase tracking-wider mb-1.5 font-headline">Appliance Category *</label>
                    <select id="category" name="category" class="w-full px-4 py-3 rounded-2xl bg-apple-bg border border-apple-border text-sm font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/30 transition-all">
                        <option value="Television">Television (LED / OLED / Smart TV)</option>
                        <option value="Air Conditioner">Air Conditioner (Split / Inverter / Window)</option>
                        <option value="Refrigerator">Refrigerator (Single / Double / Side-by-Side)</option>
                        <option value="Washing Machine">Washing Machine (Front / Top Load)</option>
                        <option value="Microwave">Microwave Oven (Convection / Solo)</option>
                        <option value="Other Electronics">Other Consumer Electronics</option>
                    </select>
                </div>

                <!-- Brand -->
                <div>
                    <label for="brand" class="block text-xs font-bold text-apple-text uppercase tracking-wider mb-1.5 font-headline">Manufacturer Brand *</label>
                    <input type="text" id="brand" name="brand" required placeholder="e.g. Sony, Samsung, Voltas, LG, Daikin" class="w-full px-4 py-3 rounded-2xl bg-apple-bg border border-apple-border text-sm font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/30 transition-all" />
                </div>
            </div>
        </div>

        <!-- Section 2: Upload Device Picture -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs space-y-5">
            <h3 class="font-headline font-bold text-base text-apple-text pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-apple-blue text-white text-xs flex items-center justify-center font-bold">2</span>
                <span>Upload Product Picture From Device</span>
            </h3>

            <div>
                <label class="block text-xs font-bold text-apple-text uppercase tracking-wider mb-1.5 font-headline">Device Photo Upload</label>
                
                <div class="flex flex-col sm:flex-row items-center gap-6 p-6 rounded-2xl bg-apple-bg/70 border-2 border-dashed border-apple-border hover:border-apple-blue transition-colors text-center sm:text-left">
                    <!-- Image Preview Container -->
                    <div id="imagePreviewContainer" class="w-24 h-24 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden flex-shrink-0 shadow-xs">
                        <img id="imagePreview" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQz2_7z7Uv1rE5y6mIe35F7kQ2jD1k4E3wN1P9Q6qZg1i6aN6qF2pP1o8sL8R2hT6jU7y9zM4tP5aW" alt="Preview" class="w-full h-full object-contain p-1" />
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2 justify-center sm:justify-start">
                            <label for="picture" class="cursor-pointer px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs">
                                <span>Browse Device Photos</span>
                                <input type="file" id="picture" name="picture" accept="image/*" class="hidden" onchange="previewDeviceImage(event)" />
                            </label>
                            <span class="text-xs text-apple-subtle font-medium">PNG, JPG, JFIF, WEBP up to 10MB</span>
                        </div>
                        <p class="text-[11px] text-apple-subtle">Direct upload from camera or local drive. High resolution appliance photo recommended.</p>
                    </div>
                </div>

                <!-- Or Optional Image URL Fallback -->
                <div class="mt-3">
                    <label for="image_url" class="block text-[11px] font-semibold text-apple-subtle mb-1">Or Paste Image URL directly:</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://..." class="w-full px-3 py-2 rounded-xl bg-apple-bg border border-apple-border text-xs text-apple-text focus:outline-none focus:bg-white" oninput="previewUrlImage(this.value)" />
                </div>
            </div>
        </div>

        <!-- Section 3: Dynamic Size & Price Configuration -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-slate-100">
                <h3 class="font-headline font-bold text-base text-apple-text flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-apple-blue text-white text-xs flex items-center justify-center font-bold">3</span>
                    <span>Dynamic Size & Price Configuration</span>
                </h3>
                <button type="button" onclick="addDynamicSizeRow()" class="px-3.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-headline font-bold text-xs transition-all apple-btn flex items-center gap-1.5 border border-emerald-200/60 shadow-xs">
                    <span class="material-symbols-outlined text-[17px]">add_circle</span>
                    <span>+ Add Another Size Tier</span>
                </button>
            </div>

            <p class="text-xs text-apple-subtle leading-relaxed">
                Enter size variations (e.g. 22 Inch, 32 Inch, 43 Inch, 55 Inch for TV, or 1.0T, 1.5T for AC) and the corresponding retail price and scrap valuation for each size.
            </p>

            <!-- Dynamic Rows Container -->
            <div id="sizesContainer" class="space-y-3">
                
                <!-- Row 1 -->
                <div class="size-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-2xl bg-apple-bg/70 border border-apple-border/70 items-center">
                    <div class="sm:col-span-5">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Size / Capacity Name</label>
                        <input type="text" name="sizes[]" value="32 Inch" required placeholder="e.g. 32 Inch / 1.5 Ton" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Selling Price (₹)</label>
                        <input type="number" name="prices[]" value="14500" required placeholder="14500" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Scrap Rate (₹)</label>
                        <input type="number" name="scrap_prices[]" value="2200" placeholder="2200" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-emerald-700 focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-1 flex items-end justify-center pt-2 sm:pt-4">
                        <button type="button" onclick="removeSizeRow(this)" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Remove this tier">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="size-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-2xl bg-apple-bg/70 border border-apple-border/70 items-center">
                    <div class="sm:col-span-5">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Size / Capacity Name</label>
                        <input type="text" name="sizes[]" value="43 Inch" required placeholder="e.g. 43 Inch / 2.0 Ton" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Selling Price (₹)</label>
                        <input type="number" name="prices[]" value="24900" required placeholder="24900" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Scrap Rate (₹)</label>
                        <input type="number" name="scrap_prices[]" value="3500" placeholder="3500" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-emerald-700 focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-1 flex items-end justify-center pt-2 sm:pt-4">
                        <button type="button" onclick="removeSizeRow(this)" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Remove this tier">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>

                <!-- Row 3 -->
                <div class="size-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-2xl bg-apple-bg/70 border border-apple-border/70 items-center">
                    <div class="sm:col-span-5">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Size / Capacity Name</label>
                        <input type="text" name="sizes[]" value="55 Inch" required placeholder="e.g. 55 Inch" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Selling Price (₹)</label>
                        <input type="number" name="prices[]" value="38500" required placeholder="38500" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Scrap Rate (₹)</label>
                        <input type="number" name="scrap_prices[]" value="4800" placeholder="4800" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-emerald-700 focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
                    </div>
                    <div class="sm:col-span-1 flex items-end justify-center pt-2 sm:pt-4">
                        <button type="button" onclick="removeSizeRow(this)" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Remove this tier">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Submit Bar -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('admin.products') }}" class="px-6 py-3 rounded-2xl bg-white border border-apple-border hover:bg-apple-bg text-slate-700 font-headline font-bold text-xs transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-sm transition-all apple-btn shadow-lg shadow-apple-blue/30 flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">check</span>
                <span>Save Product & Publish Sizes</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewDeviceImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }

    function previewUrlImage(url) {
        if (url && url.length > 5) {
            document.getElementById('imagePreview').src = url;
        }
    }

    function addDynamicSizeRow() {
        const container = document.getElementById('sizesContainer');
        const newRow = document.createElement('div');
        newRow.className = 'size-row grid grid-cols-1 sm:grid-cols-12 gap-3 p-4 rounded-2xl bg-apple-bg/70 border border-apple-border/70 items-center animate-fadeIn';
        newRow.innerHTML = `
            <div class="sm:col-span-5">
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Size / Capacity Name</label>
                <input type="text" name="sizes[]" required placeholder="e.g. 65 Inch / 2.5 Ton" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Selling Price (₹)</label>
                <input type="number" name="prices[]" required placeholder="48000" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Scrap Rate (₹)</label>
                <input type="number" name="scrap_prices[]" placeholder="6200" class="w-full px-3 py-2.5 rounded-xl bg-white border border-apple-border text-xs font-bold text-emerald-700 focus:outline-none focus:ring-2 focus:ring-apple-blue/30" />
            </div>
            <div class="sm:col-span-1 flex items-end justify-center pt-2 sm:pt-4">
                <button type="button" onclick="removeSizeRow(this)" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" title="Remove this tier">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                </button>
            </div>
        `;
        container.appendChild(newRow);
    }

    function removeSizeRow(btn) {
        const rows = document.querySelectorAll('.size-row');
        if (rows.length <= 1) {
            alert('A product must have at least one size variant.');
            return;
        }
        btn.closest('.size-row').remove();
    }
</script>
@endpush
