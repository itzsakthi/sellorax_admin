@extends('layouts.admin')

@section('title', 'Operations Dashboard - Sellorax Admin')
@section('page_title', 'Performance Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Apt Metric Boxes (Key Metrics including Scrap, Service, Orders, Users, and Clearance Stock) -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-8 gap-3 sm:gap-4">
        
        <!-- 1. Total Users -->
        <div class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-apple-subtle tracking-wider">Total Users</span>
                <span class="material-symbols-outlined text-[18px] text-apple-blue">group</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-apple-text tracking-tight">
                {{ number_format($stats['total_users']) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">Accounts</div>
        </div>

        <!-- 2. Active Users -->
        <a href="{{ route('admin.active-list') }}" class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs hover:border-emerald-300 transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-emerald-700 tracking-wider">Active</span>
                <span class="material-symbols-outlined text-[18px] text-emerald-600">how_to_reg</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-emerald-700 tracking-tight">
                {{ number_format($stats['active_users']) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">Last 30 days</div>
        </a>

        <!-- 3. Inactive Users -->
        <a href="{{ route('admin.inactive-list') }}" class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs hover:border-slate-300 transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-slate-500 tracking-wider">Inactive</span>
                <span class="material-symbols-outlined text-[18px] text-slate-400">person_off</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-slate-700 tracking-tight">
                {{ number_format($stats['inactive_users']) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">Dormant</div>
        </a>

        <!-- 4. Scrap Requests (Sell Scrap from Users) -->
        <a href="{{ route('admin.request-view') }}" class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs hover:border-amber-300 transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-amber-700 tracking-wider">Scrap</span>
                <span class="material-symbols-outlined text-[18px] text-amber-600">recycling</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-amber-700 tracking-tight">
                {{ number_format($stats['scrap_requests']) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">Trade-ins</div>
        </a>

        <!-- 5. Service Requests (Repairs) -->
        <a href="{{ route('admin.service-requests') }}" class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs hover:border-blue-300 transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-blue-700 tracking-wider">Services</span>
                <span class="material-symbols-outlined text-[18px] text-blue-600">build</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-blue-700 tracking-tight">
                {{ number_format($stats['service_requests']) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">Chennai Crew</div>
        </a>

        <!-- 6. Orders Received -->
        <a href="{{ route('admin.orders') }}" class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs hover:border-purple-300 transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-purple-700 tracking-wider">Orders</span>
                <span class="material-symbols-outlined text-[18px] text-purple-600">receipt_long</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-purple-700 tracking-tight">
                {{ number_format($stats['orders_received']) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">Purchases</div>
        </a>

        <!-- 7. Orders Completed -->
        <a href="{{ route('admin.orders') }}" class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs hover:border-emerald-300 transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-emerald-800 tracking-wider">Completed</span>
                <span class="material-symbols-outlined text-[18px] text-emerald-700">task_alt</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-emerald-800 tracking-tight">
                {{ number_format($stats['orders_completed']) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">Fulfilled</div>
        </a>

        <!-- 8. Clearance Stock KPI -->
        <a href="{{ route('admin.clearance') }}" class="bg-white rounded-2xl p-4 border border-apple-border shadow-xs hover:border-amber-300 transition-all apple-btn flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold font-headline uppercase text-amber-700 tracking-wider">Clearance</span>
                <span class="material-symbols-outlined text-[18px] text-amber-600">local_offer</span>
            </div>
            <div class="font-headline text-2xl font-extrabold text-amber-700 tracking-tight">
                {{ number_format($stats['clearance_count'] ?? 0) }}
            </div>
            <div class="text-[10px] text-apple-subtle mt-0.5">{{ number_format($stats['clearance_stock'] ?? 0) }} in stock</div>
        </a>

    </div>

    <!-- 3 SEPARATE REVENUE / AMOUNT RECEIVED METRICS BOXES -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Amount from 2nd Hand Products -->
        <div class="bg-gradient-to-br from-purple-50/70 to-white rounded-2xl p-4 sm:p-5 border border-purple-200/80 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold font-headline uppercase text-purple-700 tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    <span>2nd Hand Products Revenue</span>
                </div>
                <div class="font-headline text-xl sm:text-2xl font-black text-purple-900 tracking-tight mt-1">
                    ₹{{ number_format($stats['amount_second_hand'] ?? 0, 2) }}
                </div>
                <div class="text-[11px] text-purple-600/80 font-medium mt-0.5">Refurbished customer sales</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-purple-100/80 text-purple-700 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[22px]">shopping_bag</span>
            </div>
        </div>

        <!-- 2. Amount from Clearance Stock -->
        <div class="bg-gradient-to-br from-amber-50/70 to-white rounded-2xl p-4 sm:p-5 border border-amber-200/80 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold font-headline uppercase text-amber-700 tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                    <span>Clearance Stock Revenue</span>
                </div>
                <div class="font-headline text-xl sm:text-2xl font-black text-amber-900 tracking-tight mt-1">
                    ₹{{ number_format($stats['amount_clearance'] ?? 0, 2) }}
                </div>
                <div class="text-[11px] text-amber-600/80 font-medium mt-0.5">Surplus liquidation sales</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-100/80 text-amber-700 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[22px]">local_offer</span>
            </div>
        </div>

        <!-- 3. Amount from Service Requests -->
        <div class="bg-gradient-to-br from-blue-50/70 to-white rounded-2xl p-4 sm:p-5 border border-blue-200/80 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-[10px] font-bold font-headline uppercase text-blue-700 tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    <span>Service Requests Revenue</span>
                </div>
                <div class="font-headline text-xl sm:text-2xl font-black text-blue-900 tracking-tight mt-1">
                    ₹{{ number_format($stats['amount_service'] ?? 0, 2) }}
                </div>
                <div class="text-[11px] text-blue-600/80 font-medium mt-0.5">Repairs & inspection fees</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-blue-100/80 text-blue-700 flex items-center justify-center flex-shrink-0">
                <span class="material-symbols-outlined text-[22px]">build</span>
            </div>
        </div>
    </div>

    <!-- 3 Activity Panels: Scrap Requests, Service Requests, Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- 1. Recent Scrap Requests -->
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs p-5 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-apple-border/60">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-amber-600">recycling</span>
                    <h3 class="font-headline font-bold text-xs text-apple-text uppercase tracking-wider">Scrap Trade-ins</h3>
                </div>
                <a href="{{ route('admin.request-view') }}" class="text-xs font-bold text-apple-blue hover:underline font-headline">View All →</a>
            </div>

            @if(count($recentScrap) > 0)
            <div class="space-y-2.5">
                @foreach($recentScrap as $item)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="font-headline font-bold text-xs text-apple-text">{{ $item->product_name }}</div>
                        <div class="text-[10px] text-apple-subtle">{{ $item->user_name }} • {{ $item->mobile }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-headline font-bold text-xs text-primary">₹{{ number_format($item->quote_amount) }}</div>
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-800">{{ $item->status }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="py-8 text-center text-apple-subtle text-xs">
                <span class="material-symbols-outlined text-[24px] text-slate-300 block mb-1">inbox</span>
                No scrap requests yet
            </div>
            @endif
        </div>

        <!-- 2. Recent Service Requests -->
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs p-5 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-apple-border/60">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-blue-600">build</span>
                    <h3 class="font-headline font-bold text-xs text-apple-text uppercase tracking-wider">Service Bookings</h3>
                </div>
                <a href="{{ route('admin.service-requests') }}" class="text-xs font-bold text-apple-blue hover:underline font-headline">View All →</a>
            </div>

            @if(count($recentService) > 0)
            <div class="space-y-2.5">
                @foreach($recentService as $srv)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="font-headline font-bold text-xs text-apple-text">{{ $srv->appliance }}</div>
                        <div class="text-[10px] text-apple-subtle">{{ $srv->customer_name }} • {{ $srv->mobile }}</div>
                    </div>
                    <div class="text-right">
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-blue-100 text-blue-800">{{ $srv->status }}</span>
                        <div class="text-[10px] text-apple-subtle mt-1 font-mono">{{ $srv->slot }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="py-8 text-center text-apple-subtle text-xs">
                <span class="material-symbols-outlined text-[24px] text-slate-300 block mb-1">handyman</span>
                No service bookings yet
            </div>
            @endif
        </div>

        <!-- 3. Recent 2nd Hand Storefront Orders -->
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs p-5 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-apple-border/60">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-purple-600">receipt_long</span>
                    <h3 class="font-headline font-bold text-xs text-apple-text uppercase tracking-wider">Storefront Orders</h3>
                </div>
                <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-apple-blue hover:underline font-headline">View All →</a>
            </div>

            @if(count($recentOrders) > 0)
            <div class="space-y-2.5">
                @foreach($recentOrders as $ord)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                    <div>
                        <div class="font-headline font-bold text-xs text-apple-text">#{{ $ord->order_number }}</div>
                        <div class="text-[10px] text-apple-subtle">{{ $ord->user_name }} • {{ $ord->phone }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-headline font-bold text-xs text-apple-text">₹{{ number_format($ord->total_amount) }}</div>
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded {{ $ord->order_status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($ord->order_status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-purple-100 text-purple-800') }}">
                            {{ ucfirst($ord->order_status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="py-8 text-center text-apple-subtle text-xs">
                <span class="material-symbols-outlined text-[24px] text-slate-300 block mb-1">shopping_cart</span>
                No customer orders yet
            </div>
            @endif
        </div>

    </div>

</div>
@endsection
