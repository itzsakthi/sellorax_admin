@if(isset($paginator) && $paginator->total() > 0)
@php
    $currentPerPage = (int) ($perPage ?? request()->query('per_page', $paginator->perPage() ?: 10));
    $options = $perPageOptions ?? [5, 10, 25, 50];
    $preservedParams = request()->except(['page', 'per_page']);
@endphp
<div class="bg-white px-4 sm:px-6 py-4 rounded-2xl border border-apple-border shadow-xs grid grid-cols-1 md:grid-cols-3 items-center gap-4">
    <!-- Left: Entry Summary -->
    <div class="text-xs text-apple-subtle font-medium text-center md:text-left order-2 md:order-1">
        Showing <strong class="text-apple-text font-bold">{{ $paginator->firstItem() }}</strong> to <strong class="text-apple-text font-bold">{{ $paginator->lastItem() }}</strong> of <strong class="text-apple-text font-bold">{{ $paginator->total() }}</strong> {{ $label ?? 'entries' }}
    </div>

    <!-- Center: Modern Clean Page Buttons -->
    <div class="flex justify-center order-1 md:order-2">
        @if($paginator->hasPages())
            {{ $paginator->onEachSide(1)->links('admin.partials.tailwind-pagination') }}
        @else
            <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-2">
                <span aria-disabled="true" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 text-slate-300 border border-slate-200/80 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </span>
                <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-apple-blue text-white text-sm font-headline font-bold shadow-[0_6px_16px_rgba(0,113,227,0.28)]">1</span>
                <span aria-disabled="true" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 text-slate-300 border border-slate-200/80 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </span>
            </nav>
        @endif
    </div>

    <!-- Right: Bottom Per-Page Selector (5, 10, 25, 50) -->
    <form method="GET" action="{{ url()->current() }}" class="flex items-center justify-center md:justify-end gap-2 order-3">
        @foreach($preservedParams as $key => $val)
            @if(is_array($val))
                @foreach($val as $item)
                    <input type="hidden" name="{{ $key }}[]" value="{{ $item }}" />
                @endforeach
            @elseif($val !== null && $val !== '')
                <input type="hidden" name="{{ $key }}" value="{{ $val }}" />
            @endif
        @endforeach
        <label for="adminBottomPerPage" class="text-xs text-apple-subtle font-medium whitespace-nowrap">Per page:</label>
        <select id="adminBottomPerPage" name="per_page" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-white border border-apple-border text-xs font-headline font-bold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/20 cursor-pointer transition-colors">
            @foreach($options as $opt)
                <option value="{{ $opt }}" {{ $currentPerPage === (int) $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select>
    </form>
</div>
@endif
