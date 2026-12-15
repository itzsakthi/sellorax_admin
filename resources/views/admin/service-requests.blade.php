@extends('layouts.admin')

@section('title', 'Service Requests - Sellorax Admin')
@section('page_title', 'Operations / Service Requests')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Appliance Service & Repair Bookings</h2>
                <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold uppercase tracking-wider">Chennai Doorstep</span>
            </div>
            <p class="text-xs text-apple-subtle mt-0.5">Manage customer repair requests, technician dispatches, issue pricing, and status updates.</p>
        </div>
        <div class="text-xs text-apple-subtle font-semibold font-headline">
            Total Bookings: <span class="text-apple-text font-bold">{{ $requests->total() }}</span>
        </div>
    </div>

    <!-- Search, Status Filter & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.service-requests'),
        'placeholder' => 'Search booking ID, customer, mobile, appliance, issue, technician...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
        'filterName' => 'status',
        'filterLabel' => 'Status',
        'filterValue' => $selectedStatus,
        'filterAllLabel' => 'All Statuses',
        'filterOptions' => [
            'Scheduled' => 'Scheduled',
            'In Progress' => 'In Progress',
            'Completed & Verified' => 'Completed & Verified',
            'Cancelled' => 'Cancelled',
        ],
    ])

    <!-- Service Requests Table -->
    <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden">
        @if($requests->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-5">Booking ID</th>
                        <th class="py-3 px-5">Customer & Mobile</th>
                        <th class="py-3 px-5">Address & Location</th>
                        <th class="py-3 px-5">Appliance</th>
                        <th class="py-3 px-5">Reported Issue</th>
                        <th class="py-3 px-5">Chennai Slot</th>
                        <th class="py-3 px-5 text-right">Estimate</th>
                        <th class="py-3 px-5 text-center">Status</th>
                        <th class="py-3 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($requests as $srv)
                    @php
                        $bid = $srv->booking_number ?? $srv['id'] ?? ('SRV-' . $srv->id);
                        $cName = $srv->customer_name ?? $srv['customer_name'] ?? 'Customer';
                        $mobile = $srv->mobile ?? $srv['mobile'] ?? 'N/A';
                        $appliance = $srv->appliance ?? $srv['appliance'] ?? 'Appliance';
                        $issue = $srv->issue ?? $srv['issue'] ?? 'Service inspection';
                        $slot = $srv->slot ?? $srv['slot'] ?? 'Scheduled Slot';
                        $status = $srv->status ?? $srv['status'] ?? 'Scheduled';
                        $amount = (float) ($srv->estimated_amount ?? $srv->inspection_fee ?? 199);
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 font-mono font-bold text-apple-blue">
                            {{ $bid }}
                            <div class="text-[10px] text-slate-400 font-normal font-sans">
                                {{ $srv->created_at ? $srv->created_at->format('d M, h:i A') : '' }}
                            </div>
                        </td>

                        <td class="py-3.5 px-5 font-bold text-apple-text font-headline">
                            <div>{{ $cName }}</div>
                            <span class="font-mono text-[11px] text-apple-subtle font-normal">{{ $mobile }}</span>
                        </td>

                        <td class="py-3.5 px-5">
                            @include('admin.partials.location-actions', [
                                'address' => $srv->address ?? null,
                                'locality' => $srv->locality ?? null,
                                'pincode' => $srv->pincode ?? null,
                                'latitude' => $srv->latitude ?? null,
                                'longitude' => $srv->longitude ?? null,
                                'mapLink' => $srv->map_link ?? null,
                            ])
                        </td>

                        <td class="py-3.5 px-5 font-semibold text-slate-800">
                            {{ $appliance }}
                        </td>

                        <td class="py-3.5 px-5 text-slate-600 max-w-xs">
                            <span class="line-clamp-2">{{ $issue }}</span>
                        </td>

                        <td class="py-3.5 px-5">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-semibold whitespace-nowrap">
                                {{ $slot }}
                            </span>
                        </td>

                        <td class="py-3.5 px-5 text-right font-headline font-bold text-emerald-700 whitespace-nowrap">
                            ₹{{ number_format($amount, 2) }}
                        </td>

                        <td class="py-3.5 px-5 text-center">
                            <form action="{{ route('admin.service.status', $srv->id ?? $bid) }}" method="POST" class="inline-block">
                                @csrf
                                <select name="status" data-prev="{{ $status }}" onchange="openStatusConfirm(this)" class="px-2 py-1 rounded-xl border text-[11px] font-bold focus:outline-none transition-colors cursor-pointer {{ $status === 'Completed & Verified' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($status === 'Cancelled' ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-blue-50 text-blue-800 border-blue-200') }}">
                                    <option value="Scheduled" {{ $status === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="In Progress" {{ $status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed & Verified" {{ $status === 'Completed & Verified' ? 'selected' : '' }}>Completed & Verified</option>
                                    <option value="Cancelled" {{ $status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>

                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" onclick="editServiceModal({{ json_encode($srv) }})" class="p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Edit Service Request">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <form action="{{ route('admin.service.destroy', $srv->id) }}" method="POST" data-confirm="Are you sure you want to delete service booking {{ $bid }}?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete Booking">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-12 text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-apple-blue flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-[28px]">build</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-headline font-bold text-base text-apple-text">{{ ($search !== '' || $selectedStatus !== '') ? 'No Matching Service Requests' : 'No Service Requests' }}</h3>
                <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                    {{ ($search !== '' || $selectedStatus !== '') ? 'Try clearing the status filter or search query.' : 'When customers book appliance repairs or servicing in Chennai, they will show up here.' }}
                </p>
            </div>
        </div>
        @endif
    </div>

    @include('admin.partials.pagination', ['paginator' => $requests, 'label' => 'service bookings'])

</div>

<!-- EDIT SERVICE REQUEST MODAL -->
<div id="editServiceModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-apple-border space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-apple-border">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-apple-blue text-[22px]">edit_note</span>
                <h3 class="font-headline font-bold text-base text-apple-text">Edit Service Booking</h3>
            </div>
            <button onclick="closeServiceModal()" class="p-1 text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="editServiceForm" method="POST" class="space-y-4 text-xs font-headline">
            @csrf

            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Customer Name *</label>
                <input type="text" id="srv_customer_name" name="customer_name" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-apple-blue/20 focus:border-apple-blue" />
            </div>

            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Mobile Number *</label>
                <input type="text" id="srv_mobile" name="mobile" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
            </div>

            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Appliance Name *</label>
                <input type="text" id="srv_appliance" name="appliance" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
            </div>

            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Reported Issue *</label>
                <textarea id="srv_issue" name="issue" rows="2" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none"></textarea>
            </div>

            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Service Address</label>
                <textarea id="srv_address" name="address" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Preferred Slot</label>
                    <input type="text" id="srv_slot" name="slot" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Estimated Price (₹)</label>
                    <input type="number" step="0.01" id="srv_estimated_amount" name="estimated_amount" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                    <p id="srv_price_locked_hint" class="hidden text-[10px] text-rose-600 font-semibold">Price is locked for Completed & Verified / Cancelled bookings.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Technician</label>
                    <input type="text" id="srv_technician" name="technician" placeholder="Assigned Tech Name" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700">Status</label>
                    <select id="srv_status" name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none">
                        <option value="Scheduled">Scheduled</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed & Verified">Completed & Verified</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-apple-border">
                <button type="button" onclick="closeServiceModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition-all">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-bold transition-all shadow-xs">
                    Update Service Booking
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editServiceModal(item) {
        const form = document.getElementById('editServiceForm');
        const targetId = item.id || item.booking_number;
        form.action = `/service-requests/${targetId}/update`;
        document.getElementById('srv_customer_name').value = item.customer_name || '';
        document.getElementById('srv_mobile').value = item.mobile || '';
        document.getElementById('srv_appliance').value = item.appliance || '';
        document.getElementById('srv_issue').value = item.issue || '';
        document.getElementById('srv_address').value = item.address || '';
        document.getElementById('srv_slot').value = item.slot || '';
        const priceEl = document.getElementById('srv_estimated_amount');
        const lockHint = document.getElementById('srv_price_locked_hint');
        priceEl.value = item.estimated_amount || item.inspection_fee || 199;

        const isLocked = ['Completed & Verified', 'Cancelled'].includes(item.status);
        priceEl.readOnly = isLocked;
        priceEl.classList.toggle('bg-slate-100', isLocked);
        priceEl.classList.toggle('cursor-not-allowed', isLocked);
        if (lockHint) lockHint.classList.toggle('hidden', !isLocked);

        document.getElementById('srv_technician').value = item.technician || '';
        document.getElementById('srv_status').value = item.status || 'Scheduled';
        document.getElementById('editServiceModal').classList.remove('hidden');
    }
    function closeServiceModal() {
        document.getElementById('editServiceModal').classList.add('hidden');
    }
</script>
@endsection