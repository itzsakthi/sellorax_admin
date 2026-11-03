<!DOCTYPE html>
<html lang="en" class="h-full bg-[#f5f5f7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EasySell Admin Console')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Google Material Icons -->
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            user-select: none;
        }
        .material-symbols-outlined.fill-1 {
            font-variation-settings: 'FILL' 1;
        }
        /* Apple-style spring tap response */
        .apple-btn {
            transition: all 0.15s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .apple-btn:active {
            transform: scale(0.97);
        }
        /* Custom scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #d1d1d6;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #aeaeb2;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full flex overflow-hidden text-apple-text antialiased font-sans selection:bg-apple-blue/20 selection:text-apple-blue">

    <!-- Vertical Sidebar on the Left (Apple macOS Style) -->
    <aside class="w-72 bg-white/80 backdrop-blur-2xl border-r border-apple-border flex flex-col justify-between flex-shrink-0 z-30 transition-all select-none">
        
        <!-- Top Section: Brand & Nav Links -->
        <div class="flex flex-col h-full overflow-hidden">
            
            <!-- Admin Header Pill -->
            <div class="p-6 pb-4 border-b border-apple-border/60">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-primary to-emerald-500 flex items-center justify-center text-white shadow-md shadow-primary/20 flex-shrink-0">
                        <span class="material-symbols-outlined text-[24px]">terminal</span>
                    </div>
                    <div>
                        <div class="font-headline font-extrabold text-base text-apple-text tracking-tight flex items-center gap-1.5">
                            <span>EasySell</span>
                            <span class="px-1.5 py-0.5 rounded-md bg-apple-blue/10 text-apple-blue text-[10px] font-bold uppercase tracking-wider">Console</span>
                        </div>
                        <span class="text-[11px] text-apple-subtle font-medium">Appliance Management</span>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto font-headline text-xs font-semibold">
                
                <div class="px-3 py-1.5 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">Overview</div>
                
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.dashboard') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] {{ request()->routeIs('admin.dashboard') ? 'fill-1' : '' }}">space_dashboard</span>
                        <span>Dashboard</span>
                    </div>
                    <span class="text-[10px] {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'bg-slate-200/60 text-slate-600' }} px-2 py-0.5 rounded-full font-bold">5 Stats</span>
                </a>

                <div class="px-3 pt-4 pb-1.5 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">Product Catalog</div>

                <!-- Products -->
                <a href="{{ route('admin.products') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.products') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                        <span>Products</span>
                    </div>
                </a>

                <!-- Add Product -->
                <a href="{{ route('admin.add-product') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.add-product') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">add_circle</span>
                        <span>Add Product</span>
                    </div>
                    <span class="w-2 h-2 rounded-full bg-apple-green"></span>
                </a>

                <!-- Product Details (Size & Pricing Matrix) -->
                <a href="{{ route('admin.product-details') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.product-details') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">tune</span>
                        <span>Product Details (Sizes)</span>
                    </div>
                </a>

                <div class="px-3 pt-4 pb-1.5 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">Operations & Inquiries</div>

                <!-- Request View (Scrap Sell Requests) -->
                <a href="{{ route('admin.request-view') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.request-view') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">recycling</span>
                        <span>Request View (Scrap)</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded-md bg-amber-500/10 text-amber-700 text-[10px] font-bold">New</span>
                </a>

                <!-- 2nd Hand Products We Sell -->
                <a href="{{ route('admin.second-hand') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.second-hand') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">storefront</span>
                        <span>2nd Hand Products</span>
                    </div>
                </a>

                <!-- Service Requests -->
                <a href="{{ route('admin.service-requests') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.service-requests') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">build_circle</span>
                        <span>Service Requests</span>
                    </div>
                </a>

                <div class="px-3 pt-4 pb-1.5 text-[10px] uppercase font-bold text-apple-subtle tracking-wider">User Directory</div>

                <!-- Active List -->
                <a href="{{ route('admin.active-list') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.active-list') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-apple-green">check_circle</span>
                        <span>Active List (1 Mo.)</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-apple-green/10 text-apple-green text-[10px] font-bold">3.8k</span>
                </a>

                <!-- Inactive List -->
                <a href="{{ route('admin.inactive-list') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-2xl transition-all apple-btn {{ request()->routeIs('admin.inactive-list') ? 'bg-apple-blue text-white shadow-sm shadow-apple-blue/30 font-bold' : 'text-slate-700 hover:bg-slate-100/80 hover:text-black' }}">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px] text-slate-400">schedule</span>
                        <span>Inactive List</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-slate-200/60 text-slate-600 text-[10px] font-bold">10k</span>
                </a>

            </nav>
        </div>

        <!-- Bottom Section: Admin User Info + Logout Button (Strictly at Bottom) -->
        <div class="p-4 border-t border-apple-border/80 bg-white/40">
            <div class="flex items-center justify-between gap-3 p-2.5 rounded-2xl bg-apple-bg/70 border border-apple-border/60 mb-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-slate-800 to-slate-900 text-white font-headline font-bold text-xs flex items-center justify-center flex-shrink-0 shadow-xs">
                        AD
                    </div>
                    <div class="min-w-0">
                        <div class="font-headline font-bold text-xs text-apple-text truncate">Admin Console</div>
                        <div class="text-[10px] text-apple-subtle truncate">admin@easysell.in</div>
                    </div>
                </div>
            </div>

            <!-- Logout Button at bottom -->
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-rose-50 hover:bg-rose-100/80 text-rose-600 font-headline font-bold text-xs transition-all apple-btn border border-rose-200/60 shadow-xs active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <span>Sign Out Console</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden bg-[#f5f5f7]">
        
        <!-- Apple Translucent Top Bar -->
        <header class="h-16 bg-white/70 backdrop-blur-xl border-b border-apple-border/80 px-6 flex items-center justify-between flex-shrink-0 z-20">
            <!-- Left breadcrumb / page title -->
            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold text-apple-subtle font-headline">Chennai Hub</span>
                <span class="text-slate-300">/</span>
                <h1 class="font-headline font-extrabold text-sm text-apple-text tracking-tight">@yield('page_title', 'Management Overview')</h1>
            </div>

            <!-- Right quick actions -->
            <div class="flex items-center gap-3">
                <!-- Date Pill -->
                <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-apple-bg border border-apple-border text-xs font-semibold text-slate-600 font-headline">
                    <span class="material-symbols-outlined text-[16px] text-apple-subtle">calendar_today</span>
                    <span>{{ date('D, d M Y') }}</span>
                </div>

                <!-- Live Status Badge -->
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 text-xs font-bold font-headline">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Chennai Live</span>
                </div>

                <!-- Add Product Quick Button -->
                <a href="{{ route('admin.add-product') }}" class="hidden md:flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-apple-blue hover:bg-blue-600 text-white text-xs font-bold font-headline transition-all apple-btn shadow-xs shadow-apple-blue/30">
                    <span class="material-symbols-outlined text-[17px]">add</span>
                    <span>New Product</span>
                </a>
            </div>
        </header>

        <!-- Flash Success Toast -->
        @if(session('success'))
        <div class="mx-8 mt-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold font-headline flex items-center justify-between shadow-sm animate-bounce">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
        @endif

        <!-- Scrollable Page Body -->
        <main class="flex-1 overflow-y-auto p-6 sm:p-8">
            <div class="max-w-7xl mx-auto space-y-6">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
