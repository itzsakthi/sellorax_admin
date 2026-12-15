@php
    $addr = trim((string) ($address ?? ''));
    $loc = trim((string) ($locality ?? ''));
    $pin = trim((string) ($pincode ?? ''));
    $lat = $latitude ?? null;
    $lng = $longitude ?? null;
    $rawMapLink = trim((string) ($mapLink ?? ''));
    $resolvedMapUrl = $rawMapLink !== ''
        ? $rawMapLink
        : (($lat && $lng) ? "https://www.google.com/maps?q={$lat},{$lng}" : null);

    $fullAddressParts = array_filter([$addr, $loc ? ($loc . ($pin ? " - {$pin}" : '')) : ($pin ? "Chennai - {$pin}" : '')]);
    $copyAddressText = implode(', ', $fullAddressParts);
@endphp

<div class="space-y-1.5 max-w-[260px]">
    @if($addr !== '')
        <div class="text-slate-800 font-medium leading-snug break-words">{{ $addr }}</div>
    @endif
    @if($loc !== '' || $pin !== '')
        <div class="text-[10px] text-apple-subtle font-medium">
            {{ $loc ?: 'Chennai' }}{{ $pin ? " ({$pin})" : '' }}
        </div>
    @endif
    @if($addr === '' && $loc === '' && $pin === '')
        <span class="text-[11px] text-slate-400 italic">Address not provided</span>
    @endif

    @if($resolvedMapUrl || $copyAddressText !== '')
    <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
        @if($resolvedMapUrl)
        <a href="{{ $resolvedMapUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 text-[10px] font-headline font-bold transition-colors whitespace-nowrap">
            <span class="material-symbols-outlined text-[13px]">location_on</span>
            <span>View Map</span>
        </a>
        <button type="button" onclick='copyLocationValue(this, @json($resolvedMapUrl))' class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-blue-50 hover:bg-apple-blue text-apple-blue hover:text-white border border-blue-200 text-[10px] font-headline font-bold transition-colors whitespace-nowrap">
            <span class="material-symbols-outlined text-[13px]">content_copy</span>
            <span class="copy-label">Copy Link</span>
        </button>
        @elseif($copyAddressText !== '')
        <button type="button" onclick='copyLocationValue(this, @json($copyAddressText))' class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 text-[10px] font-headline font-bold transition-colors whitespace-nowrap">
            <span class="material-symbols-outlined text-[13px]">content_copy</span>
            <span class="copy-label">Copy Address</span>
        </button>
        @endif
    </div>
    @endif
</div>
