@extends('layouts.admin')

@section('title', 'Active Users - Sellorax Console')
@section('page_title', 'Active Customers (Last 30 Days)')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Active Customers Directory</h2>
            <p class="text-xs text-apple-subtle mt-0.5">
                Users who have logged in or conducted a transaction within the last 30 days.
            </p>
        </div>
        <div class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-bold font-headline">
            {{ $activeUsers->total() }} Active Users
        </div>
    </div>

    <!-- Search & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.active-list'),
        'placeholder' => 'Search name, phone, email, locality...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
    ])

    <!-- Active Users Table -->
    <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden">
        @if($activeUsers->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-5">User</th>
                        <th class="py-3 px-5">Phone / Email</th>
                        <th class="py-3 px-5">Location</th>
                        <th class="py-3 px-5">Last Activity</th>
                        <th class="py-3 px-5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($activeUsers as $user)
                    @php
                        $name = $user->name ?? $user['name'] ?? 'Customer';
                        $phone = $user->phone ?? $user['phone'] ?? 'N/A';
                        $email = $user->email ?? $user['email'] ?? '';
                        $locality = $user->locality ?? $user['locality'] ?? 'Chennai';
                        $lastActive = $user->last_active_at ? (is_string($user->last_active_at) ? $user->last_active_at : $user->last_active_at->diffForHumans()) : 'Active recently';
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 font-bold text-apple-text font-headline">
                            {{ $name }}
                        </td>
                        <td class="py-3.5 px-5">
                            <span class="font-mono text-slate-700 block">{{ $phone }}</span>
                            <span class="text-[10px] text-apple-subtle block">{{ $email }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-slate-700">
                            {{ $locality }}
                        </td>
                        <td class="py-3.5 px-5">
                            <span class="font-semibold text-slate-800">{{ $lastActive }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px]">
                                Active
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-12 text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-[28px]">how_to_reg</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-headline font-bold text-base text-apple-text">{{ $search !== '' ? 'No Matching Active Users Found' : 'No Active Users Yet' }}</h3>
                <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                    {{ $search !== '' ? 'Try a different search keyword or reset filters.' : 'Users who register, verify OTP, or interact with Sellorax will appear here automatically.' }}
                </p>
            </div>
        </div>
        @endif
    </div>

    @include('admin.partials.pagination', ['paginator' => $activeUsers, 'label' => 'active users'])

</div>
@endsection
