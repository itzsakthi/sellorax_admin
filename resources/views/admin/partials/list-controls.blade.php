@php
    $search = $search ?? '';
    $perPage = (int) ($perPage ?? request()->query('per_page', 10));
    $filterName = $filterName ?? null;
    $filterValue = $filterValue ?? '';
    $filterOptions = $filterOptions ?? [];
    $filterAllLabel = $filterAllLabel ?? 'All';
    $hasActive = ($search !== '' || ($filterName && $filterValue !== ''));
@endphp

<form method="GET" action="{{ $action }}" class="bg-white p-4 rounded-2xl border border-apple-border shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <input type="hidden" name="per_page" value="{{ $perPage }}" />

    <!-- Search Input -->
    <div class="relative flex-1 min-w-0">
        <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
        <input type="text"
               name="search"
               value="{{ $search }}"
               placeholder="{{ $placeholder ?? 'Search...' }}"
               class="w-full pl-9 pr-9 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-medium text-apple-text focus:outline-none focus:bg-white focus:ring-2 focus:ring-apple-blue/20" />
        @if($search !== '')
        <a href="{{ $action . '?' . http_build_query(array_filter([$filterName => $filterValue !== '' ? $filterValue : null, 'per_page' => $perPage])) }}"
           title="Clear search"
           class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </a>
        @endif
    </div>

    <!-- Filter & Submit (Per-page selector sits at bottom pagination bar) -->
    <div class="flex flex-wrap items-center justify-between lg:justify-end gap-2.5">
        @if($filterName && count($filterOptions) > 0)
        <div class="flex items-center gap-1.5">
            @if(!empty($filterLabel))
            <label class="text-[11px] font-bold text-apple-subtle font-headline whitespace-nowrap">{{ $filterLabel }}:</label>
            @endif
            <select name="{{ $filterName }}" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 border border-apple-border text-xs font-semibold text-apple-text focus:outline-none focus:ring-2 focus:ring-apple-blue/20">
                <option value="">{{ $filterAllLabel }}</option>
                @foreach($filterOptions as $optVal => $optLabel)
                    <option value="{{ $optVal }}" {{ (string) $filterValue === (string) $optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                @endforeach
            </select>
        </div>
        @endif

        <button type="submit" class="px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs">
            Search
        </button>

        @if($hasActive)
        <a href="{{ $action . '?' . http_build_query(['per_page' => $perPage]) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-headline font-bold text-xs transition-colors">
            Reset
        </a>
        @endif
    </div>
</form>
