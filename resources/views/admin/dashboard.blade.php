@extends('layouts.admin')

@section('title', 'Admin Dashboard - EasySell Console')
@section('page_title', 'Performance Dashboard')

@section('content')
<!-- Header Banner with Apple Glass Aesthetics -->
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white p-6 sm:p-8 shadow-xl border border-white/10">
    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-emerald-400 text-xs font-bold font-headline uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                <span>Chennai Operations Active</span>
            </div>
            <h2 class="font-headline text-2xl sm:text-3xl font-extrabold tracking-tight">EasySell Administrator Console</h2>
            <p class="text-xs sm:text-sm text-slate-300 max-w-xl leading-relaxed">
                Real-time tracking of circular scrap valuations, 2nd hand inventory fulfillment, active user trends, and Chennai doorstep service requests.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.add-product') }}" class="px-5 py-3 rounded-2xl bg-apple-blue hover:bg-blue-600 text-white text-xs font-headline font-bold transition-all apple-btn shadow-lg shadow-apple-blue/30 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                <span>Add New Product</span>
            </a>
            <a href="{{ route('admin.second-hand') }}" class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white text-xs font-headline font-bold transition-all apple-btn backdrop-blur-md border border-white/10 flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">storefront</span>
                <span>2nd Hand Inventory</span>
            </a>
        </div>
    </div>
    <!-- Soft Decorative Glow -->
    <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
</div>

<!-- 5 Rectangular Boxes for Key Metrics (Users, Active, Inactive, Orders Received, Orders Completed) -->
<div>
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-headline font-bold text-sm text-apple-text uppercase tracking-wider">Core Metrics</h3>
        <span class="text-xs text-apple-subtle font-medium">Auto-updated for Chennai Hub</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <!-- Box 1: Total Users -->
        <div class="bg-white rounded-3xl p-5 border border-apple-border shadow-xs hover:shadow-md transition-all apple-btn flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold font-headline uppercase text-apple-subtle tracking-wider">Total Users</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-apple-blue flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">group</span>
                </div>
            </div>
            <div>
                <div class="font-headline text-3xl font-extrabold text-apple-text tracking-tight">{{ number_format($stats['total_users']) }}</div>
                <div class="flex items-center gap-1.5 text-[11px] text-emerald-600 font-semibold mt-1">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span>
                    <span>+12.4% this month</span>
                </div>
            </div>
        </div>

        <!-- Box 2: Active Users (Bought or sold within last 1 month) -->
        <a href="{{ route('admin.active-list') }}" class="bg-white rounded-3xl p-5 border border-apple-border shadow-xs hover:shadow-md transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold font-headline uppercase text-emerald-700 tracking-wider">Active Users</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                </div>
            </div>
            <div>
                <div class="font-headline text-3xl font-extrabold text-emerald-700 tracking-tight">{{ number_format($stats['active_users']) }}</div>
                <div class="text-[11px] text-apple-subtle font-medium mt-1">Bought or sold in past 30 days</div>
            </div>
        </a>

        <!-- Box 3: Inactive Users (No transaction > 1 month) -->
        <a href="{{ route('admin.inactive-list') }}" class="bg-white rounded-3xl p-5 border border-apple-border shadow-xs hover:shadow-md transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold font-headline uppercase text-slate-500 tracking-wider">Inactive Users</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-[18px]">person_off</span>
                </div>
            </div>
            <div>
                <div class="font-headline text-3xl font-extrabold text-slate-700 tracking-tight">{{ number_format($stats['inactive_users']) }}</div>
                <div class="text-[11px] text-apple-subtle font-medium mt-1">Dormant > 1 month</div>
            </div>
        </a>

        <!-- Box 4: Orders Received (2nd hand products) -->
        <a href="{{ route('admin.second-hand') }}" class="bg-white rounded-3xl p-5 border border-apple-border shadow-xs hover:shadow-md transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold font-headline uppercase text-purple-700 tracking-wider">Orders Received</span>
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-[18px]">inbox</span>
                </div>
            </div>
            <div>
                <div class="font-headline text-3xl font-extrabold text-purple-700 tracking-tight">{{ number_format($stats['orders_received']) }}</div>
                <div class="text-[11px] text-purple-600 font-medium mt-1">2nd hand products sold</div>
            </div>
        </a>

        <!-- Box 5: Orders Completed (2nd hand products) -->
        <a href="{{ route('admin.second-hand') }}" class="bg-white rounded-3xl p-5 border border-apple-border shadow-xs hover:shadow-md transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-bold font-headline uppercase text-emerald-800 tracking-wider">Orders Completed</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                </div>
            </div>
            <div>
                <div class="font-headline text-3xl font-extrabold text-emerald-800 tracking-tight">{{ number_format($stats['orders_completed']) }}</div>
                <div class="text-[11px] text-apple-subtle font-medium mt-1">{{ round(($stats['orders_completed'] / $stats['orders_received']) * 100) }}% fulfillment rate</div>
            </div>
        </a>

    </div>
