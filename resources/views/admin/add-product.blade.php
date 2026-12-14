@extends('layouts.admin')

@section('title', 'Add Product - Sellorax Console')
@section('page_title', 'Add New Product')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <!-- Top Bar -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-headline text-xl font-extrabold text-apple-text tracking-tight">Add Product to Catalog</h2>
            <p class="text-xs text-apple-subtle">Set up the appliance, upload a photo, and define size variants with prices.</p>
        </div>
        <a href="{{ route('admin.products') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-apple-border text-slate-700 text-xs font-bold font-headline hover:bg-slate-50 transition-colors">
            ← Back to Catalog
        </a>
    </div>

    <!-- Main Creation Form -->
    <form action="{{ route('admin.store-product') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. General Details -->
        <div class="bg-white p-6 rounded-2xl border border-apple-border shadow-xs space-y-4">
            <h3 class="font-headline font-bold text-sm text-apple-text pb-2 border-b border-slate-100">1. Product Information</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Product Name -->
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold text-apple-text mb-1 font-headline">Product Name *</label>
                    <input type="text" id="name" name="name" required placeholder="e.g. Sony Bravia 4K Smart LED TV" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20" />
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-xs font-bold text-apple-text mb-1 font-headline">Category *</label>
                    <select id="category" name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20">
                        <option value="Television">Television (LED / Smart TV)</option>
                        <option value="Air Conditioner">Air Conditioner (Split / Window)</option>
                        <option value="Refrigerator">Refrigerator (Single / Double Door)</option>
                        <option value="Washing Machine">Washing Machine (Front / Top Load)</option>
                        <option value="Microwave">Microwave Oven</option>
                        <option value="Other Electronics">Other Electronics</option>
                    </select>
                </div>

                <!-- Brand -->
                <div>
                    <label for="brand" class="block text-xs font-bold text-apple-text mb-1 font-headline">Manufacturer Brand *</label>
                    <input type="text" id="brand" name="brand" required placeholder="e.g. Sony, Voltas, Samsung, LG" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20" />
                </div>

                <!-- Channel Availability -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-apple-text mb-1 font-headline">Store Channel Availability</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-apple-border bg-slate-50 hover:bg-white cursor-pointer transition-colors text-xs font-semibold">
                            <input type="radio" name="type" value="both" checked class="text-apple-blue focus:ring-apple-blue" />
                            <span>Both (Buy & Scrap)</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-apple-border bg-slate-50 hover:bg-white cursor-pointer transition-colors text-xs font-semibold">
                            <input type="radio" name="type" value="scrap" class="text-apple-blue focus:ring-apple-blue" />
                            <span>Sell Scrap Only</span>
                        </label>
                        <label class="flex items-center gap-2 p-3 rounded-xl border border-apple-border bg-slate-50 hover:bg-white cursor-pointer transition-colors text-xs font-semibold">
                            <input type="radio" name="type" value="buy" class="text-apple-blue focus:ring-apple-blue" />
                            <span>Buy Products Only</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Product Photo -->
        <div class="bg-white p-6 rounded-2xl border border-apple-border shadow-xs space-y-4">
            <h3 class="font-headline font-bold text-sm text-apple-text pb-2 border-b border-slate-100">2. Product Photo</h3>

            <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-xl bg-slate-50 border border-dashed border-apple-border">
                <div class="w-20 h-20 rounded-xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden flex-shrink-0">
                    <img id="imagePreview" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQz2_7z7Uv1rE5y6mIe35F7kQ2jD1k4E3wN1P9Q6qZg1i6aN6qF2pP1o8sL8R2hT6jU7y9zM4tP5aW" alt="Preview" class="w-full h-full object-contain p-1" />
                </div>
                <div class="space-y-2 flex-1 text-center sm:text-left">
                    <div>
                        <label for="picture" class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-apple-border hover:bg-slate-100 text-apple-text font-headline font-bold text-xs transition-colors shadow-xs">
                            <span class="material-symbols-outlined text-[16px]">upload_file</span>
                            <span>Choose Photo from Device</span>
                            <input type="file" id="picture" name="picture" accept="image/*" class="hidden" onchange="previewDeviceImage(event)" />
                        </label>
                    </div>
                    <div>
                        <span class="text-[11px] text-apple-subtle block">Or paste image web link:</span>
                        <input type="url" id="image_url" name="image_url" placeholder="https://..." class="w-full mt-1 px-3 py-1.5 rounded-lg bg-white border border-apple-border text-xs text-apple-text focus:outline-none" oninput="previewUrlImage(this.value)" />
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Dynamic Size & Price Configuration -->
        <div class="bg-white p-6 rounded-2xl border border-apple-border shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div>
                    <h3 class="font-headline font-bold text-sm text-apple-text">3. Dynamic Sizes & Prices</h3>
                    <p class="text-[11px] text-apple-subtle">Set retail price and scrap valuation for each size variant.</p>
                </div>
                <button type="button" onclick="addDynamicSizeRow()" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-apple-blue font-headline font-bold text-xs transition-colors flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    <span>+ Add Size</span>
                </button>
            </div>

            <div id="sizesContainer" class="space-y-2.5">
                <!-- Size Row 1 -->
                <div class="size-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/60 items-center">
                    <div class="sm:col-span-5">
                        <label class="block text-[10px] font-bold text-apple-subtle uppercase mb-1 font-headline">Size / Capacity</label>
                        <input type="text" name="sizes[]" value="32 Inch" required placeholder="e.g. 32 Inch / 1.5 Ton" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-apple-text" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-bold text-apple-subtle uppercase mb-1 font-headline">Selling Price (₹)</label>
                        <input type="number" name="prices[]" value="14500" required placeholder="14500" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-apple-text" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-bold text-emerald-700 uppercase mb-1 font-headline">Scrap Rate (₹)</label>
                        <input type="number" name="scrap_prices[]" value="2200" placeholder="2200" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-emerald-700" />
                    </div>
                    <div class="sm:col-span-1 flex items-end justify-center pt-2 sm:pt-4">
                        <button type="button" onclick="removeSizeRow(this)" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg transition-colors" title="Delete Row">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                </div>

                <!-- Size Row 2 -->
                <div class="size-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/60 items-center">
                    <div class="sm:col-span-5">
                        <label class="block text-[10px] font-bold text-apple-subtle uppercase mb-1 font-headline">Size / Capacity</label>
                        <input type="text" name="sizes[]" value="43 Inch" required placeholder="e.g. 43 Inch / 2.0 Ton" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-apple-text" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-bold text-apple-subtle uppercase mb-1 font-headline">Selling Price (₹)</label>
                        <input type="number" name="prices[]" value="24900" required placeholder="24900" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-apple-text" />
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-bold text-emerald-700 uppercase mb-1 font-headline">Scrap Rate (₹)</label>
                        <input type="number" name="scrap_prices[]" value="3500" placeholder="3500" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-emerald-700" />
                    </div>
                    <div class="sm:col-span-1 flex items-end justify-center pt-2 sm:pt-4">
                        <button type="button" onclick="removeSizeRow(this)" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg transition-colors" title="Delete Row">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-xl bg-white border border-apple-border text-slate-600 font-headline font-bold text-xs hover:bg-slate-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">save</span>
                <span>Save to Catalog</span>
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
        newRow.className = 'size-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/60 items-center';
        newRow.innerHTML = `
            <div class="sm:col-span-5">
                <label class="block text-[10px] font-bold text-apple-subtle uppercase mb-1 font-headline">Size / Capacity</label>
                <input type="text" name="sizes[]" required placeholder="e.g. 55 Inch" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-apple-text" />
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[10px] font-bold text-apple-subtle uppercase mb-1 font-headline">Selling Price (₹)</label>
                <input type="number" name="prices[]" required placeholder="32000" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-apple-text" />
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[10px] font-bold text-emerald-700 uppercase mb-1 font-headline">Scrap Rate (₹)</label>
                <input type="number" name="scrap_prices[]" placeholder="4200" class="w-full px-3 py-2 rounded-lg bg-white border border-apple-border text-xs font-bold text-emerald-700" />
            </div>
            <div class="sm:col-span-1 flex items-end justify-center pt-2 sm:pt-4">
                <button type="button" onclick="removeSizeRow(this)" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg transition-colors" title="Delete Row">
                    <span class="material-symbols-outlined text-[18px]">close</span>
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
