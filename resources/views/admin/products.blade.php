@extends('layouts.admin')

@section('title', 'Products - Sell Products - Sellorax Console')
@section('page_title', 'Sell Products / Products Catalog')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Sell Products Catalog</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Products grouped category-wise. Synchronized automatically whenever sub-categories are created.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200/60 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">sync</span>
                <span>Auto-synced with Sub-Categories</span>
            </span>
            <a href="{{ route('admin.sub-categories') }}" class="px-3.5 py-1.5 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">add</span>
                <span>Manage Sub-Categories</span>
            </a>
        </div>
    </div>

    <!-- Search, Category Filter & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.products'),
        'placeholder' => 'Search product, sub-category, brand...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
        'filterName' => 'category_id',
        'filterLabel' => 'Category',
        'filterValue' => $selectedCategory,
        'filterAllLabel' => 'All Categories',
        'filterOptions' => $allCategories->pluck('name', 'id')->toArray(),
    ])

    <!-- Category-wise Paginated Product Listing -->
    @if($products->count() > 0)
        @php
            $groupedProducts = $products->getCollection()->groupBy('category_id');
        @endphp
        <div class="space-y-8">
            @foreach($groupedProducts as $catId => $catProducts)
                @php
                    $cat = $catProducts->first()?->category;
                @endphp
                <div class="space-y-4">
                    <!-- Category Header Group -->
                    <div class="flex items-center gap-3 pb-2 border-b border-apple-border">
                        <div class="w-8 h-8 rounded-xl bg-primary text-white flex items-center justify-center font-bold text-xs">
                            <span class="material-symbols-outlined text-[18px]">category</span>
                        </div>
                        <div>
                            <h3 class="font-headline font-extrabold text-base text-apple-text tracking-tight">{{ $cat?->name ?? 'General' }}</h3>
                            <span class="text-[11px] text-apple-subtle font-medium">{{ $catProducts->count() }} product(s) shown on this page</span>
                        </div>
                    </div>

                    <!-- Products Grid under this Category -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                        @foreach($catProducts as $prod)
                        @php
                            $sub = $prod->subCategory;
                            $brand = $prod->brand;
                            $attr = $prod->attribute;
                            $img = $sub?->image ?? asset('sellorax_logo.png');
                            $price = $sub?->price ?? 0;
                        @endphp
                        <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                            
                            <!-- Sub-category Image with Price Pill -->
                            <div class="relative bg-slate-50 h-44 flex items-center justify-center p-3 border-b border-slate-100">
                                <img src="{{ $img }}" alt="{{ $prod->name }}" class="max-h-36 w-auto object-contain" />
                                <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-apple-blue text-white text-[10px] font-bold shadow-xs">
                                    {{ $brand?->name ?? 'Brand' }}
                                </span>
                                <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[11px] font-bold shadow-xs font-mono">
                                    ₹{{ number_format($price) }}
                                </span>
                            </div>

                            <!-- Product Body Details -->
                            <div class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                                <div class="space-y-1.5">
                                    <h4 class="font-headline font-bold text-xs text-apple-text">{{ $prod->name }}</h4>
                                    <div class="text-[11px] text-apple-subtle">
                                        Sub-Category: <strong class="text-slate-700">{{ $sub?->name ?? 'N/A' }}</strong>
                                    </div>
                                    
                                    <!-- Attribute Options Pill Tags -->
                                    @if($attr)
                                    <div class="pt-1.5">
                                        <span class="text-[10px] uppercase font-bold text-apple-subtle block font-headline">{{ $attr->name }}:</span>
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            @if(is_array($attr->options))
                                                @foreach(array_slice($attr->options, 0, 4) as $opt)
                                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold font-mono">
                                                    {{ $opt }}
                                                </span>
                                                @endforeach
                                                @if(count($attr->options) > 4)
                                                <span class="text-[10px] text-apple-subtle">+{{ count($attr->options) - 4 }}</span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Action Buttons: Edit and Delete for Every Product -->
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                                    <button onclick="editProduct({{ json_encode($prod) }})" class="p-1.5 rounded-lg text-slate-500 hover:text-apple-blue hover:bg-blue-50 transition-colors" title="Edit Product">
                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                    <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" data-confirm="Delete product {{ $prod->name }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Product">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        @include('admin.partials.pagination', ['paginator' => $products, 'label' => 'products'])
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-apple-blue flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-[28px]">inventory_2</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-headline font-bold text-base text-apple-text">{{ ($search !== '' || $selectedCategory !== '') ? 'No Matching Products Found' : 'No Products Added Yet' }}</h3>
                <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                    {{ ($search !== '' || $selectedCategory !== '') ? 'Try changing the category filter or search term.' : 'Only upon adding products they will show here grouped under their respective categories.' }}
                </p>
            </div>
            @if($search !== '' || $selectedCategory !== '')
            <a href="{{ route('admin.products', ['per_page' => $perPage]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
                Reset Filters
            </a>
            @else
            <a href="{{ route('admin.sub-categories') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
                <span class="material-symbols-outlined text-[16px]">account_tree</span>
                <span>+ Add Sub-Category to Sync Catalog</span>
            </a>
            @endif
        </div>
    @endif

</div>

<!-- Center Popup Modal: Add / Edit Product (Dropdowns for Category, Sub-category, Attribute, Brand) -->
<div id="productModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-apple-border animate-fadeIn">
        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 id="prodModalTitle" class="font-headline font-bold text-sm text-apple-text">Add New Product</h3>
            <button onclick="closeProductModal()" class="w-7 h-7 rounded-full bg-white flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>

        <form id="productForm" action="{{ route('admin.products.store') }}" method="POST" class="p-5 space-y-4">
            @csrf

            <!-- Field 1: Category Name as Dropdown -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Category Name *</label>
                <select id="prodCategory" name="category_id" required onchange="filterSubCategories(this.value)" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20">
                    <option value="" disabled selected>-- Select Category --</option>
                    @foreach($allCategories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }} (Max: ₹{{ number_format($c->max_price) }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Field 2: Sub-category Name as Dropdown (Values filtered based on category) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Sub-category Name *</label>
                <select id="prodSubCategory" name="sub_category_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20">
                    <option value="" disabled selected>-- Select Sub-category --</option>
                    @foreach($allSubCategories as $sc)
                    <option value="{{ $sc->id }}" data-category="{{ $sc->category_id }}">
                        {{ $sc->name }} (₹{{ number_format($sc->price) }})
                    </option>
                    @endforeach
                </select>
                <span class="text-[10px] text-apple-subtle mt-1 block">Picture and price are automatically inherited from this sub-category.</span>
            </div>

            <!-- Field 3: Attribute Name as Dropdown -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Attribute Name *</label>
                <select id="prodAttribute" name="attribute_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20">
                    <option value="" disabled selected>-- Select Attribute --</option>
                    @foreach($allAttributes as $att)
                    <option value="{{ $att->id }}">{{ $att->name }} ({{ is_array($att->options) ? implode(', ', array_slice($att->options, 0, 3)) : '' }}...)</option>
                    @endforeach
                </select>
            </div>

            <!-- Field 4: Brand Name as Dropdown -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Brand Name *</label>
                <select id="prodBrand" name="brand_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20">
                    <option value="" disabled selected>-- Select Brand --</option>
                    @foreach($allBrands as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeProductModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
                    Save Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const subCategoryOptions = Array.from(document.querySelectorAll('#prodSubCategory option')).filter(o => o.value !== "");

    function filterSubCategories(catId) {
        const subSelect = document.getElementById('prodSubCategory');
        subSelect.innerHTML = '<option value="" disabled selected>-- Select Sub-category --</option>';
        
        subCategoryOptions.forEach(opt => {
            if (opt.getAttribute('data-category') == catId) {
                subSelect.appendChild(opt.cloneNode(true));
            }
        });
    }

    function openProductModal() {
        document.getElementById('prodModalTitle').textContent = 'Add New Product';
        document.getElementById('productForm').action = "{{ route('admin.products.store') }}";
        document.getElementById('prodCategory').selectedIndex = 0;
        document.getElementById('prodSubCategory').selectedIndex = 0;
        document.getElementById('prodAttribute').selectedIndex = 0;
        document.getElementById('prodBrand').selectedIndex = 0;
        document.getElementById('productModal').classList.remove('hidden');
        document.getElementById('productModal').classList.add('flex');
    }

    function editProduct(prod) {
        document.getElementById('prodModalTitle').textContent = 'Edit Product';
        document.getElementById('productForm').action = "/products/" + prod.id + "/update";
        document.getElementById('prodCategory').value = prod.category_id;
        filterSubCategories(prod.category_id);
        document.getElementById('prodSubCategory').value = prod.sub_category_id;
        document.getElementById('prodAttribute').value = prod.attribute_id;
        document.getElementById('prodBrand').value = prod.brand_id;
        document.getElementById('productModal').classList.remove('hidden');
        document.getElementById('productModal').classList.add('flex');
    }

    function closeProductModal() {
        document.getElementById('productModal').classList.add('hidden');
        document.getElementById('productModal').classList.remove('flex');
    }
</script>
@endpush
