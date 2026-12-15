<!DOCTYPE html>
<html lang="en" class="h-full bg-[#f5f5f7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>@yield('title', 'Sellorax Admin Console')</title>
    
    <!-- Favicon & PWA -->
    <link rel="icon" type="image/png" href="{{ asset('sellorax_logo.png') }}">
    @include('admin.partials.pwa-head')
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        apple: {
                            bg: '#f5f5f7',
                            card: '#ffffff',
                            sidebar: '#1c1c1e',
                            text: '#1d1d1f',
                            subtle: '#86868b',
                            border: '#e5e5ea',
                            blue: '#0071e3',
                            green: '#34c759',
                            orange: '#ff9500',
                            red: '#ff3b30',
                            purple: '#af52de'
                        },
                        primary: '#055333',
                        'brand-green-surface': '#e7f3ec',
                        'brand-green-deep': '#033923'
                    },
                    fontFamily: {
                        sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        headline: ['Plus Jakarta Sans', '-apple-system', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        };
    </script>
    
    <style>
        html {
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100vw !important;
            -webkit-text-size-adjust: 100%;
        }
        body {
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100vw !important;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            user-select: none;
        }
        .material-symbols-outlined.fill-1 {
            font-variation-settings: 'FILL' 1;
        }
        .apple-btn {
            transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .apple-btn:active {
            transform: scale(0.97);
        }
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        ::-webkit-scrollbar-thumb {
            background: #d1d1d6;
            border-radius: 9999px;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full flex overflow-hidden text-apple-text antialiased font-sans selection:bg-apple-blue/20 selection:text-apple-blue">

    <!-- Mobile Sidebar Backdrop Scrim -->
    <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm hidden lg:hidden transition-opacity"></div>

    <!-- Left Vertical Sidebar (Apple macOS Style - Responsive Drawer on Mobile) -->
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-apple-border flex flex-col justify-between flex-shrink-0 select-none transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-in-out">
        
        <!-- Top Section: Brand & Nav Links -->
        <div class="flex flex-col h-full overflow-hidden">
            
            <!-- Brand Header -->
            <div class="p-4 sm:p-5 border-b border-apple-border/60 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Logo" class="h-8 w-auto max-h-8 object-contain" />
                    <span class="px-2 py-0.5 rounded-md bg-apple-blue/10 text-apple-blue text-[10px] font-bold uppercase tracking-wider">Admin</span>
                </a>
                <!-- Close Button on Mobile -->
                <button onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            @php
                try {
                    $pendingScrapCount = \App\Models\ScrapRequest::whereNotIn('status', ['Completed', 'Cancelled'])->count();
                    $pendingServiceCount = \App\Models\ServiceRequest::whereNotIn('status', ['Completed & Verified', 'Cancelled'])->count();
                    $pendingOrderCount = \App\Models\Order::whereNotIn('order_status', ['completed', 'rejected', 'cancelled'])->count();
                } catch (\Throwable $e) {
                    $pendingScrapCount = 0;
                    $pendingServiceCount = 0;
                    $pendingOrderCount = 0;
                }
            @endphp

            <!-- Clean Navigation Links -->
            <nav class="flex-1 px-3 py-3 space-y-1 overflow-y-auto font-headline text-xs font-semibold">
                
                <!-- Overview: Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.dashboard') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <span class="material-symbols-outlined text-[19px] {{ request()->routeIs('admin.dashboard') ? 'fill-1' : '' }}">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <!-- SECTION: SELL PRODUCTS (Categories, Sub-Categories, Attributes, Products) -->
                <div class="px-3 pt-4 pb-1 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">Sell Products</div>

                <!-- 1. Categories -->
                <a href="{{ route('admin.categories') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.categories*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">category</span>
                        <span>Categories</span>
                    </div>
                </a>

                <!-- 2. Sub-Categories -->
                <a href="{{ route('admin.sub-categories') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.sub-categories*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">account_tree</span>
                        <span>Sub-Categories</span>
                    </div>
                </a>

                <!-- 3. Attributes -->
                <a href="{{ route('admin.attributes') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.attributes*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">tune</span>
                        <span>Attributes</span>
                    </div>
                </a>

                <!-- 4. Products -->
                <a href="{{ route('admin.products') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.products*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">inventory_2</span>
                        <span>Products</span>
                    </div>
                </a>

                <!-- SECTION: BUY PRODUCTS (Brands, 2nd Hand Products & Clearance Stock) -->
                <div class="px-3 pt-4 pb-1 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">Buy Products</div>

                <a href="{{ route('admin.brands') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.brands*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">verified</span>
                        <span>Brands</span>
                    </div>
                </a>

                <a href="{{ route('admin.second-hand') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.second-hand*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">shopping_bag</span>
                        <span>2nd Hand Products</span>
                    </div>
                </a>

                <a href="{{ route('admin.clearance') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.clearance*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">local_offer</span>
                        <span>Clearance Stock</span>
                    </div>
                </a>

                <!-- SECTION: OPERATIONS (Scrap Requests, Service Requests, Service Catalog, Orders) -->
                <div class="px-3 pt-4 pb-1 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">Operations</div>

                <!-- Scrap Requests -->
                <a href="{{ route('admin.request-view') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.request-view*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">recycling</span>
                        <span>Scrap Requests</span>
                    </div>
                    @if($pendingScrapCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.request-view*') ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $pendingScrapCount }}</span>
                    @endif
                </a>

                <!-- Service Requests -->
                <a href="{{ route('admin.service-requests') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.service-requests*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">build</span>
                        <span>Service Requests</span>
                    </div>
                    @if($pendingServiceCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.service-requests*') ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800' }}">{{ $pendingServiceCount }}</span>
                    @endif
                </a>

                <!-- Service Catalog (Appliances & Issues) -->
                <a href="{{ route('admin.service-catalog') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.service-catalog*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">handyman</span>
                        <span>Service Catalog</span>
                    </div>
                </a>

                <!-- Orders (Storefront Purchases) -->
                <a href="{{ route('admin.orders') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.orders*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px]">receipt_long</span>
                        <span>Orders</span>
                    </div>
                    @if($pendingOrderCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.orders*') ? 'bg-white/20 text-white' : 'bg-purple-100 text-purple-800' }}">{{ $pendingOrderCount }}</span>
                    @endif
                </a>

                <!-- SECTION: CUSTOMERS -->
                <div class="px-3 pt-4 pb-1 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">Customers</div>

                <a href="{{ route('admin.active-list') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.active-list*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px] text-emerald-600">how_to_reg</span>
                        <span>Active Users</span>
                    </div>
                    <span class="text-[10px] text-apple-subtle font-mono">30d</span>
                </a>

                <a href="{{ route('admin.inactive-list') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition-all apple-btn {{ request()->routeIs('admin.inactive-list*') ? 'bg-apple-blue text-white shadow-xs font-bold' : 'text-slate-600 hover:bg-blue-50 hover:text-apple-blue' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[19px] text-slate-400">person_off</span>
                        <span>Inactive Users</span>
                    </div>
                </a>

            </nav>
        </div>

        <!-- Bottom Section: Sign Out (Strictly at Bottom) -->
        <div class="p-3.5 border-t border-apple-border/80 bg-slate-50/50">
            <div class="flex items-center gap-2.5 mb-2.5 px-1">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white font-headline font-bold text-xs flex items-center justify-center flex-shrink-0">
                    AD
                </div>
                <div class="min-w-0">
                    <div class="font-headline font-bold text-xs text-apple-text truncate">Administrator</div>
                    <div class="text-[10px] text-apple-subtle truncate">9876543210</div>
                </div>
            </div>

            <!-- Install Admin App Button (Shown on mobile/PWA-eligible browsers when not installed) -->
            <button type="button" onclick="openSelloraxInstallModal()" class="pwa-install-trigger hidden w-full mb-2 flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-primary font-headline font-bold text-xs transition-all apple-btn border border-emerald-200/80 shadow-xs">
                <span class="material-symbols-outlined text-[16px]">install_mobile</span>
                <span>Install Admin App</span>
            </button>

            <!-- Logout Button -->
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white hover:bg-rose-50 text-rose-600 font-headline font-bold text-xs transition-all apple-btn border border-rose-200 shadow-xs">
                    <span class="material-symbols-outlined text-[16px]">logout</span>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden bg-slate-200/65">
        
        <!-- Apple Translucent Header (Fancy & Relevant, No generic Add Product button) -->
        <header class="h-14 bg-white/80 backdrop-blur-md border-b border-apple-border px-4 sm:px-6 flex items-center justify-between flex-shrink-0 z-20">
            <!-- Left: Mobile Menu Toggle & Title -->
            <div class="flex items-center gap-3">
                <button onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 rounded-xl hover:bg-slate-100 text-slate-700 transition-colors">
                    <span class="material-symbols-outlined text-[22px]">menu</span>
                </button>
                <div class="flex items-center gap-2 text-xs font-headline font-semibold text-slate-500">
                    <span class="hidden sm:inline">Chennai Hub</span>
                    <span class="hidden sm:inline">/</span>
                    <span class="text-apple-text font-bold">@yield('page_title', 'Management Console')</span>
                </div>
            </div>

            <!-- Right: Fancy & Relevant Operational Status Pills -->
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Live Operational Beacon -->
                <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold font-headline shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Live Logistics</span>
                </div>

                <!-- Date Indicator -->
                <div class="hidden md:flex items-center gap-1 px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold font-mono">
                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                    <span>{{ date('D, d M') }}</span>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
        <div class="mx-4 sm:mx-6 mt-4 p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold font-headline flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="mx-4 sm:mx-6 mt-4 p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold font-headline flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-rose-600 text-[18px]">error</span>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
        @endif

        <!-- Scrollable Page Body -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            <div class="max-w-7xl mx-auto space-y-6">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Global Tailwind Delete Confirmation Modal -->
    <div id="globalConfirmModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="globalConfirmTitle">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-apple-border space-y-5">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]">delete_forever</span>
                </div>
                <div class="space-y-1 flex-1 min-w-0">
                    <h3 id="globalConfirmTitle" class="font-headline font-bold text-base text-apple-text">Confirm Deletion</h3>
                    <p id="globalConfirmMessage" class="text-xs text-apple-subtle leading-relaxed break-words">Are you sure you want to delete this item? This action cannot be undone.</p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-apple-border">
                <button type="button" onclick="closeDeleteConfirm()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-headline font-bold text-xs transition-all">
                    Cancel
                </button>
                <button type="button" id="globalConfirmSubmitBtn" onclick="confirmDeleteAction()" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-headline font-bold text-xs transition-all shadow-xs flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                    <span>Yes, Delete</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Sidebar Toggle & Global Delete Confirm Script -->
    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        let pendingDeleteForm = null;

        function openDeleteConfirm(form, message) {
            pendingDeleteForm = form;
            const modal = document.getElementById('globalConfirmModal');
            const msgEl = document.getElementById('globalConfirmMessage');
            if (msgEl) {
                msgEl.textContent = message || 'Are you sure you want to delete this item? This action cannot be undone.';
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return false;
        }

        function closeDeleteConfirm() {
            const modal = document.getElementById('globalConfirmModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            pendingDeleteForm = null;
        }

        function confirmDeleteAction() {
            if (!pendingDeleteForm) return;
            const formToSubmit = pendingDeleteForm;
            closeDeleteConfirm();
            HTMLFormElement.prototype.submit.call(formToSubmit);
        }

        document.getElementById('globalConfirmModal')?.addEventListener('click', function (e) {
            if (e.target === this) closeDeleteConfirm();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDeleteConfirm();
                closeStatusConfirm(false);
            }
        });

        let pendingStatusSelect = null;
        let pendingStatusPrev = null;

        function openStatusConfirm(selectEl) {
            const prev = selectEl.dataset.prev || selectEl.value;
            const nextVal = selectEl.value;
            if (prev === nextVal) return;

            pendingStatusSelect = selectEl;
            pendingStatusPrev = prev;

            const modal = document.getElementById('statusConfirmModal');
            const msg = document.getElementById('statusConfirmMessage');
            if (msg) {
                msg.textContent = `Change booking status from "${prev}" to "${nextVal}"?` +
                    (['Completed & Verified', 'Cancelled'].includes(nextVal) ? ' Note: Price editing will be locked once set to ' + nextVal + '.' : '');
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeStatusConfirm(confirmed) {
            const modal = document.getElementById('statusConfirmModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            if (!confirmed && pendingStatusSelect && pendingStatusPrev !== null) {
                pendingStatusSelect.value = pendingStatusPrev;
            }
            if (confirmed && pendingStatusSelect && pendingStatusSelect.form) {
                HTMLFormElement.prototype.submit.call(pendingStatusSelect.form);
            }
            pendingStatusSelect = null;
            pendingStatusPrev = null;
        }

        async function copyLocationValue(btn, text) {
            if (!text) return;
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                }
                const label = btn?.querySelector('.copy-label');
                const icon = btn?.querySelector('.material-symbols-outlined');
                if (label) {
                    const origText = label.dataset.orig || label.textContent;
                    label.dataset.orig = origText;
                    label.textContent = 'Copied!';
                    if (icon) icon.textContent = 'check';
                    btn.classList.add('bg-emerald-600', 'text-white', 'border-emerald-600');
                    setTimeout(() => {
                        label.textContent = origText;
                        if (icon) icon.textContent = 'content_copy';
                        btn.classList.remove('bg-emerald-600', 'text-white', 'border-emerald-600');
                    }, 1600);
                }
            } catch (e) {
                alert('Location: ' + text);
            }
        }
    </script>

    <!-- Global Status Change Confirmation Modal -->
    <div id="statusConfirmModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4" role="dialog" aria-modal="true">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-apple-border space-y-5">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 border border-blue-100 text-apple-blue flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]">published_with_changes</span>
                </div>
                <div class="space-y-1 flex-1 min-w-0">
                    <h3 class="font-headline font-bold text-base text-apple-text">Confirm Status Change</h3>
                    <p id="statusConfirmMessage" class="text-xs text-apple-subtle leading-relaxed"></p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-apple-border">
                <button type="button" onclick="closeStatusConfirm(false)" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-headline font-bold text-xs transition-all">
                    Cancel
                </button>
                <button type="button" onclick="closeStatusConfirm(true)" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all shadow-xs flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    <span>Confirm Update</span>
                </button>
            </div>
        </div>
    </div>
    @include('admin.partials.pwa-install-prompt')
    @stack('scripts')
</body>
</html>
