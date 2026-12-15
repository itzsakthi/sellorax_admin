@extends('layouts.admin')

@section('title', 'Categories - Sell Products - Sellorax Console')
@section('page_title', 'Sell Products / Categories')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Appliance Categories</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Top-level appliance classifications (e.g. Television, Air Conditioner, Refrigerator).</p>
        </div>
        <button onclick="openCategoryModal()" class="px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>+ Add Category</span>
        </button>
    </div>

    <!-- Search & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.categories'),
        'placeholder' => 'Search category name or attribute...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
    ])

    <!-- Categories Grid -->
    @if($categories->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($categories as $cat)
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="relative bg-slate-50 h-44 flex items-center justify-center p-4 border-b border-slate-100">
                <img src="{{ $cat->image }}" alt="{{ $cat->name }}" class="max-h-36 w-auto object-contain" />
                <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-white/90 text-slate-700 text-[10px] font-bold shadow-xs">
                    Max: ₹{{ number_format($cat->max_price) }}
                </span>
            </div>
            <div class="p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-headline font-bold text-sm text-apple-text">{{ $cat->name }}</h3>
                        <div class="text-[11px] text-apple-subtle mt-0.5">
                            {{ $cat->sub_categories_count ?? 0 }} Sub-Categories • {{ $cat->products_count ?? 0 }} Products
                        </div>
                    </div>
                    @if($cat->attribute)
                    <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-apple-blue text-[10px] font-bold font-headline border border-blue-100 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">tune</span>
                        {{ $cat->attribute->name }}
                    </span>
                    @endif
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button onclick="editCategory({{ json_encode($cat) }})" class="p-1.5 rounded-lg text-slate-500 hover:text-apple-blue hover:bg-blue-50 transition-colors" title="Edit Category">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" data-confirm="Delete category {{ $cat->name }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Category">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @include('admin.partials.pagination', ['paginator' => $categories, 'label' => 'categories'])
    @else
    <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-apple-blue flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[28px]">category</span>
        </div>
        <div class="space-y-1">
            <h3 class="font-headline font-bold text-base text-apple-text">{{ $search !== '' ? 'No Matching Categories Found' : 'No Categories Added Yet' }}</h3>
            <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                {{ $search !== '' ? 'Try a different search term or reset filters.' : 'Create your first appliance category with name, picture, and max scrap valuation price.' }}
            </p>
        </div>
        <button onclick="openCategoryModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
            <span class="material-symbols-outlined text-[16px]">add</span>
            <span>+ Add Category</span>
        </button>
    </div>
    @endif

</div>

<!-- Center Popup Modal: Add / Edit Category (3 Mandatory Fields: Name, Picture, Max Price) -->
<div id="categoryModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-apple-border animate-fadeIn">
        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 id="catModalTitle" class="font-headline font-bold text-sm text-apple-text">Add New Category</h3>
            <button onclick="closeCategoryModal()" class="w-7 h-7 rounded-full bg-white flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>

        <form id="categoryForm" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf

            <!-- Field 1: Category Name (Mandatory) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Category Name *</label>
                <input type="text" id="catName" name="name" required placeholder="e.g. Air Conditioner" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20" />
            </div>

            <!-- Field: Mandatory Attribute Dropdown (with alert if no attributes exist) -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-[11px] font-bold text-apple-text uppercase font-headline">Appliance Attribute *</label>
                    <a href="{{ route('admin.attributes') }}" class="text-[10px] text-apple-blue font-bold hover:underline">+ New Attribute</a>
                </div>
                @if(isset($attributes) && count($attributes) > 0)
                    <select id="catAttributeId" name="attribute_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20">
                        <option value="" disabled selected>Select mandatory attribute (e.g. Capacity, Screen Size)</option>
                        @foreach($attributes as $attr)
                            <option value="{{ $attr->id }}">{{ $attr->name }} ({{ count($attr->options ?? []) }} options)</option>
                        @endforeach
                    </select>
                @else
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                        ⚠️ No attributes exist yet. Please <a href="{{ route('admin.attributes') }}" class="font-bold underline text-amber-950">create an Attribute first</a> before adding a Category.
                    </div>
                @endif
            </div>

            <!-- Field 2: Add Picture (Mandatory, Device upload or URL) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Category Picture *</label>
                <div class="space-y-2">
                    <input type="file" id="catPicture" name="picture" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-apple-blue hover:file:bg-blue-100" />
                    <input type="url" id="catImageUrl" name="image_url" placeholder="Or paste image URL (https://...)" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs focus:outline-none focus:bg-white" />
                </div>
            </div>

            <!-- Field 3: Max Price in Numbers (Mandatory) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Max Price (₹) *</label>
                <input type="number" id="catMaxPrice" name="max_price" step="0.01" required placeholder="e.g. 18000" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20 font-mono" />
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
                    Save Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openCategoryModal() {
        @if(isset($attributes) && count($attributes) === 0)
            alert('Please create at least one Attribute (with options) before creating a Category!');
            window.location.href = "{{ route('admin.attributes') }}";
            return;
        @endif
        document.getElementById('catModalTitle').textContent = 'Add New Category';
        document.getElementById('categoryForm').action = "{{ route('admin.categories.store') }}";
        document.getElementById('catName').value = '';
        if (document.getElementById('catAttributeId')) document.getElementById('catAttributeId').value = '';
        document.getElementById('catMaxPrice').value = '';
        document.getElementById('catImageUrl').value = '';
        document.getElementById('categoryModal').classList.remove('hidden');
        document.getElementById('categoryModal').classList.add('flex');
    }

    function editCategory(cat) {
        document.getElementById('catModalTitle').textContent = 'Edit Category: ' + cat.name;
        document.getElementById('categoryForm').action = "/categories/" + cat.id + "/update";
        document.getElementById('catName').value = cat.name;
        if (document.getElementById('catAttributeId')) document.getElementById('catAttributeId').value = cat.attribute_id || '';
        document.getElementById('catMaxPrice').value = cat.max_price;
        document.getElementById('catImageUrl').value = cat.image || '';
        document.getElementById('categoryModal').classList.remove('hidden');
        document.getElementById('categoryModal').classList.add('flex');
    }

    function closeCategoryModal() {
        document.getElementById('categoryModal').classList.add('hidden');
        document.getElementById('categoryModal').classList.remove('flex');
    }
</script>
@endpush
