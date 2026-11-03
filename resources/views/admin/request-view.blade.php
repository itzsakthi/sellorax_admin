@extends('layouts.admin')

@section('title', 'Scrap Sell Requests - EasySell Console')
@section('page_title', 'Scrap Sell Requests (Customer Inquiries)')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-800 text-xs font-bold font-headline uppercase tracking-wider mb-2">
                <span class="material-symbols-outlined text-[16px]">recycling</span>
                <span>Chennai Doorstep Scrap Submissions</span>
            </div>
            <h2 class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">Scrap Sell Requests View</h2>
            <p class="text-xs text-apple-subtle mt-0.5">Live list of customer trade-in scrap submissions across Chennai.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 rounded-full bg-apple-bg border border-apple-border text-xs font-bold text-slate-700 font-headline">
                {{ count($requests) }} Total Requests
            </span>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-apple-bg hover:bg-slate-200 text-apple-text text-xs font-bold font-headline transition-colors apple-btn flex items-center gap-1.5 border border-apple-border">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Export List</span>
            </button>
        </div>
    </div>

    <!-- Main Table Card: Strict Columns Requested (User Name, Mobile, Product, Size, Brand) -->
    <div class="bg-white rounded-3xl border border-apple-border shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-headline font-bold text-sm text-apple-text">Scrap Submissions Table</h3>
            <span class="text-xs text-apple-subtle font-medium">Auto-synced with Chennai pickup logistics</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-apple-bg/70 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[11px] tracking-wider">
                        <th class="py-4 px-6">User Name</th>
                        <th class="py-4 px-6">Mobile</th>
                        <th class="py-4 px-6">Product</th>
                        <th class="py-4 px-6">Size</th>
                        <th class="py-4 px-6">Brand</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($requests as $req)
                    <tr class="hover:bg-apple-bg/40 transition-colors">
                        <!-- 1. User Name -->
                        <td class="py-4 px-6 font-bold text-apple-text font-headline flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-apple-blue/20 to-apple-blue/10 text-apple-blue font-bold text-xs flex items-center justify-center flex-shrink-0">
                                {{ substr($req['user_name'], 0, 1) }}
                            </div>
                            <div>
                                <span class="text-sm font-bold text-apple-text">{{ $req['user_name'] }}</span>
                                <span class="text-[10px] text-apple-subtle block font-normal">{{ $req['locality'] }}</span>
                            </div>
                        </td>

                        <!-- 2. Mobile -->
                        <td class="py-4 px-6">
                            <span class="font-mono text-xs font-semibold text-slate-700 bg-apple-bg px-2.5 py-1 rounded-md border border-slate-200">
                                {{ $req['mobile'] }}
                            </span>
                        </td>

                        <!-- 3. Product -->
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[18px] text-apple-blue">inventory_2</span>
                                <span class="font-headline font-bold text-apple-text">{{ $req['product'] }}</span>
                            </div>
                        </td>

                        <!-- 4. Size -->
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-800 font-headline font-bold text-[11px]">
                                {{ $req['size'] }}
                            </span>
                        </td>

                        <!-- 5. Brand -->
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-800 font-bold text-xs">
                                {{ $req['brand'] }}
                            </span>
                        </td>

                        <!-- Quick Action & Details -->
                        <td class="py-4 px-6 text-right">
                            <button onclick="alert('Viewing Request Details for {{ $req['user_name'] }}: Valuation Quote ₹{{ number_format($req['quote']) }}, Status: {{ $req['status'] }}')" class="px-3 py-1.5 rounded-xl bg-apple-blue/10 text-apple-blue hover:bg-apple-blue hover:text-white font-headline font-bold text-xs transition-colors">
                                View Details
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
