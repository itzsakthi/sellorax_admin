@extends('layouts.admin')

@section('title', 'Customer Orders - Operations - Sellorax Console')
@section('page_title', 'Operations / 2nd Hand Orders')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Customer Purchase Orders</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Purchases placed on the Sellorax storefront. Contact customers and manage fulfillment status.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-purple-50 text-purple-700 text-xs font-bold font-headline">
                {{ $orders->total() }} Total Orders
            </span>
        </div>
    </div>

    <!-- Search, Status Filter & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.orders'),
        'placeholder' => 'Search order #, customer, phone, email, product, locality...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
        'filterName' => 'status',
        'filterLabel' => 'Status',
        'filterValue' => $selectedStatus,
        'filterAllLabel' => 'All Statuses',
        'filterOptions' => ['pending' => 'Pending', 'completed' => 'Completed', 'rejected' => 'Rejected'],
    ])

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden">
        @if($orders->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-5">Order # / Date</th>
                        <th class="py-3 px-5">Customer & Mobile</th>
                        <th class="py-3 px-5">Product Details</th>
                        <th class="py-3 px-5">Delivery Location</th>
                        <th class="py-3 px-5">Amount</th>
                        <th class="py-3 px-5 text-right">Order Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($orders as $ord)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <!-- Order # & Date -->
                        <td class="py-4 px-5">
                            <span class="font-mono font-bold text-apple-blue block">#{{ $ord->order_number }}</span>
                            <span class="text-[10px] text-apple-subtle">{{ $ord->created_at ? $ord->created_at->format('d M Y, h:i A') : 'Recently' }}</span>
                        </td>

                        <!-- Customer & Mobile (Essential to communicate) -->
                        <td class="py-4 px-5">
                            <div class="font-bold text-apple-text font-headline">{{ $ord->user_name }}</div>
                            <a href="tel:{{ $ord->phone }}" class="text-[11px] text-apple-blue font-mono hover:underline flex items-center gap-1 mt-0.5">
                                <span class="material-symbols-outlined text-[13px]">call</span>
                                <span>{{ $ord->phone }}</span>
                            </a>
                            <span class="text-[10px] text-apple-subtle block">{{ $ord->email }}</span>
                        </td>

                        <!-- Product Details -->
                        <td class="py-4 px-5">
                            <div class="space-y-1">
                                @forelse($ord->items as $item)
                                <div class="flex items-center gap-2">
                                    @if($item->image)
                                    <img src="{{ $item->image }}" class="w-7 h-7 rounded-lg object-contain bg-slate-50 p-0.5 border border-slate-200 flex-shrink-0" />
                                    @endif
                                    <div>
                                        <span class="font-semibold text-slate-800">{{ $item->product_name }}</span>
                                        <span class="text-[10px] text-apple-subtle block">{{ $item->size_name }} (Qty: {{ $item->quantity }})</span>
                                    </div>
                                </div>
                                @empty
                                <span class="text-slate-700">Refurbished Appliance</span>
                                @endforelse
                            </div>
                        </td>

                        <!-- Delivery Location -->
                        <td class="py-4 px-5 text-slate-700">
                            @include('admin.partials.location-actions', [
                                'address' => $ord->shipping_address ?? null,
                                'locality' => $ord->locality ?? null,
                                'pincode' => $ord->pincode ?? null,
                                'latitude' => $ord->latitude ?? null,
                                'longitude' => $ord->longitude ?? null,
                                'mapLink' => $ord->map_link ?? null,
                            ])
                        </td>

                        <!-- Total Amount -->
                        <td class="py-4 px-5 font-headline font-bold text-apple-text text-sm">
                            ₹{{ number_format($ord->total_amount) }}
                        </td>

                        <!-- Status Dropdown (Default: pending, completed, rejected) -->
                        <td class="py-4 px-5 text-right">
                            <form action="{{ route('admin.orders.status', $ord->id) }}" method="POST" class="inline-block">
                                @csrf
                                <select name="order_status" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-xl border text-xs font-headline font-bold focus:outline-none transition-colors cursor-pointer {{ $ord->order_status === 'completed' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($ord->order_status === 'rejected' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-amber-50 text-amber-800 border-amber-200') }}">
                                    <option value="pending" {{ $ord->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ $ord->order_status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="rejected" {{ $ord->order_status === 'rejected' ? 'selected' : '' }}>Rejected</option>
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
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-[28px]">receipt_long</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-headline font-bold text-base text-apple-text">{{ ($search !== '' || $selectedStatus !== '') ? 'No Matching Orders Found' : 'No Orders Received Yet' }}</h3>
                <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                    {{ ($search !== '' || $selectedStatus !== '') ? 'Try clearing the status filter or search query.' : 'When customers buy 2nd hand products on Sellorax, their purchase requests will appear here with contact details.' }}
                </p>
            </div>
        </div>
        @endif
    </div>

    @include('admin.partials.pagination', ['paginator' => $orders, 'label' => 'orders'])

</div>
@endsection
