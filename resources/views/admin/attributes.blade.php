@extends('layouts.admin')

@section('title', 'Attributes - Sell Products - Sellorax Console')
@section('page_title', 'Sell Products / Attributes')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Appliance Attributes</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Define variant options like Capacity, Screen Size, Tonnage (e.g. 1.0 Ton, 1.5 Ton, 2.0 Ton).</p>
        </div>
        <button onclick="openAttributeModal()" class="px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>+ Add Attribute</span>
        </button>
    </div>

    <!-- Search & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.attributes'),
        'placeholder' => 'Search attribute name or option value...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
    ])

    <!-- Attributes Cards Grid -->
    @if($attributes->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($attributes as $attr)
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs p-5 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-apple-blue flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">tune</span>
                        </div>
                        <h3 class="font-headline font-bold text-sm text-apple-text">{{ $attr->name }}</h3>
                    </div>
                    <span class="text-[10px] text-apple-subtle font-bold px-2 py-0.5 rounded-full bg-slate-100">
                        {{ is_array($attr->options) ? count($attr->options) : 0 }} Options
                    </span>
                </div>

                <!-- Displayed beautifully in that page itself: Option Badges -->
                <div class="pt-2">
                    <span class="text-[10px] uppercase font-bold text-apple-subtle tracking-wider block mb-1.5 font-headline">Configured Options:</span>
                    <div class="flex flex-wrap gap-1.5">
                        @if(is_array($attr->options))
                            @foreach($attr->options as $opt)
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 text-xs font-semibold border border-slate-200/60 font-mono">
                                {{ $opt }}
                            </span>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button onclick="editAttribute({{ json_encode($attr) }})" class="p-1.5 rounded-lg text-slate-500 hover:text-apple-blue hover:bg-blue-50 transition-colors" title="Edit Attribute">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                </button>
                <form action="{{ route('admin.attributes.destroy', $attr->id) }}" method="POST" data-confirm="Delete attribute {{ $attr->name }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Attribute">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @include('admin.partials.pagination', ['paginator' => $attributes, 'label' => 'attributes'])
    @else
    <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-apple-blue flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[28px]">tune</span>
        </div>
        <div class="space-y-1">
            <h3 class="font-headline font-bold text-base text-apple-text">{{ $search !== '' ? 'No Matching Attributes Found' : 'No Attributes Added Yet' }}</h3>
            <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                {{ $search !== '' ? 'Try a different search keyword or reset filters.' : 'Create attributes like Size or Tonnage and add up to 10 options dynamically.' }}
            </p>
        </div>
        <button onclick="openAttributeModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
            <span class="material-symbols-outlined text-[16px]">add</span>
            <span>+ Add Attribute</span>
        </button>
    </div>
    @endif

</div>

<!-- Center Popup Modal: Add / Edit Attribute (2 Mandatory Fields: Name & Options with + Button up to 10) -->
<div id="attributeModal" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-apple-border animate-fadeIn">
        <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 id="attrModalTitle" class="font-headline font-bold text-sm text-apple-text">Add New Attribute</h3>
            <button onclick="closeAttributeModal()" class="w-7 h-7 rounded-full bg-white flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>

        <form id="attributeForm" action="{{ route('admin.attributes.store') }}" method="POST" class="p-5 space-y-4">
            @csrf

            <!-- Field 1: Attribute Name (Mandatory) -->
            <div>
                <label class="block text-[11px] font-bold text-apple-text uppercase mb-1 font-headline">Attribute Name *</label>
                <input type="text" id="attrName" name="name" required placeholder="e.g. Size / Capacity" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20" />
            </div>

            <!-- Field 2: Add Options (Empty field then plus icon, up to 10 options) -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-[11px] font-bold text-apple-text uppercase font-headline">Options (Up to 10) *</label>
                    <button type="button" onclick="addOptionInput()" class="inline-flex items-center gap-1 text-[11px] font-bold text-apple-blue hover:underline">
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                        <span>Add Option</span>
                    </button>
                </div>

                <div id="optionsContainer" class="space-y-2 max-h-56 overflow-y-auto pr-1">
                    <!-- Default 1st option field -->
                    <div class="option-row flex items-center gap-2">
                        <input type="text" name="options[]" required placeholder="Option 1 (e.g. 1.0 Ton / 32 Inch)" class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white" />
                        <button type="button" onclick="addOptionInput()" class="p-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-apple-blue transition-colors flex items-center justify-center" title="Add another option">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeAttributeModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-colors">
                    Save Attribute
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAttributeModal() {
        document.getElementById('attrModalTitle').textContent = 'Add New Attribute';
        document.getElementById('attributeForm').action = "{{ route('admin.attributes.store') }}";
        document.getElementById('attrName').value = '';
        
        // Reset options container to 1 empty field + plus icon
        const container = document.getElementById('optionsContainer');
        container.innerHTML = `
            <div class="option-row flex items-center gap-2">
                <input type="text" name="options[]" required placeholder="Option 1 (e.g. 1.0 Ton / 32 Inch)" class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white" />
                <button type="button" onclick="addOptionInput()" class="p-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-apple-blue transition-colors flex items-center justify-center" title="Add another option">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                </button>
            </div>
        `;
        document.getElementById('attributeModal').classList.remove('hidden');
        document.getElementById('attributeModal').classList.add('flex');
    }

    function addOptionInput(value = '') {
        const container = document.getElementById('optionsContainer');
        const count = container.querySelectorAll('.option-row').length;
        if (count >= 10) {
            alert('Maximum 10 options allowed per attribute.');
            return;
        }

        const div = document.createElement('div');
        div.className = 'option-row flex items-center gap-2 animate-fadeIn';
        div.innerHTML = `
            <input type="text" name="options[]" value="${value}" required placeholder="Option ${count + 1}" class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white" />
            <button type="button" onclick="this.parentElement.remove()" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors flex items-center justify-center" title="Delete this option">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        `;
        container.appendChild(div);
    }

    function editAttribute(attr) {
        document.getElementById('attrModalTitle').textContent = 'Edit Attribute: ' + attr.name;
        document.getElementById('attributeForm').action = "/attributes/" + attr.id + "/update";
        document.getElementById('attrName').value = attr.name;

        const container = document.getElementById('optionsContainer');
        container.innerHTML = '';
        if (Array.isArray(attr.options) && attr.options.length > 0) {
            attr.options.forEach((opt, idx) => {
                const div = document.createElement('div');
                div.className = 'option-row flex items-center gap-2';
                div.innerHTML = `
                    <input type="text" name="options[]" value="${opt}" required placeholder="Option ${idx + 1}" class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold focus:outline-none focus:bg-white" />
                    ${idx === 0 ? `
                        <button type="button" onclick="addOptionInput()" class="p-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-apple-blue transition-colors flex items-center justify-center" title="Add another option">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                        </button>
                    ` : `
                        <button type="button" onclick="this.parentElement.remove()" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors flex items-center justify-center" title="Delete this option">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    `}
                `;
                container.appendChild(div);
            });
        } else {
            addOptionInput();
        }

        document.getElementById('attributeModal').classList.remove('hidden');
        document.getElementById('attributeModal').classList.add('flex');
    }

    function closeAttributeModal() {
        document.getElementById('attributeModal').classList.add('hidden');
        document.getElementById('attributeModal').classList.remove('flex');
    }
</script>
@endpush
