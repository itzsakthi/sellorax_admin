@extends('layouts.admin')

@section('title', 'Scrap Sell Requests - Sellorax Console')
@section('page_title', 'Scrap Sell Requests')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Scrap Sell Requests</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Live customer appliance trade-in submissions received across Chennai.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-xs font-bold text-slate-700 font-headline">
                {{ $requests->total() }} Requests
            </span>
        </div>
    </div>

    <!-- Search, Status Filter & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.request-view'),
        'placeholder' => 'Search customer, mobile, product, brand, size...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
        'filterName' => 'status',
        'filterLabel' => 'Status',
        'filterValue' => $selectedStatus,
        'filterAllLabel' => 'All Statuses',
        'filterOptions' => [
            'Pending' => 'Pending',
            'Inspection Scheduled' => 'Scheduled',
            'Pickup Completed' => 'Picked Up',
            'Paid via UPI' => 'Paid',
            'Cancelled' => 'Cancelled',
        ],
    ])

    <!-- Main Table Card: Strictly User Name, Mobile, Product, Size, Brand -->
    <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden">
        @if($requests->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-5">User Name</th>
                        <th class="py-3 px-5">Mobile</th>
                        <th class="py-3 px-5">Address & Location</th>
                        <th class="py-3 px-5">Product</th>
                        <th class="py-3 px-5">Size</th>
                        <th class="py-3 px-5">Brand</th>
                        <th class="py-3 px-5">Date & Time</th>
                        <th class="py-3 px-5 text-right">Quote</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($requests as $req)
                    @php
                        $uName = $req->user_name ?? $req['user_name'] ?? 'Customer';
                        $uMobile = $req->mobile ?? $req['mobile'] ?? 'N/A';
                        $pName = $req->product_name ?? $req['product'] ?? 'Appliance';
                        $pSize = $req->size ?? $req['size'] ?? 'Standard';
                        $pBrand = $req->brand ?? $req['brand'] ?? 'OEM';
                        $quote = $req->quote_amount ?? $req['quote'] ?? 0;
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <!-- 1. User Name -->
                        <td class="py-3.5 px-5 font-bold text-apple-text font-headline">
                            {{ $uName }}
                        </td>

                        <!-- 2. Mobile -->
                        <td class="py-3.5 px-5 font-mono text-slate-700">
                            {{ $uMobile }}
                        </td>

                        <!-- Address & Exact Location -->
                        <td class="py-3.5 px-5">
                            @include('admin.partials.location-actions', [
                                'address' => $req->address ?? null,
                                'locality' => $req->locality ?? null,
                                'pincode' => $req->pincode ?? null,
                                'latitude' => $req->latitude ?? null,
                                'longitude' => $req->longitude ?? null,
                                'mapLink' => $req->map_link ?? null,
                            ])
                        </td>

                        <!-- 3. Product -->
                        <td class="py-3.5 px-5 font-semibold text-slate-800">
                            {{ $pName }}
                        </td>

                        <!-- 4. Size -->
                        <td class="py-3.5 px-5">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">
                                {{ $pSize }}
                            </span>
                        </td>

                        <!-- 5. Brand -->
                        <td class="py-3.5 px-5">
                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 font-bold text-[11px]">
                                {{ $pBrand }}
                            </span>
                        </td>

                        <!-- 6. Date & Time -->
                        <td class="py-3.5 px-5 font-mono text-[11px] text-slate-600 whitespace-nowrap">
                            {{ $req->created_at ? $req->created_at->format('d M Y, h:i A') : 'Recent' }}
                        </td>

                        <!-- Quote & Status -->
                        <td class="py-3.5 px-5 text-right space-y-1">
                            <div class="font-headline font-bold text-primary">₹{{ number_format($quote) }}</div>
                            <form action="{{ route('admin.scrap.status', $req->id) }}" method="POST" class="inline-block">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="px-2 py-0.5 rounded-lg border text-[10px] font-bold focus:outline-none transition-colors cursor-pointer bg-slate-50 text-slate-700 border-slate-200">
                                    <option value="Pending" {{ ($req->status ?? 'Pending') === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Inspection Scheduled" {{ ($req->status ?? '') === 'Inspection Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="Pickup Completed" {{ ($req->status ?? '') === 'Pickup Completed' ? 'selected' : '' }}>Picked Up</option>
                                    <option value="Paid via UPI" {{ ($req->status ?? '') === 'Paid via UPI' ? 'selected' : '' }}>Paid</option>
                                    <option value="Cancelled" {{ ($req->status ?? '') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-12 text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-[28px]">recycling</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-headline font-bold text-base text-apple-text">{{ ($search !== '' || $selectedStatus !== '') ? 'No Matching Scrap Requests' : 'No Scrap Requests Found' }}</h3>
                <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                    {{ ($search !== '' || $selectedStatus !== '') ? 'Try clearing the status filter or search query.' : 'No customers have submitted scrap valuation requests yet. They will appear here when submitted.' }}
                </p>
            </div>
        </div>
        @endif
    </div>

    @include('admin.partials.pagination', ['paginator' => $requests, 'label' => 'scrap requests'])

</div>
@endsection
