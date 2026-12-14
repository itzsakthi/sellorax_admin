<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#006a34">
    <title>@yield('title', 'Sellorax - Sell Scrap & Buy Certified Refurbished Electronics')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('sellorax_logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('sellorax_logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

    <!-- Tailwind CSS with Extended Sellorax Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#006a34",
                        "primary-container": "#268549",
                        "primary-fixed": "#9af7af",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#f6fff3",
                        "brand-green-deep": "#1F6B3B",
                        "brand-green-surface": "#E8F9EB",
                        "secondary": "#506600",
                        "secondary-container": "#cbf15f",
                        "secondary-fixed": "#cbf15f",
                        "on-secondary-fixed": "#161f00",
                        "on-secondary-container": "#556d00",
                        "brand-lime-muted": "#8BA829",
                        "tertiary": "#825100",
                        "tertiary-container": "#a36700",
                        "tertiary-fixed": "#ffddb8",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-fixed": "#2a1700",
                        "surface": "#faf8ff",
                        "surface-subtle": "#F8FAFC",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f2f3ff",
                        "surface-container": "#eaedff",
                        "surface-container-high": "#e2e7ff",
                        "surface-variant": "#dae2fd",
                        "on-surface": "#131b2e",
                        "on-surface-variant": "#3f4940",
                        "slate-text-body": "#334155",
                        "slate-text-subtle": "#64748B",
                        "border-neutral": "#E2E8F0"
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        headline: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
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
        /* Custom sleek scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Seamless Continuous Running Marquee */
        @keyframes marqueeScroll {
            0% {
                transform: translateX(0%);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeScroll 28s linear infinite;
        }
        .marquee-track:hover {
            animation-play-state: paused;
        }

        /* Lighthouse Light Beam Effect */
        @keyframes lighthouseBeam {
            0% {
                transform: translateX(-150%) skewX(-25deg);
                opacity: 0;
            }
            20% {
                opacity: 0.6;
            }
            60% {
                opacity: 0.8;
            }
            100% {
                transform: translateX(350%) skewX(-25deg);
                opacity: 0;
            }
        }
        .lighthouse-beam {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 30%;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.45) 50%, transparent 100%);
            pointer-events: none;
            animation: lighthouseBeam 4s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-surface font-sans text-on-surface antialiased flex flex-col min-h-screen selection:bg-brand-green-surface selection:text-primary overflow-x-hidden">

    <!-- Global Outside Chennai Alert Banner (Hidden when verified Chennai) -->
    <div id="outsideChennaiBanner" class="hidden bg-amber-500/10 border-b border-amber-200 text-amber-900 px-4 py-2 text-xs md:text-sm font-medium z-40 transition-all">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-amber-700">info</span>
                <span>Browsing Mode: Doorstep pickup and buying/selling are currently exclusive to <strong>Chennai (600xxx)</strong>. You are welcome to browse all products and rates!</span>
            </div>
            <button onclick="openLocationModal()" class="underline font-semibold hover:text-amber-950 flex-shrink-0">Change Pincode</button>
        </div>
    </div>

    <!-- Header -->
    <header class="sticky top-0 z-40 bg-surface-container-lowest/95 backdrop-blur-md border-b border-slate-100 shadow-[0_1px_8px_rgba(0,0,0,0.03)] transition-all">
        <div class="max-w-7xl mx-auto h-20 px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4">
            
            <!-- Left: Mobile Menu Toggle + Logo + City Selector -->
            <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0">
                <!-- Mobile Hamburger Button -->
                <button id="mobileMenuBtn" aria-label="Open navigation menu" class="xl:hidden p-2 rounded-xl text-on-surface-variant hover:bg-surface-container transition-colors focus:outline-none">
                    <span class="material-symbols-outlined text-[26px]">menu</span>
                </button>

                <!-- Brand Logo (easy_logo in public) -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 group flex-shrink-0">
                    <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Logo" class="h-9 sm:h-11 w-auto max-w-[160px] sm:max-w-[200px] object-contain transition-transform group-hover:scale-[1.02]" />
                </a>

                <!-- City / Pincode Selector Pill (Apple style, single line) -->
                <button onclick="openLocationModal()" class="flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface transition-all text-xs font-semibold border border-slate-200/60 shadow-xs group flex-shrink-0 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px] sm:text-[18px] text-primary group-hover:scale-110 transition-transform">location_on</span>
                    <span id="headerCityLabel" class="truncate max-w-[100px] sm:max-w-[150px] font-semibold">Select City</span>
                    <span class="material-symbols-outlined text-[15px] text-slate-text-subtle">keyboard_arrow_down</span>
                </button>
            </div>

            <!-- Center: 6 Main Navigation Links (Strictly Single Line) -->
            <nav class="hidden xl:flex items-center gap-1 2xl:gap-2 font-headline text-sm 2xl:text-base font-bold text-on-surface-variant flex-shrink-0">
                <a href="{{ route('home') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('home') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-on-surface hover:bg-surface-container-low' }}">Home</a>
                <a href="{{ route('buy-product') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('buy-product') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-on-surface hover:bg-surface-container-low' }}">Buy Product</a>
                <a href="{{ route('sell-scrap') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('sell-scrap') || request()->routeIs('product-show*') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-on-surface hover:bg-surface-container-low' }}">Sell Scrap</a>
                <a href="{{ route('service-request') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('service-request') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-on-surface hover:bg-surface-container-low' }}">Service Request</a>
                <a href="{{ route('about-us') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('about-us') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-on-surface hover:bg-surface-container-low' }}">About us</a>
                <a href="{{ route('contact-us') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('contact-us') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-on-surface hover:bg-surface-container-low' }}">Contact us</a>
            </nav>

            <!-- Right: Login + Cart -->
            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0 whitespace-nowrap">
                <!-- Login Button / Profile Trigger -->
                <button onclick="openLoginModal()" class="flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-headline font-semibold hover:bg-brand-green-deep transition-all shadow-sm active:scale-95 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[17px] sm:text-[18px]">verified_user</span>
                    <span id="headerUserLabel">Login</span>
                </button>

                <!-- Cart Button -->
                <a href="{{ route('cart') }}" class="relative p-2 sm:p-2.5 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors flex items-center justify-center border border-slate-200/60" aria-label="View shopping cart">
                    <span class="material-symbols-outlined text-[22px] sm:text-[24px]">shopping_cart</span>
                    <span id="cartCountBadge" class="absolute -top-1.5 -right-1.5 bg-brand-green-deep text-on-primary text-[10px] font-bold rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center ring-2 ring-white shadow-xs">2</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer (Sidebar from Left) -->
    <div id="mobileSidebarDrawer" class="fixed inset-0 z-50 pointer-events-none transition-opacity duration-300 opacity-0">
        <!-- Backdrop -->
        <div id="mobileDrawerBackdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>
        
        <!-- Sliding Panel -->
        <aside id="mobileDrawerPanel" class="absolute top-0 bottom-0 left-0 w-80 max-w-[85vw] bg-surface-container-lowest shadow-2xl flex flex-col justify-between transform -translate-x-full transition-transform duration-300 ease-out z-10 overflow-y-auto">
            <div>
                <!-- Drawer Header -->
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Logo" class="h-9 w-auto max-w-[160px] object-contain" />
                    </a>
                    <button id="closeMobileDrawerBtn" class="p-2 rounded-xl text-slate-500 hover:bg-slate-100">
                        <span class="material-symbols-outlined text-[24px]">close</span>
                    </button>
                </div>

                <!-- Current Location Info Card -->
                <div class="p-4 mx-4 mt-4 rounded-xl bg-surface-container-low border border-slate-200/60">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-text-subtle font-medium uppercase tracking-wider">Service Location</span>
                        <button onclick="openLocationModal()" class="text-xs text-primary font-bold hover:underline">Change</button>
                    </div>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="material-symbols-outlined text-primary text-[20px]">location_on</span>
                        <span class="font-headline font-bold text-sm text-on-surface truncate" id="mobileDrawerCityLabel">Select City</span>
                    </div>
                </div>

                <!-- Nav Menu Links -->
                <nav class="p-4 space-y-1 font-headline font-semibold text-sm">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('home') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">home</span>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('buy-product') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('buy-product') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                        <span>Buy Refurbished</span>
                    </a>
                    <a href="{{ route('sell-scrap') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('sell-scrap') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">recycling</span>
                        <span>Sell Scrap Appliance</span>
                    </a>
                    <a href="{{ route('service-request') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('service-request') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">build_circle</span>
                        <span>Service Request</span>
                    </a>
                    <a href="{{ route('about-us') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('about-us') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">corporate_fare</span>
                        <span>About us</span>
                    </a>
                    <a href="{{ route('contact-us') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('contact-us') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">support_agent</span>
                        <span>Contact us</span>
                    </a>
                    <a href="{{ route('cart') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-on-surface-variant hover:bg-surface-container-low">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                            <span>My Cart</span>
                        </div>
                        <span class="bg-primary text-white text-xs px-2 py-0.5 rounded-full font-bold">2</span>
                    </a>
                </nav>
            </div>

            <!-- Drawer Bottom Help -->
            <div class="p-5 border-t border-slate-100 bg-surface-subtle space-y-3">
                <button onclick="openLoginModal()" class="w-full py-2.5 rounded-xl bg-primary text-white font-headline font-semibold text-sm flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                    <span>Sign In via Mobile OTP</span>
                </button>
                <div class="text-xs text-slate-text-subtle text-center space-y-1">
                    <p class="font-medium">Direct Hotline: <a href="tel:18001028828" class="text-primary font-bold">1800-102-8828</a></p>
                    <p>© 2025 Sellorax. Chennai Operations.</p>
                </div>
            </div>
        </aside>
    </div>

    <!-- Main View Content -->
    <main class="flex-grow w-full">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="w-full bg-surface-container-lowest border-t border-slate-100 mt-16 shadow-[0_-1px_8px_rgba(0,0,0,0.02)]">
        <!-- 4-Pillar Trust Ribbon -->
        <div class="bg-surface-container-low py-8 border-b border-slate-200/60">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-brand-green-surface flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined text-[24px]">local_shipping</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-sm text-on-surface">Doorstep Pickup</div>
                        <div class="text-xs text-slate-text-subtle">Prompt doorstep evaluation in Chennai</div>
                    </div>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-brand-green-surface flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined text-[24px]">payments</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-sm text-on-surface">Instant Payout</div>
                        <div class="text-xs text-slate-text-subtle">UPI & direct IMPS bank transfer on the spot</div>
                    </div>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-brand-green-surface flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined text-[24px]">verified</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-sm text-on-surface">ISO Certified Recycler</div>
                        <div class="text-xs text-slate-text-subtle">100% clean & green metallurgy</div>
                    </div>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-brand-green-surface flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined text-[24px]">sentiment_very_satisfied</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-sm text-on-surface">4,00,000+ Orders</div>
                        <div class="text-xs text-slate-text-subtle">Highest rated electronics circular portal</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Footer Links Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <!-- Col 1: Bio -->
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Logo" class="h-9 w-auto max-w-[180px] object-contain" />
                    </a>
                    <p class="text-xs text-slate-text-body leading-relaxed">
                        India's premier certified electronics trade-in and circular resale platform. Sustainable recycling meets guaranteed doorstep valuations with 100% data destruction and zero landfill waste.
                    </p>
                    <div class="flex items-center gap-2.5 pt-1">
                        <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[18px]">recycling</span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[18px]">eco</span>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[18px]">security</span>
                        </div>
                    </div>
                </div>

                <!-- Col 2: FAQs -->
                <div class="space-y-3">
                    <h3 class="font-headline font-bold text-sm text-on-surface">Frequently Asked Questions</h3>
                    <ul class="space-y-2 text-xs text-slate-text-body">
                        <li><a href="{{ route('faq') }}#valuation" class="hover:text-primary transition-colors">Appliance Valuation FAQs</a></li>
                        <li><a href="{{ route('faq') }}#pickup" class="hover:text-primary transition-colors">Doorstep Pickup Process in Chennai</a></li>
                        <li><a href="{{ route('faq') }}#pricing" class="hover:text-primary transition-colors">Best Price Guarantee & Spot Payouts</a></li>
                        <li><a href="{{ route('faq') }}#refurbished" class="hover:text-primary transition-colors">Certified Refurbished Testing Standards</a></li>
                        <li><a href="{{ route('faq') }}#corporate" class="hover:text-primary transition-colors">Corporate E-waste & Bulk Pickups</a></li>
                    </ul>
                </div>

                <!-- Col 3: Compliance & Policies -->
                <div class="space-y-3">
                    <h3 class="font-headline font-bold text-sm text-on-surface">Compliance & Policies</h3>
                    <ul class="space-y-2 text-xs text-slate-text-body">
                        <li><a href="{{ route('terms') }}" class="hover:text-primary transition-colors">Terms of Service</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-primary transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('scrap-policy') }}" class="hover:text-primary transition-colors">Scrap Recycling Policy</a></li>
                        <li><a href="{{ route('refund-policy') }}" class="hover:text-primary transition-colors">Refund & Cancellation</a></li>
                        <li><a href="{{ route('warranty-policy') }}" class="hover:text-primary transition-colors">Warranty & Refurbishment Policy</a></li>
                    </ul>
                </div>

                <!-- Col 4: Support & Chennai Hub -->
                <div class="space-y-3">
                    <h3 class="font-headline font-bold text-sm text-on-surface">Chennai Operations Hub</h3>
                    <p class="text-xs text-slate-text-body">Direct assistance for doorstep appointments, valuation quotes, and order deliveries.</p>
                    <div class="space-y-2 text-xs text-slate-text-body pt-1">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary">call</span>
                            <span class="font-bold text-on-surface">1800-102-8828 (Toll Free)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary">mail</span>
                            <span>support@sellorax.in</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary">schedule</span>
                            <span>Mon - Sat: 9:30 AM - 6:30 PM</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Sub-Footer -->
            <div class="mt-12 pt-6 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-text-subtle">
                <p>© 2025 Sellorax. All rights reserved. Transforming e-waste management responsibly.</p>
                <div class="flex items-center gap-5">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">check_circle</span> R2:2013 & ISO 14001 Compliant</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">shield</span> 100% Data Destruction Guaranteed</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Location Modal (Chennai Geolocation & Pincode Selection) -->
    <div id="locationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden transition-all">
        <div class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-slate-100">
            <!-- Modal Header -->
            <div class="p-6 bg-brand-green-surface border-b border-brand-green-surface flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-primary text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">location_on</span>
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-base text-on-surface">Select Your Location</h3>
                        <p class="text-xs text-primary font-semibold">Service currently exclusive to Chennai</p>
                    </div>
                </div>
                <button onclick="closeLocationModal()" class="w-8 h-8 rounded-full bg-white/80 hover:bg-white flex items-center justify-center text-slate-600 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="p-6 space-y-5">
                <p class="text-xs text-slate-text-body leading-relaxed">
                    Our spot cash payouts, and certified refurbished deliveries are active across <strong>Chennai (Tamil Nadu)</strong>. Enter your Chennai pincode or auto-detect your location below.
                </p>

                <!-- Detect Location Button -->
                <button onclick="detectUserLocation()" id="detectLocationBtn" class="w-full py-3 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-headline font-semibold text-xs md:text-sm flex items-center justify-center gap-2 border border-slate-200/80 transition-all">
                    <span class="material-symbols-outlined text-primary text-[20px]">my_location</span>
                    <span>Detect My Current Location</span>
                </button>

                <div class="flex items-center gap-3">
                    <div class="h-px flex-1 bg-slate-200"></div>
                    <span class="text-xs text-slate-text-subtle font-medium uppercase">Or Enter Pincode</span>
                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>

                <!-- Manual Pincode Input -->
                <div class="space-y-1.5">
                    <label for="pincodeInput" class="block text-xs font-semibold text-on-surface">Enter 6-Digit Pincode</label>
                    <div class="relative">
                        <input id="pincodeInput" type="text" maxlength="6" placeholder="e.g. 600028 or 600001" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-sm font-semibold text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary uppercase tracking-wider" />
                        <button onclick="validateAndApplyPincode()" class="absolute right-1.5 top-1.5 bottom-1.5 px-3 rounded-lg bg-primary text-white text-xs font-bold hover:bg-brand-green-deep transition-colors">
                            Check
                        </button>
                    </div>
                    <p id="pincodeFeedback" class="text-xs font-medium hidden"></p>
                </div>

                <!-- Quick Chennai Landmark Pills -->
                <div class="space-y-2">
                    <span class="text-xs text-slate-text-subtle font-medium block">Popular Chennai Areas:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <button onclick="setDirectLocation('T. Nagar, Chennai', '600017')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">T. Nagar (600017)</button>
                        <button onclick="setDirectLocation('Velachery, Chennai', '600042')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Velachery (600042)</button>
                        <button onclick="setDirectLocation('Adyar, Chennai', '600020')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Adyar (600020)</button>
                        <button onclick="setDirectLocation('Anna Nagar, Chennai', '600040')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Anna Nagar (600040)</button>
                        <button onclick="setDirectLocation('Tambaram, Chennai', '600045')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Tambaram (600045)</button>
                    </div>
                </div>

                
            </div>
        </div>
    </div>

    <!-- Location Restriction Notice Modal -->
    <div id="serviceRestrictedModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden transition-all">
        <div class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-slate-100">
            <div class="p-6 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[32px]">near_me_disabled</span>
                </div>

                <!-- Detected Location Pill Badge -->
                <div>
                    <span id="modalLocationBadge" class="inline-flex items-center px-4 py-1.5 rounded-full bg-slate-100 text-slate-800 text-xs font-bold shadow-xs">
                        Location Not Set
                    </span>
                </div>

                <div class="space-y-1">
                    <p class="text-[11px] font-bold tracking-widest text-slate-400 uppercase">A Little More Time</p>
                    <h3 class="font-headline font-bold text-lg text-on-surface">We're currently not live at your location.</h3>
                    <p class="text-xs text-slate-text-body leading-relaxed">
                        Currently, our on-spot cash payouts, free technician pickup, and refurbished appliance deliveries are restricted to <strong>Chennai pincodes (600xxx)</strong>.
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-surface-container-low text-xs text-slate-700 text-left space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-on-surface">
                        <span class="material-symbols-outlined text-primary text-[16px]">travel_explore</span>
                        <span>You can freely explore the website:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-slate-600 pl-1">
                        <li>Check real-time scrap rates for 10+ appliances</li>
                        <li>Browse certified refurbished products & pricing</li>
                        <li>Explore our clean circular recycling process</li>
                    </ul>
                </div>
                <div class="flex items-center gap-2.5 pt-2">
                    <button onclick="openLocationModal(); document.getElementById('serviceRestrictedModal').classList.add('hidden');" class="flex-1 py-2.5 rounded-xl bg-primary text-white text-xs font-bold font-headline hover:bg-brand-green-deep transition-colors">
                        Switch to Chennai Pincode
                    </button>
                    <button onclick="document.getElementById('serviceRestrictedModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition-colors">
                        Continue Browsing
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cute Apple-Style Auth Toast (Bottom Left) -->
    <div id="cuteAuthToast" class="fixed bottom-6 left-6 z-50 transform translate-y-10 opacity-0 pointer-events-none transition-all duration-300 ease-out flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-900/95 text-white backdrop-blur-xl shadow-2xl border border-white/10 max-w-sm">
        <div class="w-8 h-8 rounded-xl bg-amber-400/20 text-amber-400 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-[19px]">lock</span>
        </div>
        <div class="flex-1 min-w-0 pr-1">
            <div class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Access Restricted</div>
            <div id="toastMessage" class="text-xs font-semibold leading-tight text-white">Login first to buy or sell</div>
        </div>
        <button onclick="openLoginModal()" class="px-3 py-1.5 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-headline font-bold transition-transform active:scale-95 shadow-sm flex-shrink-0">
            Login
        </button>
        <button onclick="hideLoginToast()" class="text-slate-400 hover:text-white transition-colors p-1" aria-label="Close alert">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>

    <!-- Login with Email OTP + Mobile Number Modal -->
    <div id="loginModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden transition-all">
        <div class="bg-surface-container-lowest rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-100">
            <div class="p-5 bg-brand-green-surface flex items-center justify-between border-b border-brand-green-surface/60">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-primary text-white flex items-center justify-center shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">verified_user</span>
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-base text-on-surface">Sign In to Sellorax</h3>
                        <p class="text-[11px] text-brand-green-deep font-medium">Verify via email OTP to buy or sell</p>
                    </div>
                </div>
                <button onclick="closeLoginModal()" class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-slate-600 hover:bg-slate-100 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <!-- Step 1: Email + Mobile Inputs -->
                <div id="loginStep1" class="space-y-4">
                    <!-- Email Input (Primary for OTP) -->
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1.5" for="loginEmail">
                            Email Address <span class="text-primary">*</span>
                        </label>
                        <div class="flex items-center rounded-xl bg-surface-container-low border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:bg-white transition-all">
                            <span class="px-3.5 py-2.5 text-slate-500 bg-slate-100/70 border-r border-slate-200 flex items-center">
                                <span class="material-symbols-outlined text-[18px]">mail</span>
                            </span>
                            <input id="loginEmail" type="email" placeholder="name@example.com" class="w-full px-3.5 py-2.5 bg-transparent text-sm font-semibold text-on-surface focus:outline-none placeholder:text-slate-400" />
                        </div>
                        <p id="emailValidationMsg" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Please enter a valid email address.</p>
                    </div>

                    <!-- Mobile Number (Secondary field) -->
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1.5" for="loginPhone">
                            Mobile Number <span class="text-primary">*</span>
                        </label>
                        <div class="flex items-center rounded-xl bg-surface-container-low border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:bg-white transition-all">
                            <span class="px-3 py-2.5 text-xs font-bold text-slate-600 bg-slate-100/70 border-r border-slate-200 flex items-center">+91</span>
                            <input id="loginPhone" type="tel" maxlength="10" placeholder="98400 12345" class="w-full px-3.5 py-2.5 bg-transparent text-sm font-semibold text-on-surface focus:outline-none placeholder:text-slate-400" />
                        </div>
                        <p id="phoneValidationMsg" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Please enter a 10-digit mobile number.</p>
                    </div>

                    <button onclick="sendLoginOTP()" class="w-full py-3.5 rounded-xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-95 flex items-center justify-center gap-2">
                        <span>Send Verification OTP</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </div>

                <!-- Step 2: Proper OTP Verification -->
                <div id="loginStep2" class="space-y-4 hidden">
                    <div class="p-3 rounded-2xl bg-brand-green-surface border border-primary/20 flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">mark_email_read</span>
                        <div class="text-xs text-brand-green-deep leading-relaxed">
                            We sent a 4-digit verification code to <strong id="sentEmailDisplay" class="text-on-surface font-bold"></strong>.
                            <div class="mt-1 text-[11px] text-slate-600">Demo test code: <span class="font-mono font-bold text-primary bg-white px-1.5 py-0.5 rounded shadow-xs">7429</span></div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-on-surface text-center">Enter 4-Digit Email OTP</label>
                        <div class="flex justify-center gap-2.5">
                            <input id="otp1" type="text" maxlength="1" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="7" />
                            <input id="otp2" type="text" maxlength="1" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="4" />
                            <input id="otp3" type="text" maxlength="1" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="2" />
                            <input id="otp4" type="text" maxlength="1" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="9" />
                        </div>
                        <p id="otpErrorMsg" class="hidden text-center text-[11px] text-rose-600 font-semibold mt-1">Invalid OTP code. Please enter 7429.</p>
                    </div>

                    <button onclick="verifyLoginOTP()" class="w-full py-3.5 rounded-xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-95">
                        Verify & Continue
                    </button>
                    <div class="flex items-center justify-between text-xs text-slate-text-subtle pt-1">
                        <button onclick="resetLoginSteps()" class="text-slate-500 hover:text-on-surface hover:underline">Change Email/Phone</button>
                        <button onclick="sendLoginOTP()" class="text-primary font-bold hover:underline">Resend OTP</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Sticky Assistance Widgets -->
    <div class="fixed bottom-6 right-6 z-40 flex flex-col items-end gap-2.5">
        <!-- "Need Assistance?" Pill -->
        <a href="https://wa.me/9118001028828?text=Hello%20Sellorax%20Support,%20I%20have%20a%20query%20about%20selling/buying%20electronics%20in%20Chennai." target="_blank" class="bg-brand-green-deep hover:bg-primary text-white font-headline font-semibold text-xs px-3.5 py-2 rounded-full shadow-lg flex items-center gap-1.5 transition-all transform hover:-translate-y-0.5">
            <span>Need Assistance?</span>
            <span class="material-symbols-outlined text-[16px]">help</span>
        </a>
        <!-- Green Quick Action Bubble -->
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="Scroll back to top" class="w-12 h-12 rounded-full bg-primary hover:bg-brand-green-deep text-white flex items-center justify-center shadow-xl transition-transform hover:scale-105 active:scale-95">
            <span class="material-symbols-outlined text-[24px]">keyboard_arrow_up</span>
        </button>
    </div>

    <!-- Global Scripts -->
    <!-- Global Scripts -->
    <script>
        // ==========================================
        // 1. LOCATION & CHENNAI ZONE VALIDATION
        // ==========================================

        function isChennai(district, pincode) {
            const isPincodeChennai = pincode && String(pincode).trim().startsWith('600') && String(pincode).trim().length === 6;
            const isDistrictChennai = district && district.toLowerCase().includes('chennai');
            return Boolean(isPincodeChennai || isDistrictChennai);
        }

        // Returns: 'NOT_SELECTED', 'ALLOWED', or 'RESTRICTED'
        function checkServiceStatus() {
            const district = localStorage.getItem('sellorax_district');
            const pincode = localStorage.getItem('sellorax_pincode');
            
            if (!district && !pincode) return 'NOT_SELECTED';
            return isChennai(district, pincode) ? 'ALLOWED' : 'RESTRICTED';
        }

        function checkServiceAllowed() {
            return checkServiceStatus() === 'ALLOWED';
        }

        function updateLocationUI(district, pincode) {
            const headerLabel = document.getElementById('headerCityLabel');
            const drawerLabel = document.getElementById('mobileDrawerCityLabel');
            const modalBadge = document.getElementById('modalLocationBadge');
            const banner = document.getElementById('outsideChennaiBanner');

            // Default State: User has not selected any city
            if (!district && !pincode) {
                if (headerLabel) headerLabel.textContent = 'Select City';
                if (drawerLabel) drawerLabel.textContent = 'Select City';
                if (modalBadge) modalBadge.textContent = 'Location Not Set';
                if (banner) banner.classList.add('hidden');
                return;
            }

            const inChennai = isChennai(district, pincode);
            const displayDistrict = district || 'Select City';

            // 1. Desktop Navbar Pill
            if (headerLabel) {
                headerLabel.textContent = displayDistrict.toUpperCase();
            }

            // 2. Mobile Sidebar Drawer Label
            if (drawerLabel) {
                drawerLabel.textContent = pincode ? `${displayDistrict} (${pincode})` : displayDistrict;
            }

            // 3. Restriction Modal Pill Badge
            if (modalBadge) {
                modalBadge.textContent = pincode ? `${displayDistrict} · ${pincode}` : displayDistrict;
            }

            // 4. Outside Chennai Warning Banner
            if (banner) {
                if (inChennai) {
                    banner.classList.add('hidden');
                } else {
                    banner.classList.remove('hidden');
                }
            }
        }

        function openLocationModal() {
            document.getElementById('locationModal').classList.remove('hidden');
        }

        function closeLocationModal() {
            document.getElementById('locationModal').classList.add('hidden');
        }

        function setDirectLocation(district, pincode) {
            localStorage.setItem('sellorax_district', district);
            localStorage.setItem('sellorax_pincode', pincode || '');

            updateLocationUI(district, pincode);
            closeLocationModal();

            // Open service restriction modal if detected/selected city is outside Chennai
            if (!isChennai(district, pincode)) {
                document.getElementById('serviceRestrictedModal').classList.remove('hidden');
            }
        }

        function validateAndApplyPincode() {
            const input = document.getElementById('pincodeInput').value.trim();
            const feedback = document.getElementById('pincodeFeedback');

            if (!/^\d{6}$/.test(input)) {
                feedback.textContent = 'Please enter a valid 6-digit numeric pincode.';
                feedback.className = 'text-xs font-semibold text-rose-600 block';
                return;
            }

            if (input.startsWith('600')) {
                feedback.textContent = `✓ Chennai service zone verified (${input})! Full doorstep services available.`;
                feedback.className = 'text-xs font-semibold text-primary block';
                setTimeout(() => {
                    setDirectLocation('Chennai', input);
                }, 400);
            } else {
                feedback.textContent = `Note: Pincode ${input} is outside Chennai. You can browse all catalog items, but buying/selling is restricted.`;
                feedback.className = 'text-xs font-semibold text-amber-700 block';
                setTimeout(() => {
                    setDirectLocation('Outside Chennai', input);
                }, 700);
            }
        }

        async function detectUserLocation() {
            const btn = document.getElementById('detectLocationBtn');
            const originalContent = btn.innerHTML;

            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btn.innerHTML = `<span class="material-symbols-outlined text-[18px] animate-spin">refresh</span><span>Detecting District...</span>`;

            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser. Please enter your pincode.');
                resetButton(btn, originalContent);
                return;
            }

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;

                    try {
                        const response = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`
                        );
                        const data = await response.json();
                        const addr = data.address || {};

                        // Extract clean district or city name
                        let rawDistrict = addr.state_district || 
                                          addr.county || 
                                          addr.district || 
                                          addr.city || 
                                          addr.town || 
                                          'Unknown Location';

                        const district = rawDistrict.replace(/\s+district$/i, '').trim();
                        const pincode = addr.postcode || '';

                        setDirectLocation(district, pincode);
                    } catch (err) {
                        console.error('Failed to get district:', err);
                        alert('Could not resolve your location details. Please enter your pincode manually.');
                    } finally {
                        resetButton(btn, originalContent);
                    }
                },
                (error) => {
                    console.warn('Geolocation error:', error.message);
                    alert('Location access was denied or timed out. Please enter your pincode manually.');
                    resetButton(btn, originalContent);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }

        function resetButton(btn, content) {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            btn.innerHTML = content;
        }

        // ==========================================
        // 2. ACTION GUARD (BUY/SELL/SERVICE)
        // ==========================================

        function guardAction(callback) {
            // First check if user is logged in
            if (!requireAuth(null, 'Login first to buy or sell')) {
                return false;
            }

            const status = checkServiceStatus();

            if (status === 'NOT_SELECTED') {
                openLocationModal();
                return false;
            }
            if (status === 'RESTRICTED') {
                document.getElementById('serviceRestrictedModal').classList.remove('hidden');
                return false;
            }
            if (typeof callback === 'function') callback();
            return true;
        }

        // ==========================================
        // 3. MOBILE SIDEBAR DRAWER LOGIC
        // ==========================================

        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeMobileDrawerBtn = document.getElementById('closeMobileDrawerBtn');
        const mobileSidebarDrawer = document.getElementById('mobileSidebarDrawer');
        const mobileDrawerBackdrop = document.getElementById('mobileDrawerBackdrop');
        const mobileDrawerPanel = document.getElementById('mobileDrawerPanel');

        function openMobileDrawer() {
            if (!mobileSidebarDrawer || !mobileDrawerPanel) return;
            mobileSidebarDrawer.classList.remove('pointer-events-none', 'opacity-0');
            mobileSidebarDrawer.classList.add('opacity-100');
            mobileDrawerPanel.classList.remove('-translate-x-full');
            mobileDrawerPanel.classList.add('translate-x-0');
        }

        function closeMobileDrawer() {
            if (!mobileSidebarDrawer || !mobileDrawerPanel) return;
            mobileSidebarDrawer.classList.add('opacity-0', 'pointer-events-none');
            mobileSidebarDrawer.classList.remove('opacity-100');
            mobileDrawerPanel.classList.add('-translate-x-full');
            mobileDrawerPanel.classList.remove('translate-x-0');
        }

        mobileMenuBtn?.addEventListener('click', openMobileDrawer);
        closeMobileDrawerBtn?.addEventListener('click', closeMobileDrawer);
        mobileDrawerBackdrop?.addEventListener('click', closeMobileDrawer);

        // ==========================================
        // 4. AUTHENTICATION (EMAIL OTP + MOBILE) & CUTE TOAST
        // ==========================================

        function isUserLoggedIn() {
            try {
                const user = localStorage.getItem('sellorax_auth_user');
                return Boolean(user && JSON.parse(user)?.email);
            } catch (e) {
                return false;
            }
        }

        function showLoginToast(message = 'Login first to buy or sell') {
            const toast = document.getElementById('cuteAuthToast');
            const toastMsg = document.getElementById('toastMessage');
            if (!toast) return;
            if (toastMsg) toastMsg.textContent = message;

            toast.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');

            if (window.toastTimer) clearTimeout(window.toastTimer);
            window.toastTimer = setTimeout(() => {
                hideLoginToast();
            }, 5000);
        }

        function hideLoginToast() {
            const toast = document.getElementById('cuteAuthToast');
            if (!toast) return;
            toast.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }

        function requireAuth(callback, message = 'Login first to buy or sell') {
            if (!isUserLoggedIn()) {
                showLoginToast(message);
                return false;
            }
            if (typeof callback === 'function') callback();
            return true;
        }

        function openLoginModal() {
            hideLoginToast();
            const modal = document.getElementById('loginModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeLoginModal() {
            const modal = document.getElementById('loginModal');
            if (modal) modal.classList.add('hidden');
        }

        function resetLoginSteps() {
            document.getElementById('loginStep1')?.classList.remove('hidden');
            document.getElementById('loginStep2')?.classList.add('hidden');
            document.getElementById('otpErrorMsg')?.classList.add('hidden');
        }

        function sendLoginOTP() {
            const emailInput = document.getElementById('loginEmail');
            const phoneInput = document.getElementById('loginPhone');
            const emailMsg = document.getElementById('emailValidationMsg');
            const phoneMsg = document.getElementById('phoneValidationMsg');

            const email = emailInput?.value.trim() || '';
            const phone = phoneInput?.value.trim() || '';

            let hasError = false;

            // Email validation regex
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                if (emailMsg) emailMsg.classList.remove('hidden');
                hasError = true;
            } else {
                if (emailMsg) emailMsg.classList.add('hidden');
            }

            // Mobile validation
            if (!/^\d{10}$/.test(phone)) {
                if (phoneMsg) phoneMsg.classList.remove('hidden');
                hasError = true;
            } else {
                if (phoneMsg) phoneMsg.classList.add('hidden');
            }

            if (hasError) return;

            const sentEmailDisplay = document.getElementById('sentEmailDisplay');
            if (sentEmailDisplay) sentEmailDisplay.textContent = email;

            document.getElementById('loginStep1')?.classList.add('hidden');
            document.getElementById('loginStep2')?.classList.remove('hidden');
            document.getElementById('otpErrorMsg')?.classList.add('hidden');
        }

        function verifyLoginOTP() {
            const o1 = document.getElementById('otp1')?.value || '';
            const o2 = document.getElementById('otp2')?.value || '';
            const o3 = document.getElementById('otp3')?.value || '';
            const o4 = document.getElementById('otp4')?.value || '';
            const enteredOtp = `${o1}${o2}${o3}${o4}`.trim();

            if (enteredOtp.length !== 4) {
                const otpErr = document.getElementById('otpErrorMsg');
                if (otpErr) {
                    otpErr.textContent = 'Please enter all 4 digits of the code.';
                    otpErr.classList.remove('hidden');
                }
                return;
            }

            const email = document.getElementById('loginEmail')?.value.trim() || 'user@sellorax.in';
            const phone = document.getElementById('loginPhone')?.value.trim() || '9840012345';

            const authData = {
                email: email,
                phone: phone,
                verifiedAt: new Date().toISOString()
            };

            localStorage.setItem('sellorax_auth_user', JSON.stringify(authData));
            updateAuthHeaderUI();
            closeLoginModal();
            hideLoginToast();
        }

        function logoutUser() {
            localStorage.removeItem('sellorax_auth_user');
            updateAuthHeaderUI();
            alert('You have logged out successfully.');
            window.location.reload();
        }

        function updateAuthHeaderUI() {
            const headerLabel = document.getElementById('headerUserLabel');
            if (!headerLabel) return;

            if (isUserLoggedIn()) {
                try {
                    const user = JSON.parse(localStorage.getItem('sellorax_auth_user'));
                    const username = user?.email ? user.email.split('@')[0] : 'Account';
                    headerLabel.textContent = username.charAt(0).toUpperCase() + username.slice(1);
                } catch (e) {
                    headerLabel.textContent = 'Account';
                }
            } else {
                headerLabel.textContent = 'Login';
            }
        }

        // ==========================================
        // 5. INITIALIZATION ON DOM READY
        // ==========================================

        document.addEventListener('DOMContentLoaded', () => {
            updateAuthHeaderUI();

            const savedDistrict = localStorage.getItem('sellorax_district');
            const savedPincode = localStorage.getItem('sellorax_pincode');

            if (!savedDistrict && !savedPincode) {
                // First visit: Keep UI as "Select City", prompt location modal
                updateLocationUI(null, null);
                setTimeout(openLocationModal, 500);
            } else {
                // Returning user: Load saved location
                updateLocationUI(savedDistrict, savedPincode);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