</div>

<!-- Two-Column Operational Bento -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    
    <!-- Left Column: Recent Scrap Sell Requests (7 cols) -->
    <div class="lg:col-span-7 bg-white rounded-3xl border border-apple-border shadow-xs p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-apple-border/60">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-xl bg-amber-500/10 text-amber-700 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">recycling</span>
                </div>
                <h3 class="font-headline font-bold text-sm text-apple-text">Recent Scrap Sell Requests (Chennai)</h3>
            </div>
            <a href="{{ route('admin.request-view') }}" class="text-xs font-bold text-apple-blue hover:underline font-headline flex items-center gap-1">
                <span>View All</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-apple-subtle font-headline font-bold uppercase text-[10px] tracking-wider border-b border-slate-100 pb-2">
                        <th class="py-2.5">User Name</th>
                        <th class="py-2.5">Mobile</th>
                        <th class="py-2.5">Product & Size</th>
                        <th class="py-2.5">Brand</th>
                        <th class="py-2.5 text-right">Quote</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($recentScrap as $item)
                    <tr class="hover:bg-apple-bg/50 transition-colors">
                        <td class="py-3 font-bold text-apple-text font-headline">{{ $item['user_name'] }}</td>
                        <td class="py-3 text-apple-subtle font-mono text-[11px]">{{ $item['mobile'] }}</td>
                        <td class="py-3">
                            <span class="font-semibold text-slate-800">{{ $item['product'] }}</span>
                            <span class="text-[10px] text-apple-subtle block">{{ $item['size'] }}</span>
                        </td>
                        <td class="py-3">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $item['brand'] }}</span>
                        </td>
                        <td class="py-3 text-right font-headline font-bold text-primary">₹{{ number_format($item['quote']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: 2nd Hand Products We Sell Highlights (5 cols) -->
    <div class="lg:col-span-5 bg-white rounded-3xl border border-apple-border shadow-xs p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-apple-border/60">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-xl bg-purple-500/10 text-purple-700 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                </div>
                <h3 class="font-headline font-bold text-sm text-apple-text">2nd Hand Products Inventory</h3>
            </div>
            <a href="{{ route('admin.second-hand') }}" class="text-xs font-bold text-apple-blue hover:underline font-headline flex items-center gap-1">
                <span>Catalog</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
        </div>

        <div class="space-y-3">
            @foreach($recentSecondHand as $prod)
            <div class="flex items-center justify-between p-3 rounded-2xl bg-apple-bg/60 border border-apple-border/40 hover:bg-apple-bg transition-colors apple-btn">
                <div class="flex items-center gap-3">
                    <img src="{{ $prod['image'] }}" alt="{{ $prod['title'] }}" class="w-12 h-12 rounded-xl object-contain bg-white p-1 border border-slate-100 flex-shrink-0" />
                    <div>
                        <div class="font-headline font-bold text-xs text-apple-text line-clamp-1">{{ $prod['title'] }}</div>
                        <div class="text-[10px] text-apple-subtle flex items-center gap-2 mt-0.5">
                            <span>{{ $prod['size'] }}</span>
                            <span>•</span>
                            <span class="text-emerald-700 font-bold">{{ $prod['stock'] }} in stock</span>
                        </div>
                    </div>
                </div>
                <div class="text-right flex-shrink-0 pl-2">
                    <div class="font-headline font-extrabold text-xs text-apple-text">₹{{ number_format($prod['price']) }}</div>
                    <span class="text-[10px] text-purple-700 font-bold bg-purple-100 px-1.5 py-0.5 rounded">{{ $prod['orders_received'] }} sold</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
