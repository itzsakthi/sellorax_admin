@extends('layouts.admin')

@section('title', 'Inactive Users - Sellorax Console')
@section('page_title', 'Inactive Customers')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Inactive Customers Directory</h2>
            <p class="text-xs text-apple-subtle mt-0.5">
                Customers with no activity in over 30 days. Useful for SMS or email re-engagement.
            </p>
        </div>
        <div class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold font-headline">
            {{ $inactiveUsers->total() }} Inactive Accounts
        </div>
    </div>

    <!-- Search & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.inactive-list'),
        'placeholder' => 'Search name, phone, email, locality...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
    ])

    <!-- Inactive Users Table -->
    <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden">
        @if($inactiveUsers->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-apple-border text-apple-subtle font-headline font-bold uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-5">User</th>
                        <th class="py-3 px-5">Phone / Email</th>
                        <th class="py-3 px-5">Location</th>
                        <th class="py-3 px-5">Last Active</th>
                        <th class="py-3 px-5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($inactiveUsers as $user)
                    @php
                        $name = $user->name ?? $user['name'] ?? 'Customer';
                        $phone = $user->phone ?? $user['phone'] ?? 'N/A';
                        $email = $user->email ?? $user['email'] ?? '';
                        $locality = $user->locality ?? $user['locality'] ?? 'Chennai';
                        $lastActive = $user->last_active_at ? (is_string($user->last_active_at) ? $user->last_active_at : $user->last_active_at->diffForHumans()) : 'Never active';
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
                            <span class="text-slate-600">{{ $lastActive }}</span>
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-bold text-[10px]">
                                Dormant
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-12 text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-[28px]">person_off</span>
            </div>
            <div class="space-y-1">
                <h3 class="font-headline font-bold text-base text-apple-text">{{ $search !== '' ? 'No Matching Inactive Users Found' : 'No Inactive Users' }}</h3>
                <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                    {{ $search !== '' ? 'Try a different search keyword or reset filters.' : 'All registered accounts are currently active within the 30-day window.' }}
                </p>
            </div>
        </div>
        @endif
    </div>

    @include('admin.partials.pagination', ['paginator' => $inactiveUsers, 'label' => 'inactive users'])

</div>
@endsection
