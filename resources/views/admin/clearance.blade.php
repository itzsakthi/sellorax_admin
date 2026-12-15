@extends('layouts.admin')

@section('title', 'Clearance Stock - Buy Products - Sellorax Console')
@section('page_title', 'Buy Products / Clearance Stock')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Clearance Stock Inventory</h2>
                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider">Clearance Deals</span>
            </div>
            <p class="text-xs text-apple-subtle mt-0.5">Surplus, brand new clearance, and overstock appliances managed dynamically for the Sellorax store.</p>
        </div>
        <button onclick="openClearanceModal()" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>+ Add Clearance Product</span>
        </button>
    </div>

    <!-- Search, Category Filter & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.clearance'),
        'placeholder' => 'Search clearance product, brand, category, size...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
        'filterName' => 'category',
        'filterLabel' => 'Category',
        'filterValue' => $selectedCategory,
        'filterAllLabel' => 'All Categories',
        'filterOptions' => $filterCategories->mapWithKeys(fn ($c) => [$c => $c])->toArray(),
    ])

    <!-- Clearance Stock Grid -->
    @if($products->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($products as $item)
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
            
            <div class="relative bg-slate-50 h-44 flex items-center justify-center p-3 border-b border-slate-100">
                <span class="absolute top-2.5 left-2.5 bg-white/90 text-amber-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs font-headline border border-amber-200">
                    {{ $item->category }}
                </span>
                <span class="absolute top-2.5 right-2.5 {{ $item->stock > 0 ? 'bg-emerald-600' : 'bg-rose-600' }} text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                    {{ $item->stock }} in stock
                </span>
                <img src="{{ $item->image }}" alt="{{ $item->title }}" class="max-h-36 w-auto object-contain" onerror="this.src='https://placehold.co/400x300?text=Clearance+Stock';" />
            </div>

            <div class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                <div>
                    <div class="text-[10px] font-bold uppercase text-amber-700 font-headline">{{ $item->brand }} • {{ $item->size }}</div>
                    <h3 class="font-headline font-bold text-xs text-apple-text mt-1 line-clamp-2">{{ $item->title }}</h3>
                    <div class="mt-2 text-xs text-apple-subtle font-medium flex items-center gap-1 text-emerald-700">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                        <span>{{ $item->warranty ?? '1 Year Brand Warranty' }}</span>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-headline font-extrabold text-base text-apple-text">
                                ₹{{ number_format($item->price) }}
                            </span>
                            @if($item->original_price && $item->original_price > $item->price)
                            @php
                                $discountPct = (int) round((($item->original_price - $item->price) / $item->original_price) * 100);
                            @endphp
                            <span class="text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 px-1.5 py-0.5 rounded-full">
                                {{ $discountPct }}% OFF
                            </span>
                            @endif
                        </div>
                        @if($item->original_price && $item->original_price > $item->price)
                        <div class="text-[10px] text-slate-400 line-through">
                            MRP ₹{{ number_format($item->original_price) }}
                        </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-1">
                        <button onclick="editClearance({{ json_encode($item) }})" class="p-1 text-slate-400 hover:text-amber-600 transition-colors" title="Edit Product">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </button>
                        <form action="{{ route('admin.clearance.destroy', $item->id) }}" method="POST" data-confirm="Remove clearance product {{ $item->title }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition-colors" title="Delete Product">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @include('admin.partials.pagination', ['paginator' => $products, 'label' => 'clearance products'])
    @else
    <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[28px]">local_offer</span>
        </div>
        <div class="space-y-1">
            <h3 class="font-headline font-bold text-base text-apple-text">{{ ($search !== '' || $selectedCategory !== '') ? 'No Matching Clearance Stock' : 'No Clearance Stock Added' }}</h3>
            <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                {{ ($search !== '' || $selectedCategory !== '') ? 'Try adjusting your category filter or search query.' : 'Add clearance stock here to display them live in the "Buy Clearance Stock" section on the Sellorax storefront.' }}
            </p>
        </div>
        <button onclick="openClearanceModal()" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Add First Clearance Product</span>
        </button>
    </div>
    @endif

</div>

<!-- ADD CLEARANCE PRODUCT MODAL -->
<div id="addClearanceModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-apple-border space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-apple-border">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-600 text-[22px]">local_offer</span>
                <h3 class="font-headline font-bold text-base text-apple-text">Add Clearance Stock</h3>
            </div>
            <button onclick="closeClearanceModal()" class="p-1 text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="addClearanceForm" action="{{ route('admin.clearance.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return handleClearanceFormSubmit(event, 'addClearanceError', 'addClearanceSubmitBtn')" class="space-y-4 text-xs font-headline">
            @csrf

            <div id="addClearanceError" class="hidden p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">error</span>
                <div class="error-text space-y-0.5"></div>
            </div>

            <!-- Product Title -->
            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Appliance Title *</label>
                <input type="text" name="title" required placeholder="e.g. Brand New LG 260L Double Door Frost Free Refrigerator (Clearance)" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
            </div>

            <!-- Category & Brand -->
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Category *</label>
                    <select name="category" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                        <option value="Air Conditioner">Air Conditioner</option>
                        <option value="Refrigerator">Refrigerator</option>
                        <option value="Washing Machine">Washing Machine</option>
                        <option value="Television">Television</option>
                        <option value="Microwave Oven">Microwave Oven</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Brand</label>
                    <select name="brand" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <option value="OEM">Select Brand</option>
                        @foreach($brands as $br)
                            <option value="{{ $br->name }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Size & Warranty -->
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Size / Capacity</label>
                    <input type="text" name="size" placeholder="e.g. 1.5 Ton / 260 Litres / 55 Inch" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Warranty</label>
                    <input type="text" name="warranty" value="1 Year Brand Warranty" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                </div>
            </div>

            <!-- Price, Original Price & Stock -->
            <div class="grid grid-cols-3 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Clearance Price (₹) *</label>
                    <input type="number" step="0.01" name="price" required placeholder="14999" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">MRP / Market Price (₹)</label>
                    <input type="number" step="0.01" name="original_price" placeholder="24999" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Stock Quantity *</label>
                    <input type="number" name="stock" value="5" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
                </div>
            </div>

            <!-- Image Upload or URL (Up to 5 Images) -->
            <div class="space-y-2 pt-2 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <label class="block font-bold text-slate-700">Product Images (Up to 5)</label>
                    <span class="text-[11px] text-slate-400 font-medium">Max 5 files • 5 MB each</span>
                </div>
                <input type="file" id="add_image_file" name="image_files[]" multiple accept="image/*" onchange="validateClearanceImageInput(this, 'addClearanceError', 'addImagePreview')" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100" />
                <div id="addImagePreview" class="flex flex-wrap gap-2 empty:hidden"></div>
                <input type="text" name="image_url" placeholder="Or enter up to 5 image URLs (comma-separated): https://..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-apple-border">
                <button type="button" onclick="closeClearanceModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition-all">
                    Cancel
                </button>
                <button type="submit" id="addClearanceSubmitBtn" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold transition-all shadow-xs">
                    Save Clearance Product
                </button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT CLEARANCE PRODUCT MODAL -->
<div id="editClearanceModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-apple-border space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-apple-border">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-600 text-[22px]">edit</span>
                <h3 class="font-headline font-bold text-base text-apple-text">Edit Clearance Product</h3>
            </div>
            <button onclick="closeEditClearanceModal()" class="p-1 text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="editClearanceForm" method="POST" enctype="multipart/form-data" onsubmit="return handleClearanceFormSubmit(event, 'editClearanceError', 'editClearanceSubmitBtn')" class="space-y-4 text-xs font-headline">
            @csrf

            <div id="editClearanceError" class="hidden p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">error</span>
                <div class="error-text space-y-0.5"></div>
            </div>

            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Appliance Title *</label>
                <input type="text" id="edit_title" name="title" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500" />
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Category *</label>
                    <input type="text" id="edit_category" name="category" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Brand</label>
                    <select id="edit_brand" name="brand" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <option value="OEM">Select Brand</option>
                        @foreach($brands as $br)
                            <option value="{{ $br->name }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Size / Capacity</label>
                    <input type="text" id="edit_size" name="size" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Warranty</label>
                    <input type="text" id="edit_warranty" name="warranty" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Clearance Price (₹) *</label>
                    <input type="number" step="0.01" id="edit_price" name="price" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">MRP (₹)</label>
                    <input type="number" step="0.01" id="edit_original_price" name="original_price" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Stock Quantity *</label>
                    <input type="number" id="edit_stock" name="stock" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <label class="block font-bold text-slate-700">Product Images (Up to 5 total)</label>
                    <span class="text-[11px] text-slate-400 font-medium">Max 5 files • 5 MB each</span>
                </div>
                <input type="hidden" name="keep_images_submitted" value="1" />
                <div id="editExistingImages" class="flex flex-wrap gap-2 empty:hidden"></div>
                <input type="file" id="edit_image_file" name="image_files[]" multiple accept="image/*" onchange="validateClearanceImageInput(this, 'editClearanceError', 'editImagePreview')" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700" />
                <div id="editImagePreview" class="flex flex-wrap gap-2 empty:hidden"></div>
                <input type="text" id="edit_image_url" name="image_url" placeholder="Or add image URLs (comma-separated): https://..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none" />
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-apple-border">
                <button type="button" onclick="closeEditClearanceModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition-all">
                    Cancel
                </button>
                <button type="submit" id="editClearanceSubmitBtn" class="px-5 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold transition-all shadow-xs">
                    Update Clearance Product
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const MAX_CLEARANCE_IMAGE_BYTES = 5 * 1024 * 1024; // 5 MB
    const clearanceStagedFiles = {
        add: [],
        edit: [],
    };

    function getClearanceMode(inputOrForm) {
        const form = inputOrForm?.form || inputOrForm;
        return form && form.id === 'editClearanceForm' ? 'edit' : 'add';
    }

    function showClearanceModalError(errorBoxId, messages) {
        const box = document.getElementById(errorBoxId);
        if (!box) return;
        const list = Array.isArray(messages) ? messages : [messages];
        box.querySelector('.error-text').innerHTML = list.map(m => `<p>${String(m).replace(/</g, '&lt;')}</p>`).join('');
        box.classList.remove('hidden');
    }

    function clearClearanceModalError(errorBoxId) {
        const box = document.getElementById(errorBoxId);
        if (!box) return;
        box.querySelector('.error-text').innerHTML = '';
        box.classList.add('hidden');
    }

    function renderStagedClearancePreviews(mode, previewId) {
        const previewEl = document.getElementById(previewId);
        if (!previewEl) return;
        previewEl.innerHTML = '';
        clearanceStagedFiles[mode].forEach((file, idx) => {
            const url = URL.createObjectURL(file);
            const wrap = document.createElement('div');
            wrap.className = 'relative w-14 h-14 rounded-xl border border-amber-200 overflow-hidden bg-slate-50';
            wrap.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover" />
                <button type="button" onclick="removeStagedClearanceFile('${mode}', ${idx}, '${previewId}')" title="Remove image" class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] leading-none flex items-center justify-center shadow-xs">×</button>
            `;
            previewEl.appendChild(wrap);
        });
    }

    function removeStagedClearanceFile(mode, idx, previewId) {
        clearanceStagedFiles[mode].splice(idx, 1);
        renderStagedClearancePreviews(mode, previewId);
    }

    function validateClearanceImageInput(input, errorBoxId, previewId) {
        clearClearanceModalError(errorBoxId);
        const mode = getClearanceMode(input);
        const files = input.files ? Array.from(input.files) : [];
        if (!files.length) return true;

        const existingCount = input.form ? input.form.querySelectorAll('input[name="keep_images[]"]').length : 0;
        const currentStaged = clearanceStagedFiles[mode].length;
        if (existingCount + currentStaged + files.length > 5) {
            showClearanceModalError(errorBoxId, `You can have at most 5 images total (already selected ${existingCount + currentStaged}, tried to add ${files.length}).`);
            input.value = '';
            return false;
        }

        for (const file of files) {
            if (file.size > MAX_CLEARANCE_IMAGE_BYTES) {
                const mb = (file.size / (1024 * 1024)).toFixed(2);
                showClearanceModalError(errorBoxId, `"${file.name}" is ${mb} MB. Each image must not exceed 5 MB.`);
                input.value = '';
                return false;
            }
        }

        clearanceStagedFiles[mode].push(...files);
        input.value = '';
        renderStagedClearancePreviews(mode, previewId);
        return true;
    }

    function renderEditExistingImages(containerId, item) {
        const container = document.getElementById(containerId);
        if (!container) return;
        container.innerHTML = '';
        const imgs = Array.isArray(item.images) && item.images.length
            ? item.images
            : (item.image ? [item.image] : []);

        imgs.slice(0, 5).forEach((src) => {
            const wrap = document.createElement('div');
            wrap.className = 'relative w-14 h-14 rounded-xl border border-slate-200 overflow-hidden bg-slate-50 group';
            wrap.innerHTML = `
                <img src="${src}" class="w-full h-full object-cover" />
                <input type="hidden" name="keep_images[]" value="${src}" />
                <button type="button" onclick="this.parentElement.remove()" title="Remove image" class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] leading-none flex items-center justify-center shadow-xs">×</button>
            `;
            container.appendChild(wrap);
        });
    }

    async function handleClearanceFormSubmit(event, errorBoxId, submitBtnId) {
        event.preventDefault();
        clearClearanceModalError(errorBoxId);

        const form = event.target;
        const priceInput = form.querySelector('input[name="price"]');
        const mrpInput = form.querySelector('input[name="original_price"]');
        if (priceInput && mrpInput && mrpInput.value !== '') {
            const priceVal = parseFloat(priceInput.value);
            const mrpVal = parseFloat(mrpInput.value);
            if (!isNaN(priceVal) && !isNaN(mrpVal) && priceVal >= mrpVal) {
                showClearanceModalError(errorBoxId, 'Clearance price must be less than MRP / Market Price.');
                return false;
            }
        }

        const mode = getClearanceMode(form);
        const existingCount = form.querySelectorAll('input[name="keep_images[]"]').length;
        if (existingCount + clearanceStagedFiles[mode].length > 5) {
            showClearanceModalError(errorBoxId, 'You can upload up to 5 images maximum.');
            return false;
        }

        const formData = new FormData(form);
        formData.delete('image_files[]');
        clearanceStagedFiles[mode].forEach((file) => {
            formData.append('image_files[]', file);
        });

        const btn = document.getElementById(submitBtnId);
        const originalText = btn ? btn.textContent : '';
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Saving...';
        }

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            if (res.ok) {
                window.location.reload();
                return false;
            }

            let errorMessages = ['Could not save clearance product. Please check your inputs and try again.'];
            if (res.status === 413) {
                errorMessages = ['Uploaded file is too large for the server. Please use an image under 5 MB.'];
            } else {
                try {
                    const data = await res.json();
                    if (data && data.errors) {
                        errorMessages = Object.values(data.errors).flat();
                    } else if (data && data.message) {
                        errorMessages = [data.message];
                    }
                } catch (_) {}
            }
            showClearanceModalError(errorBoxId, errorMessages);
        } catch (err) {
            showClearanceModalError(errorBoxId, 'Network error while saving product. Please try again.');
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.textContent = originalText;
            }
        }
        return false;
    }

    function openClearanceModal() {
        clearClearanceModalError('addClearanceError');
        clearanceStagedFiles.add = [];
        const p = document.getElementById('addImagePreview');
        if (p) p.innerHTML = '';
        const addFile = document.getElementById('add_image_file');
        if (addFile) addFile.value = '';
        document.getElementById('addClearanceModal').classList.remove('hidden');
    }
    function closeClearanceModal() {
        clearClearanceModalError('addClearanceError');
        clearanceStagedFiles.add = [];
        document.getElementById('addClearanceModal').classList.add('hidden');
    }
    function editClearance(item) {
        clearClearanceModalError('editClearanceError');
        clearanceStagedFiles.edit = [];
        const form = document.getElementById('editClearanceForm');
        form.action = `/clearance-stock/${item.id}/update`;
        document.getElementById('edit_title').value = item.title || '';
        document.getElementById('edit_category').value = item.category || '';
        const editBrandEl = document.getElementById('edit_brand');
        if (editBrandEl) {
            const bVal = item.brand || 'OEM';
            if (!Array.from(editBrandEl.options).some(o => o.value === bVal)) {
                const opt = document.createElement('option');
                opt.value = bVal;
                opt.textContent = bVal;
                editBrandEl.appendChild(opt);
            }
            editBrandEl.value = bVal;
        }
        document.getElementById('edit_size').value = item.size || '';
        document.getElementById('edit_warranty').value = item.warranty || '';
        document.getElementById('edit_price').value = item.price || 0;
        document.getElementById('edit_original_price').value = item.original_price || '';
        document.getElementById('edit_stock').value = item.stock || 0;
        document.getElementById('edit_image_url').value = '';
        const editPrev = document.getElementById('editImagePreview');
        if (editPrev) editPrev.innerHTML = '';
        renderEditExistingImages('editExistingImages', item);
        const editFile = document.getElementById('edit_image_file');
        if (editFile) editFile.value = '';
        document.getElementById('editClearanceModal').classList.remove('hidden');
    }
    function closeEditClearanceModal() {
        clearClearanceModalError('editClearanceError');
        document.getElementById('editClearanceModal').classList.add('hidden');
    }
</script>
@endsection