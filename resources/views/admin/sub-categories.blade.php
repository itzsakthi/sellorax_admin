@extends('layouts.admin')

@section('title', 'Sub-Categories - Sell Products - Sellorax Console')
@section('page_title', 'Sell Products / Sub-Categories')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Appliance Sub-Categories</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Define appliance variants (e.g. Split AC, Window AC, Double Door Fridge) with fixed price.</p>
        </div>
        <button onclick="openSubCategoryModal()" class="px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>+ Add Sub-Category</span>
        </button>
    </div>

    <!-- Search, Category Filter & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.sub-categories'),
        'placeholder' => 'Search sub-category or parent category...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
        'filterName' => 'category_id',
        'filterLabel' => 'Category',
        'filterValue' => $selectedCategory,
        'filterAllLabel' => 'All Categories',
        'filterOptions' => $categories->pluck('name', 'id')->toArray(),
    ])

    <!-- Sub-Categories Grid -->
    @if($subCategories->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($subCategories as $sub)
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="relative bg-slate-50 h-44 flex items-center justify-center p-4 border-b border-slate-100">
                <img src="{{ $sub->image }}" alt="{{ $sub->name }}" class="max-h-36 w-auto object-contain" />
                <span class="absolute top-3 left-3 px-2 py-0.5 rounded-full bg-apple-blue text-white text-[10px] font-bold shadow-xs">
                    {{ $sub->category?->name ?? 'General' }}
                </span>
                <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[11px] font-bold shadow-xs font-mono">
                    ₹{{ number_format($sub->price) }}
                </span>
            </div>
            <div class="p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-headline font-bold text-sm text-apple-text">{{ $sub->name }}</h3>
                        <div class="text-[11px] text-apple-subtle mt-0.5">
                            Under {{ $sub->category?->name }} • Base Price: ₹{{ number_format($sub->price) }}
                        </div>
                    </div>
                </div>

                <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button onclick="editSubCategory({{ json_encode($sub) }})" class="p-1.5 rounded-lg text-slate-500 hover:text-apple-blue hover:bg-blue-50 transition-colors" title="Edit Sub-Category">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>
                    <form action="{{ route('admin.sub-categories.destroy', $sub->id) }}" method="POST" data-confirm="Delete sub-category {{ $sub->name }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Sub-Category">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @include('admin.partials.pagination', ['paginator' => $subCategories, 'label' => 'sub-categories'])
    @else
    <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-apple-blue flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[28px]">account_tree</span>
        </div>
        <div class="space-y-1">
            <h3 class="font-headline font-bold text-base text-apple-text">{{ ($search !== '' || $selectedCategory !== '') ? 'No Matching Sub-Categories Found' : 'No Sub-Categories Added Yet' }}</h3>
            <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                {{ ($search !== '' || $selectedCategory !== '') ? 'Try changing the category filter or search term.' : 'Add sub-categories like Split AC or Single Door Refrigerator with pictures and prices.' }}
            </p>
        </div>
        <button onclick="openSubCategoryModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
            <span class="material-symbols-outlined text-[16px]">add</span>
            <span>+ Add Sub-Category</span>
        </button>
    </div>
    @endif

</div>

<!-- Center Popup Modal: Add / Edit Sub-Category (3 Mandatory Fields: Name, Picture, Price + Category) -->
<div id="subCategoryModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-apple-border animate-fadeIn">
        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 id="subCatModalTitle" class="font-headline font-bold text-sm text-apple-text">Add New Sub-Category</h3>
            <button onclick="closeSubCategoryModal()" class="w-7 h-7 rounded-full bg-white flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>

        <form id="subCategoryForm" action="{{ route('admin.sub-categories.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf

            <!-- Parent Category -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Parent Category *</label>
                <select id="subCategoryId" name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20">
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Field 1: Sub-Category Name (Mandatory) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Sub-Category Name *</label>
                <input type="text" id="subName" name="name" required placeholder="e.g. Split Air Conditioner" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20" />
            </div>

            <!-- Field 2: Add Picture (Mandatory, Device upload or URL) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Sub-Category Picture *</label>
                <div class="space-y-2">
                    <input type="file" id="subPicture" name="picture" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-apple-blue hover:file:bg-blue-100" />
                    <input type="url" id="subImageUrl" name="image_url" placeholder="Or paste image URL (https://...)" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs focus:outline-none focus:bg-white" />
                </div>
            </div>

            <!-- Field 3: Price in Numbers (Mandatory) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Price (₹) *</label>
                <input type="number" id="subPrice" name="price" step="0.01" required placeholder="e.g. 7500" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20 font-mono" />
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeSubCategoryModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
                    Save Sub-Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openSubCategoryModal() {
        document.getElementById('subCatModalTitle').textContent = 'Add New Sub-Category';
        document.getElementById('subCategoryForm').action = "{{ route('admin.sub-categories.store') }}";
        document.getElementById('subName').value = '';
        document.getElementById('subPrice').value = '';
        document.getElementById('subImageUrl').value = '';
        document.getElementById('subCategoryModal').classList.remove('hidden');
        document.getElementById('subCategoryModal').classList.add('flex');
    }

    function editSubCategory(sub) {
        document.getElementById('subCatModalTitle').textContent = 'Edit Sub-Category: ' + sub.name;
        document.getElementById('subCategoryForm').action = "/sub-categories/" + sub.id + "/update";
        document.getElementById('subCategoryId').value = sub.category_id;
        document.getElementById('subName').value = sub.name;
        document.getElementById('subPrice').value = sub.price;
        document.getElementById('subImageUrl').value = sub.image || '';
        document.getElementById('subCategoryModal').classList.remove('hidden');
        document.getElementById('subCategoryModal').classList.add('flex');
    }

    function closeSubCategoryModal() {
        document.getElementById('subCategoryModal').classList.add('hidden');
        document.getElementById('subCategoryModal').classList.remove('flex');
    }
</script>
@endpush
