@extends('layouts.admin')

@section('title', 'Service & Repair Requests - EasySell Console')
@section('page_title', 'Appliance Repair & Service Requests')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold font-headline uppercase tracking-wider mb-2">
                <span class="material-symbols-outlined text-[16px]">build_circle</span>
                <span>Chennai Doorstep Service Crew</span>
            </div>
            <h2 class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">Customer Service Requests</h2>
            <p class="text-xs text-apple-subtle mt-0.5">
                Real-time repair bookings, diagnostics requests, and technician dispatch across all Chennai postal zones.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3.5 py-2 rounded-2xl bg-apple-bg border border-apple-border text-xs font-bold text-slate-800 font-headline">
                {{ count($requests) }} Active Bookings
            </span>
        </div>
    </div>

    <!-- Service Requests Table -->
    <div class="bg-white rounded-3xl border border-apple-border shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-headline font-bold text-sm text-apple-text">Bookings & Dispatch Table</h3>
            <span class="text-xs text-apple-subtle font-medium">Standard Inspection Fee: ₹199 (Adjustable)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-apple-bg/70 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-4 px-6">Booking ID</th>
                        <th class="py-4 px-6">Customer & Mobile</th>
                        <th class="py-4 px-6">Appliance</th>
                        <th class="py-4 px-6">Reported Issue</th>
                        <th class="py-4 px-6">Chennai Zone</th>
                        <th class="py-4 px-6">Scheduled Slot</th>
                        <th class="py-4 px-6">Status & Technician</th>
                        <th class="py-4 px-6 text-right">Dispatch</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($requests as $srv)
                    <tr class="hover:bg-apple-bg/40 transition-colors">
                        <td class="py-4 px-6 font-mono font-bold text-apple-blue">
                            {{ $srv['id'] }}
                        </td>

                        <td class="py-4 px-6 font-bold text-apple-text font-headline">
                            <div>{{ $srv['customer_name'] }}</div>
                            <span class="font-mono text-[11px] text-apple-subtle font-normal">{{ $srv['mobile'] }}</span>
                        </td>

                        <td class="py-4 px-6 font-semibold text-slate-800">
                            {{ $srv['appliance'] }}
                        </td>

                        <td class="py-4 px-6 text-slate-600 max-w-xs">
                            <span class="line-clamp-2">{{ $srv['issue'] }}</span>
                        </td>

                        <td class="py-4 px-6 text-slate-700 font-semibold">
                            {{ $srv['pincode'] }}
                        </td>

                        <td class="py-4 px-6">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-bold block w-fit">
                                {{ $srv['slot'] }}
                            </span>
                        </td>

                        <td class="py-4 px-6">
                            @if($srv['status'] === 'Completed & Verified')
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold text-[11px] inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">check_circle</span>
                                {{ $srv['status'] }}
                            </span>
                            @elseif($srv['status'] === 'In Progress')
                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 font-bold text-[11px] inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">refresh</span>
                                {{ $srv['status'] }}
                            </span>
                            @else
                            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 font-bold text-[11px] inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">schedule</span>
                                {{ $srv['status'] }}
                            </span>
                            @endif
                            <span class="text-[10px] text-apple-subtle block mt-1 font-semibold">{{ $srv['technician'] }}</span>
                        </td>

                        <td class="py-4 px-6 text-right">
                            <button onclick="alert('Technician dispatch re-assigned for {{ $srv['id'] }}!')" class="px-3 py-1.5 rounded-xl bg-apple-blue/10 text-apple-blue hover:bg-apple-blue hover:text-white font-headline font-bold text-xs transition-colors">
                                Update
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
