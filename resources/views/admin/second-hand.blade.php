@extends('layouts.admin')

@section('title', '2nd Hand Products - Buy Products - Sellorax Console')
@section('page_title', 'Buy Products / 2nd Hand Inventory')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">2nd Hand Products Inventory</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Pre-owned appliances we buy from customers and sell on the Sellorax refurbished store.</p>
        </div>
        <button onclick="openSecondHandModal()" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>+ Add 2nd Hand Product</span>
        </button>
    </div>

    <!-- Search, Category Filter & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.second-hand'),
        'placeholder' => 'Search title, brand, category, size...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
        'filterName' => 'category',
        'filterLabel' => 'Category',
        'filterValue' => $selectedCategory,
        'filterAllLabel' => 'All Categories',
        'filterOptions' => $filterCategories->mapWithKeys(fn ($c) => [$c => $c])->toArray(),
    ])

    <!-- 2nd Hand Products Grid -->
    @if($products->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($products as $item)
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
            
            <div class="relative bg-slate-50 h-44 flex items-center justify-center p-3 border-b border-slate-100">
                <span class="absolute top-2.5 left-2.5 bg-white/90 text-purple-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs font-headline">
                    {{ $item->category }}
                </span>
                <span class="absolute top-2.5 right-2.5 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                    {{ $item->stock }} in stock
                </span>
                <img src="{{ $item->image }}" alt="{{ $item->title }}" class="max-h-36 w-auto object-contain" />
            </div>

            <div class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                <div>
                    <div class="text-[10px] font-bold uppercase text-apple-blue font-headline">{{ $item->brand }} • {{ $item->size }}</div>
                    <h3 class="font-headline font-bold text-xs text-apple-text mt-1 line-clamp-2">{{ $item->title }}</h3>
                    <div class="mt-2 text-xs text-apple-subtle font-medium flex items-center gap-1 text-emerald-700">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                        <span>{{ $item->warranty }}</span>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                    <div class="font-headline font-extrabold text-base text-apple-text">
                        ₹{{ number_format($item->price) }}
                    </div>
                    <div class="flex items-center gap-1">
                        <button onclick="editSecondHand({{ json_encode($item) }})" class="p-1 text-slate-400 hover:text-purple-600 transition-colors" title="Edit Product">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </button>
                        <form action="{{ route('admin.destroy-second-hand', $item->id) }}" method="POST" data-confirm="Remove {{ $item->title }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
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
    @include('admin.partials.pagination', ['paginator' => $products, 'label' => '2nd hand products'])
    @else
    <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[28px]">shopping_bag</span>
        </div>
        <div class="space-y-1">
            <h3 class="font-headline font-bold text-base text-apple-text">{{ ($search !== '' || $selectedCategory !== '') ? 'No Matching 2nd Hand Products' : 'No 2nd Hand Products in Inventory' }}</h3>
            <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                {{ ($search !== '' || $selectedCategory !== '') ? 'Try changing the category filter or search term.' : 'Add refurbished appliances to sell on the Sellorax storefront.' }}
            </p>
        </div>
        <button onclick="openSecondHandModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-headline font-bold text-xs transition-colors">
            <span class="material-symbols-outlined text-[16px]">add</span>
            <span>+ Add 2nd Hand Product</span>
        </button>
    </div>
    @endif

</div>

<!-- Center Popup Modal: Add / Edit 2nd Hand Product (NO original_price field as requested) -->
<div id="secondHandModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-apple-border animate-fadeIn">
        <div class="p-4 bg-purple-50 border-b border-purple-100 flex items-center justify-between">
            <h3 id="secondHandModalTitle" class="font-headline font-bold text-sm text-purple-950">Add 2nd Hand Product</h3>
            <button onclick="closeSecondHandModal()" class="w-7 h-7 rounded-full bg-white flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>

        <form id="secondHandForm" action="{{ route('admin.store-second-hand') }}" method="POST" enctype="multipart/form-data" onsubmit="return handleSecondHandSubmit(event)" class="p-5 space-y-3.5 max-h-[82vh] overflow-y-auto">
            @csrf

            <div id="secondHandError" class="hidden p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">error</span>
                <div class="error-text space-y-0.5"></div>
            </div>

            <!-- Product Title -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Product Title *</label>
                <input type="text" id="shTitle" name="title" required placeholder="e.g. Samsung 260L Digital Inverter Fridge" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-purple-500/20" />
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Brand *</label>
                    <select id="shBrand" name="brand" required class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-purple-500/20">
                        <option value="">Select Brand</option>
                        @foreach($brands as $br)
                            <option value="{{ $br->name }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Size / Capacity *</label>
                    <input type="text" id="shSize" name="size" required placeholder="e.g. 55 Inch / 1.5 Ton / 260L" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Selling Price (Notice: NO original_price field!) -->
                <div>
                    <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Selling Price (₹) *</label>
                    <input type="number" id="shPrice" name="price" step="0.01" required placeholder="14900" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white font-mono" />
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Available Stock</label>
                    <input type="number" id="shStock" name="stock" value="5" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Appliance Category (Mandatory, with datalist suggestions) -->
                <div>
                    <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Appliance Category *</label>
                    <input type="text" id="shCategory" name="category" required list="categorySuggestions" placeholder="e.g. Refrigerators, AC" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-purple-500/20" />
                    <datalist id="categorySuggestions">
                        <option value="Air Conditioners">
                        <option value="Refrigerators">
                        <option value="Televisions">
                        <option value="Washing Machines">
                        <option value="Microwave Ovens">
                    </datalist>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Warranty</label>
                    <select id="shWarranty" name="warranty" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white">
                        <option value="6 Months Standard" selected>6 Months Standard</option>
                        <option value="1 Year Extended">1 Year Comprehensive</option>
                        <option value="3 Months Limited">3 Months Limited</option>
                    </select>
                </div>
            </div>

            <!-- Picture Upload / URL (Up to 5 Images) -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-[11px] font-bold text-apple-text uppercase font-headline">Appliance Photos (Up to 5)</label>
                    <span class="text-[11px] text-slate-400 font-medium">Max 5 files • 5 MB each</span>
                </div>
                <div class="space-y-2">
                    <input type="hidden" id="shKeepSubmitted" name="keep_images_submitted" value="1" />
                    <div id="shExistingImages" class="flex flex-wrap gap-2 empty:hidden"></div>
                    <input type="file" id="shPicture" name="image_files[]" multiple accept="image/*" onchange="validateShImages(this)" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-100 file:text-purple-700" />
                    <div id="shImagePreview" class="flex flex-wrap gap-2 empty:hidden"></div>
                    <input type="text" id="shImageUrl" name="image_url" placeholder="Or paste up to 5 image URLs (comma-separated)" class="w-full px-3 py-1.5 rounded-xl bg-slate-50 border border-apple-border text-xs focus:outline-none focus:bg-white" />
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeSecondHandModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                    Cancel
                </button>
                <button type="submit" id="shSubmitBtn" class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-headline font-bold text-xs transition-colors">
                    Publish Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const MAX_SH_IMAGE_BYTES = 5 * 1024 * 1024;
    let shStagedFiles = [];

    function showShError(messages) {
        const box = document.getElementById('secondHandError');
        if (!box) return;
        const list = Array.isArray(messages) ? messages : [messages];
        box.querySelector('.error-text').innerHTML = list.map(m => `<p>${String(m).replace(/</g, '&lt;')}</p>`).join('');
        box.classList.remove('hidden');
    }

    function clearShError() {
        const box = document.getElementById('secondHandError');
        if (!box) return;
        box.querySelector('.error-text').innerHTML = '';
        box.classList.add('hidden');
    }

    function renderShStagedPreviews() {
        const prev = document.getElementById('shImagePreview');
        if (!prev) return;
        prev.innerHTML = '';
        shStagedFiles.forEach((file, idx) => {
            const wrap = document.createElement('div');
            wrap.className = 'relative w-14 h-14 rounded-xl border border-purple-200 overflow-hidden bg-slate-50';
            wrap.innerHTML = `
                <img src="${URL.createObjectURL(file)}" class="w-full h-full object-cover" />
                <button type="button" onclick="removeShStagedFile(${idx})" title="Remove image" class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] leading-none flex items-center justify-center shadow-xs">×</button>
            `;
            prev.appendChild(wrap);
        });
    }

    function removeShStagedFile(idx) {
        shStagedFiles.splice(idx, 1);
        renderShStagedPreviews();
    }

    function validateShImages(input) {
        clearShError();
        const files = input.files ? Array.from(input.files) : [];
        if (!files.length) return true;

        const existingCount = document.querySelectorAll('#shExistingImages input[name="keep_images[]"]').length;
        if (existingCount + shStagedFiles.length + files.length > 5) {
            showShError(`You can have at most 5 images total (already selected ${existingCount + shStagedFiles.length}, tried to add ${files.length}).`);
            input.value = '';
            return false;
        }
        for (const file of files) {
            if (file.size > MAX_SH_IMAGE_BYTES) {
                const mb = (file.size / (1024 * 1024)).toFixed(2);
                showShError(`"${file.name}" is ${mb} MB. Each image must not exceed 5 MB.`);
                input.value = '';
                return false;
            }
        }
        shStagedFiles.push(...files);
        input.value = '';
        renderShStagedPreviews();
        return true;
    }

    async function handleSecondHandSubmit(event) {
        event.preventDefault();
        clearShError();
        const form = event.target;
        const existingCount = document.querySelectorAll('#shExistingImages input[name="keep_images[]"]').length;
        if (existingCount + shStagedFiles.length > 5) {
            showShError('You can upload up to 5 images maximum.');
            return false;
        }

        const formData = new FormData(form);
        formData.delete('image_files[]');
        shStagedFiles.forEach((file) => {
            formData.append('image_files[]', file);
        });

        const btn = document.getElementById('shSubmitBtn');
        const origText = btn ? btn.textContent : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Saving...'; }

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            });
            if (res.ok) {
                window.location.reload();
                return false;
            }
            let msgs = ['Could not save product. Please check your inputs.'];
            try {
                const data = await res.json();
                if (data?.errors) msgs = Object.values(data.errors).flat();
                else if (data?.message) msgs = [data.message];
            } catch (_) {}
            showShError(msgs);
        } catch (_) {
            showShError('Network error while saving product.');
        } finally {
            if (btn) { btn.disabled = false; btn.textContent = origText; }
        }
        return false;
    }

    function openSecondHandModal() {
        clearShError();
        shStagedFiles = [];
        document.getElementById('secondHandModalTitle').textContent = 'Add 2nd Hand Product';
        document.getElementById('secondHandForm').action = "{{ route('admin.store-second-hand') }}";
        document.getElementById('shTitle').value = '';
        document.getElementById('shCategory').value = '';
        document.getElementById('shBrand').value = '';
        document.getElementById('shSize').value = '';
        document.getElementById('shPrice').value = '';
        document.getElementById('shStock').value = '5';
        document.getElementById('shImageUrl').value = '';
        document.getElementById('shPicture').value = '';
        document.getElementById('shImagePreview').innerHTML = '';
        document.getElementById('shExistingImages').innerHTML = '';
        document.getElementById('secondHandModal').classList.remove('hidden');
        document.getElementById('secondHandModal').classList.add('flex');
    }

    function editSecondHand(item) {
        clearShError();
        shStagedFiles = [];
        document.getElementById('secondHandModalTitle').textContent = 'Edit 2nd Hand Product';
        document.getElementById('secondHandForm').action = "/second-hand/" + item.id + "/update";
        document.getElementById('shTitle').value = item.title;
        document.getElementById('shCategory').value = item.category || '';
        const shBrandEl = document.getElementById('shBrand');
        if (shBrandEl) {
            const bVal = item.brand || '';
            if (bVal && !Array.from(shBrandEl.options).some(o => o.value === bVal)) {
                const opt = document.createElement('option');
                opt.value = bVal;
                opt.textContent = bVal;
                shBrandEl.appendChild(opt);
            }
            shBrandEl.value = bVal;
        }
        document.getElementById('shSize').value = item.size;
        document.getElementById('shPrice').value = item.price;
        document.getElementById('shStock').value = item.stock;
        document.getElementById('shWarranty').value = item.warranty;
        document.getElementById('shImageUrl').value = '';
        document.getElementById('shPicture').value = '';
        document.getElementById('shImagePreview').innerHTML = '';

        const existingWrap = document.getElementById('shExistingImages');
        existingWrap.innerHTML = '';
        const imgs = Array.isArray(item.images) && item.images.length ? item.images : (item.image ? [item.image] : []);
        imgs.slice(0, 5).forEach((src) => {
            const div = document.createElement('div');
            div.className = 'relative w-14 h-14 rounded-xl border border-slate-200 overflow-hidden bg-slate-50';
            div.innerHTML = `
                <img src="${src}" class="w-full h-full object-cover" />
                <input type="hidden" name="keep_images[]" value="${src}" />
                <button type="button" onclick="this.parentElement.remove()" title="Remove image" class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] leading-none flex items-center justify-center shadow-xs">×</button>
            `;
            existingWrap.appendChild(div);
        });

        document.getElementById('secondHandModal').classList.remove('hidden');
        document.getElementById('secondHandModal').classList.add('flex');
    }

    function closeSecondHandModal() {
        clearShError();
        document.getElementById('secondHandModal').classList.add('hidden');
        document.getElementById('secondHandModal').classList.remove('flex');
    }
</script>
@endpush
