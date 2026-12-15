@extends('layouts.admin')

@section('title', 'Brands - Sell Products - Sellorax Console')
@section('page_title', 'Sell Products / Brands')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Appliance Brands</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Manage certified manufacturers (e.g. Sony, Voltas, Samsung, LG, Daikin, Whirlpool).</p>
        </div>
        <button onclick="openBrandModal()" class="px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>+ Add Brand</span>
        </button>
    </div>

    <!-- Search & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.brands'),
        'placeholder' => 'Search brand name...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
    ])

    <!-- Brands Grid -->
    @if($brands->count() > 0)
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($brands as $brand)
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs p-4 flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-700 font-headline font-bold text-sm">
                    {{ strtoupper(substr($brand->name, 0, 2)) }}
                </div>
                <div>
                    <h3 class="font-headline font-bold text-xs text-apple-text">{{ $brand->name }}</h3>
                    <span class="text-[10px] text-apple-subtle">{{ $brand->products_count ?? 0 }} products</span>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button onclick="editBrand({{ json_encode($brand) }})" class="p-1 text-slate-400 hover:text-apple-blue transition-colors" title="Edit Brand">
                    <span class="material-symbols-outlined text-[16px]">edit</span>
                </button>
                <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" data-confirm="Delete brand {{ $brand->name }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition-colors" title="Delete Brand">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @include('admin.partials.pagination', ['paginator' => $brands, 'label' => 'brands'])
    @else
    <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-apple-blue flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[28px]">branding_watermark</span>
        </div>
        <div class="space-y-1">
            <h3 class="font-headline font-bold text-base text-apple-text">{{ $search !== '' ? 'No Matching Brands Found' : 'No Brands Added Yet' }}</h3>
            <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                {{ $search !== '' ? 'Try a different search keyword or reset filters.' : 'Add brands like Sony, LG, Samsung, or Voltas to assign to products.' }}
            </p>
        </div>
        <button onclick="openBrandModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
            <span class="material-symbols-outlined text-[16px]">add</span>
            <span>+ Add Brand</span>
        </button>
    </div>
    @endif

</div>

<!-- Center Popup Modal: Add / Edit Brand (1 Mandatory Field: Brand Name) -->
<div id="brandModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden border border-apple-border animate-fadeIn">
        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 id="brandModalTitle" class="font-headline font-bold text-sm text-apple-text">Add New Brand</h3>
            <button onclick="closeBrandModal()" class="w-7 h-7 rounded-full bg-white flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>

        <form id="brandForm" action="{{ route('admin.brands.store') }}" method="POST" class="p-5 space-y-4">
            @csrf

            <!-- Field: Brand Name (1 Mandatory Field) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Brand Name *</label>
                <input type="text" id="brandName" name="name" required placeholder="e.g. Sony, Voltas, Samsung, LG" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20" />
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeBrandModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
                    Save Brand
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openBrandModal() {
        document.getElementById('brandModalTitle').textContent = 'Add New Brand';
        document.getElementById('brandForm').action = "{{ route('admin.brands.store') }}";
        document.getElementById('brandName').value = '';
        document.getElementById('brandModal').classList.remove('hidden');
        document.getElementById('brandModal').classList.add('flex');
    }

    function editBrand(b) {
        document.getElementById('brandModalTitle').textContent = 'Edit Brand: ' + b.name;
        document.getElementById('brandForm').action = "/brands/" + b.id + "/update";
        document.getElementById('brandName').value = b.name;
        document.getElementById('brandModal').classList.remove('hidden');
        document.getElementById('brandModal').classList.add('flex');
    }

    function closeBrandModal() {
        document.getElementById('brandModal').classList.add('hidden');
        document.getElementById('brandModal').classList.remove('flex');
    }
</script>
@endpush
