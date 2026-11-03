@extends('layouts.admin')

@section('title', 'Active Users (Last 1 Month) - EasySell Console')
@section('page_title', 'Active Users Directory')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold font-headline uppercase tracking-wider mb-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Active User Window (Last 1 Month: 03 Oct - 03 Nov 2026)</span>
            </div>
            <h2 class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">Active Customer Directory</h2>
            <p class="text-xs text-apple-subtle mt-0.5">
                Users who have completed at least one buy or sell transaction within the last 1 month from today ({{ date('d M Y') }}).
            </p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-100 text-center">
                <div class="text-[10px] font-bold uppercase text-emerald-700 font-headline">Active Users Count</div>
                <div class="font-headline text-2xl font-black text-emerald-800">{{ count($activeUsers) }} Verified</div>
            </div>
        </div>
    </div>

    <!-- Active Users Table -->
    <div class="bg-white rounded-3xl border border-apple-border shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-headline font-bold text-sm text-apple-text">Active Customers List</h3>
            <span class="text-xs text-apple-subtle font-medium">Filter: Last 30 Days Transactions</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-apple-bg/70 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-4 px-6">User / Contact</th>
                        <th class="py-4 px-6">Chennai Location</th>
                        <th class="py-4 px-6">Recent Activity Type</th>
                        <th class="py-4 px-6">Appliance Details</th>
                        <th class="py-4 px-6">Volume Amount</th>
                        <th class="py-4 px-6">Last Active Date</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($activeUsers as $user)
                    <tr class="hover:bg-apple-bg/40 transition-colors">
                        <td class="py-4 px-6 font-bold text-apple-text font-headline flex items-center gap-3">
                            <div class="w-9 h-9 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white font-bold text-xs flex items-center justify-center flex-shrink-0 shadow-xs">
                                {{ substr($user['name'], 0, 1) }}
                            </div>
                            <div>
                                <span class="text-sm font-bold text-apple-text">{{ $user['name'] }}</span>
                                <span class="text-[11px] text-apple-subtle block font-mono font-normal">{{ $user['phone'] }}</span>
                            </div>
                        </td>

                        <td class="py-4 px-6 text-slate-700">
                            {{ $user['locality'] }}
                        </td>

                        <td class="py-4 px-6">
                            @if(str_contains($user['activity_type'], 'Sold'))
                            <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-800 font-bold text-[11px] inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">recycling</span>
                                {{ $user['activity_type'] }}
                            </span>
                            @else
                            <span class="px-2.5 py-1 rounded-md bg-purple-50 text-purple-800 font-bold text-[11px] inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">shopping_bag</span>
                                {{ $user['activity_type'] }}
                            </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 font-semibold text-slate-800">
                            {{ $user['appliance'] }}
                        </td>

                        <td class="py-4 px-6 font-headline font-bold text-apple-text text-sm">
                            ₹{{ number_format($user['transaction_amount']) }}
                        </td>

                        <td class="py-4 px-6">
                            <span class="font-headline font-bold text-slate-800 text-xs">{{ $user['last_active_date'] }}</span>
                            <span class="text-[10px] text-emerald-600 block font-semibold">{{ $user['days_ago'] }}</span>
                        </td>

                        <td class="py-4 px-6 text-right">
                            <button onclick="alert('Viewing profile for {{ $user['name'] }}. Total completed transactions: {{ $user['total_transactions'] }}')" class="px-3 py-1.5 rounded-xl bg-apple-blue/10 text-apple-blue hover:bg-apple-blue hover:text-white font-headline font-bold text-xs transition-colors">
                                Profile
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
