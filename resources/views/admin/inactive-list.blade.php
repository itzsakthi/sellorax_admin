@extends('layouts.admin')

@section('title', 'Inactive Users (>1 Month) - EasySell Console')
@section('page_title', 'Inactive Customers Directory')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold font-headline uppercase tracking-wider mb-2">
                <span class="material-symbols-outlined text-[16px]">schedule</span>
                <span>Dormant Customers (No Activity > 1 Month)</span>
            </div>
            <h2 class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">Inactive Customers Directory</h2>
            <p class="text-xs text-apple-subtle mt-0.5">
                Users who have not bought, sold, or scheduled a service in over 30 days. Useful for re-engagement SMS and WhatsApp notifications.
            </p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <button onclick="alert('Bulk re-engagement campaign scheduled via WhatsApp and SMS for all dormant users in Chennai!')" class="px-5 py-3 rounded-2xl bg-slate-900 hover:bg-black text-white font-headline font-bold text-xs transition-all apple-btn shadow-md flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">campaign</span>
                <span>Launch Re-engagement Blast</span>
            </button>
        </div>
    </div>

    <!-- Inactive Users Table -->
    <div class="bg-white rounded-3xl border border-apple-border shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-headline font-bold text-sm text-apple-text">Dormant Accounts</h3>
            <span class="text-xs text-apple-subtle font-medium">Prior to 03 October 2026</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-apple-bg/70 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-4 px-6">User / Contact</th>
                        <th class="py-4 px-6">Location</th>
                        <th class="py-4 px-6">Last Transaction</th>
                        <th class="py-4 px-6">Last Date Active</th>
                        <th class="py-4 px-6">Dormancy Duration</th>
                        <th class="py-4 px-6">Historical Spend</th>
                        <th class="py-4 px-6 text-right">Re-Engage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($inactiveUsers as $user)
                    <tr class="hover:bg-apple-bg/40 transition-colors">
                        <td class="py-4 px-6 font-bold text-apple-text font-headline flex items-center gap-3">
                            <div class="w-9 h-9 rounded-2xl bg-slate-200 text-slate-600 font-bold text-xs flex items-center justify-center flex-shrink-0 shadow-xs">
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

                        <td class="py-4 px-6 font-semibold text-slate-800">
                            {{ $user['last_transaction_type'] }}
                        </td>

                        <td class="py-4 px-6 font-mono text-slate-600">
                            {{ $user['last_active_date'] }}
                        </td>

                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-bold text-[11px]">
                                {{ $user['dormancy_period'] }}
                            </span>
                        </td>

                        <td class="py-4 px-6 font-headline font-bold text-apple-text">
                            ₹{{ number_format($user['total_historical_spend']) }}
                        </td>

                        <td class="py-4 px-6 text-right">
                            <button onclick="alert('Notification sent to {{ $user['name'] }} via WhatsApp with special 10% bonus valuation coupon code: CHENNAI10')" class="px-3 py-1.5 rounded-xl bg-apple-blue text-white hover:bg-blue-600 font-headline font-bold text-xs transition-colors shadow-xs">
                                Send WhatsApp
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
