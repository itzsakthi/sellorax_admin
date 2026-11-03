@extends('layouts.app')

@section('title', $product['name'] . ' Scrap Valuation in Chennai - EasySell')

@section('content')
<!-- Breadcrumbs & Quick Meta Container (No secondary banner here - banner is only on Home screen) -->
<div class="w-full bg-surface-container-lowest py-3.5 border-b border-slate-100 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-3">
        <nav class="flex items-center gap-2 text-xs text-slate-text-subtle font-medium">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">home</span>
                Home
            </a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('sell-scrap') }}" class="hover:text-primary transition-colors">Sell Scrap</a>
            <span class="text-slate-300">/</span>
            <span class="text-on-surface font-bold">{{ $product['name'] }}</span>
        </nav>
        <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-brand-green-deep text-xs font-semibold">
            <span class="material-symbols-outlined text-[15px] fill-1">verified</span>
            <span>EasySell Circular Recycling Protocol • ISO 14001 Compliant</span>
        </div>
    </div>
</div>

<!-- Main Showcase & Assessment Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Appliance Media, Gallery & Eco Metrics (5 cols) -->
        <div class="lg:col-span-5 flex flex-col gap-6">
            <!-- Main Showcase Box -->
            <div class="w-full bg-surface-container-lowest rounded-3xl p-6 border border-slate-100 shadow-sm relative flex flex-col items-center">
                <!-- Floating Guarantee Chip -->
                <div class="absolute top-4 left-4 z-10 flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-surface-container-low shadow-xs border border-slate-200/60">
                    <span class="material-symbols-outlined text-primary text-[18px]">verified_user</span>
                    <span class="text-xs font-bold font-headline text-on-surface">Guaranteed Valuation</span>
                </div>
                <!-- Payout Speed Pill -->
                <div class="absolute top-4 right-4 z-10 flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed text-xs font-bold font-headline shadow-xs">
                    <span class="material-symbols-outlined text-[14px]">bolt</span>
                    <span>Same-Day Pickup</span>
                </div>

                <!-- Appliance Image -->
                <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden flex items-center justify-center p-6 bg-gradient-to-b from-surface-subtle to-surface-container-lowest relative my-4">
                    <img id="mainDisplayImg" src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" />
                    <div class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-white/90 text-[10px] font-mono text-slate-text-subtle backdrop-blur-sm border border-slate-100 shadow-xs">
                        Ref: {{ strtoupper($product['slug']) }}
                    </div>
                </div>

                <!-- Thumbnail Gallery -->
                <div class="w-full grid grid-cols-4 gap-2 pt-2">
                    <button type="button" class="aspect-square rounded-xl bg-surface-subtle p-1.5 overflow-hidden ring-2 ring-primary transition-all flex flex-col items-center justify-center">
                        <img src="{{ $product['image'] }}" class="w-full h-full object-contain" alt="Thumbnail 1" />
                    </button>
                    <button type="button" class="aspect-square rounded-xl bg-surface-subtle p-1.5 overflow-hidden hover:bg-surface-container transition-all flex flex-col items-center justify-center">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCkKH719ghwaoTffeWxxIX2SWcWs_pIeF7Drhxm5JbylYujA1Zp4gvtzp80k17WuIFyv9dZ8syxTfEoAWU6r5zsJD74ln55Ht9fHFwfRtJP5rYWdvsMy1gW3vDaRLllJask7ax2Sk1qbQDlL_X9OdCIAMZcPztFIH1lSwKJ73xDqvcRgH1-uI1ieb_rykHcwE3-3y6s-jxPBLW6CJacjMHjJ-5H3TelFJQGbdzzUCFP" class="w-full h-full object-contain" alt="Thumbnail 2" />
                    </button>
                    <button type="button" class="aspect-square rounded-xl bg-surface-subtle p-1.5 overflow-hidden hover:bg-surface-container transition-all flex flex-col items-center justify-center">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDx_4LqckUW30oBIXZiJ4flJlRXvJEsyz_O1ATVv38S9KNqwbMzbybmFWyW3m6dkL5-F3I8JKXZ_SviIaqTpLUOx_duFSUW8duARLajyGuQiS-FnlJszetQOop3_jYv2ETgrwXbyf1YWD3_deCND5RwMGWCtoM3Q5vfX5LounUn7Wb9d5aArQvYscATBN-pjj59TjC535Vj5m1gqiMB97bctoGVixs03dzRYX4Zz4sk" class="w-full h-full object-contain" alt="Thumbnail 3" />
                    </button>
                    <button type="button" class="aspect-square rounded-xl bg-surface-subtle p-1.5 overflow-hidden hover:bg-surface-container transition-all flex flex-col items-center justify-center">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBfctEGNOiXIR8n8qkkFXOuAemPTByoY4n-VEMsaQCbbbbTIcyGknhEj3WzI-9ldqKhfg4hPPP2g_peIajn9noZCXIM5nzWCBcqs10M3DJP4DyrKTLKwFmqvbga3PbQf87eKwQDIKu-JUpGKAoJKrj2IihKK3TqMZ1kVW-rV5TVFnxcuO7QBECS7WJWl4Eevu8fSHbZFnORo6pM3c9LwaVJejE5krHsWz8akBOHx9Yo" class="w-full h-full object-contain" alt="Thumbnail 4" />
                    </button>
                </div>
            </div>

            <!-- Valuation Range & Payment Card -->
            <div class="w-full bg-surface-container-lowest rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-text-subtle font-headline font-bold uppercase tracking-wider">Estimated Scrap Market Value</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-brand-green-surface text-brand-green-deep text-[11px] font-bold">Live Chennai Index</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline text-2xl sm:text-3xl font-extrabold text-primary">₹{{ number_format($product['base_price']) }} – ₹{{ number_format($product['max_price']) }}</span>
                    <span class="text-xs text-slate-text-subtle">avg. metro payout</span>
                </div>
                <div class="p-4 rounded-2xl bg-surface-container-low flex items-start gap-3 border border-slate-200/60">
                    <span class="material-symbols-outlined text-primary text-[24px] mt-0.5">account_balance_wallet</span>
                    <div class="space-y-0.5">
                        <span class="text-xs font-bold text-on-surface font-headline block">Instant Doorstep Payout</span>
                        <span class="text-xs text-slate-text-subtle leading-relaxed block">
                            Direct UPI or IMPS transfer credited to your bank account before our technician loads the appliance.
                        </span>
                    </div>
                </div>
                <!-- Eco Metrics -->
                <div class="pt-2 flex items-center justify-between text-xs text-slate-text-body border-t border-slate-100">
                    <div class="flex items-center gap-1.5 font-semibold text-brand-green-deep">
                        <span class="material-symbols-outlined text-[18px]">eco</span>
                        <span>{{ $product['co2_saved'] }} CO₂ Saved</span>
                    </div>
                    <span class="text-slate-300">•</span>
                    <div class="flex items-center gap-1.5 font-semibold text-brand-green-deep">
                        <span class="material-symbols-outlined text-[18px]">recycling</span>
                        <span>{{ $product['recycled_pct'] }} Material Recycled</span>
                    </div>
                </div>
            </div>

            <!-- Zero Cost Logistics -->
            <div class="w-full p-4 rounded-2xl bg-surface-container-low border border-slate-200/60 flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center flex-shrink-0 shadow-xs text-primary">
                    <span class="material-symbols-outlined text-[22px]">security</span>
                </div>
                <div>
                    <span class="text-xs font-bold text-on-surface font-headline block">Zero Cost Doorstep Logistics</span>
                    <span class="text-[11px] text-slate-text-subtle">Free uninstallation & heavy lifting handled by our certified e-waste crew in Chennai.</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Interactive Drop-Down Questionnaire & Dynamic Fixed Price Generator (7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-6">
            <div class="w-full bg-surface-container-lowest rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm space-y-6">
                <!-- Header -->
                <div class="space-y-2 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-primary text-[11px] font-bold uppercase tracking-wider font-headline">Fast Diagnostic</span>
                        <span class="text-xs text-slate-text-subtle">Takes &lt; 60 seconds</span>
                    </div>
                    <h1 class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface">
                        Get Exact Scrap Price for {{ $product['name'] }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                        Answer 5 quick dropdown questions regarding your appliance to receive a 100% price-lock quote guaranteed at your doorstep in Chennai.
                    </p>
                </div>

                <!-- Dropdown Form Questionnaire -->
                <form id="scrapValuationForm" class="space-y-5" onsubmit="event.preventDefault();">
                    <!-- Dropdown 1: Capacity / Size / Variant -->
                    <div class="space-y-2">
                        <label for="variantSelect" class="block text-xs font-bold text-on-surface flex items-center justify-between">
                            <span>1. Select Size</span>
                            <span class="text-[11px] text-primary font-semibold">Impacts material recovery</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">scale</span>
                            <select id="variantSelect" class="w-full pl-11 pr-10 py-3 rounded-xl bg-surface-subtle border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                                <option value="large" selected>Large / Standard Capacity (1.5 Ton / 43-55" / 240L+)</option>
                                <option value="compact">Compact / Small Capacity (1.0 Ton / 32" / 190L)</option>
                                <option value="heavy">Heavy Commercial / Extra Large (2.0 Ton+ / 65"+ / Side-by-Side)</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- Dropdown 2: Select Brand -->
                    <div class="space-y-2">
                        <label for="brandSelect" class="block text-xs font-bold text-on-surface">2. Select Brand</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">branding_watermark</span>
                            <select id="brandSelect" class="w-full pl-11 pr-10 py-3 rounded-xl bg-surface-subtle border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                                <option value="voltas" selected>Voltas / Tata</option>
                                <option value="samsung">Samsung</option>
                                <option value="lg">LG Electronics</option>
                                <option value="daikin">Daikin</option>
                                <option value="whirlpool">Whirlpool</option>
                                <option value="godrej">Godrej</option>
                                <option value="sony">Sony BRAVIA</option>
                                <option value="other">Other Brand / Local Assembly</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- Dropdown 3: Working & Physical Condition -->
                    <div class="space-y-2" style="display: none">
                        <label for="conditionSelect" class="block text-xs font-bold text-on-surface flex items-center justify-between">
                            <span>3. Operational & Functional Condition</span>
                            <span class="text-[11px] text-tertiary flex items-center gap-0.5">
                                <span class="material-symbols-outlined text-[14px]">info</span> Affects base quotation
                            </span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">settings_power</span>
                            <select id="conditionSelect" class="w-full pl-11 pr-10 py-3 rounded-xl bg-surface-subtle border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                                <option value="working_fine" selected>Working Perfectly (Cooling / Spinning / Displaying clear)</option>
                                <option value="minor_fault">Turns On but Has Fault (Low cooling, noise, lines on screen)</option>
                                <option value="dead_scrap">Completely Dead / Heavy Scrap / Burnt Compressor / Broken</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- Dropdown 4: Internal Material / Coil Type -->
                    <div class="space-y-2" style="display: none">
                        <label for="materialSelect" class="block text-xs font-bold text-on-surface">4. Condenser Coil / Internal Metal Type</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">view_in_ar</span>
                            <select id="materialSelect" class="w-full pl-11 pr-10 py-3 rounded-xl bg-surface-subtle border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                                <option value="pure_copper" selected>100% Pure Copper Coil (Highest Valuation)</option>
                                <option value="aluminium">Aluminium Alloy Condenser / Drum</option>
                                <option value="not_sure">Not Sure (Technician will check on digital scale)</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- Dropdown 5: Age of the Appliance -->
                    <div class="space-y-2" style="display: none">
                        <label for="ageSelect" class="block text-xs font-bold text-on-surface">5. Age of the Appliance</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">history_toggle_off</span>
                            <select id="ageSelect" class="w-full pl-11 pr-10 py-3 rounded-xl bg-surface-subtle border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                                <option value="under_3">Under 3 Years Old</option>
                                <option value="3_to_7" selected>Between 3 to 7 Years Old</option>
                                <option value="above_7">Above 7 Years Old</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">expand_more</span>
                        </div>
                    </div>
                </form>

                <!-- Calculated Price Highlight Card -->
                <div class="w-full rounded-3xl bg-gradient-to-br from-brand-green-surface via-surface-container-low to-surface-container p-6 sm:p-7 border border-primary/20 space-y-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-primary animate-pulse"></span>
                            <span class="text-xs font-headline font-bold uppercase tracking-wider text-brand-green-deep">Locked Payout Calculation</span>
                        </div>
                        <span class="text-xs text-slate-text-subtle font-medium">Valid for Chennai Area</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <span class="text-xs text-slate-text-body font-medium block">Your Guaranteed Fixed Doorstep Price:</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span id="calculatedPrice" class="font-headline text-3xl sm:text-4xl font-extrabold text-brand-green-deep tracking-tight">₹{{ number_format($product['max_price'] - 1200) }}</span>
                                <span class="text-xs text-slate-text-subtle line-through">₹{{ number_format($product['max_price']) }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col sm:items-end gap-1 text-xs text-brand-green-deep font-semibold">
                            <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">check_circle</span> Zero Haggling Guarantee</span>
                            <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">check_circle</span> Doorstep Pickup</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2">
                        <button id="scheduleBtn" type="button" onclick="handleScheduleClick()" class="sm:col-span-8 flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-95">
                            <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                            <span>Proceed to Schedule Pickup</span>
                        </button>
                        <button id="saveQuoteBtn" type="button" onclick="handleSaveQuote()" class="sm:col-span-4 flex items-center justify-center gap-2 px-4 py-4 rounded-2xl bg-white text-slate-700 font-headline font-bold text-xs hover:bg-surface-subtle transition-all border border-slate-200/80 shadow-xs">
                            <span class="material-symbols-outlined text-[18px]">bookmark_border</span>
                            <span>Save Quote</span>
                        </button>
                    </div>

                    <div class="text-center text-[11px] text-slate-text-subtle">
                        This valuation quote is locked & valid for the next 7 days in your Chennai pincode.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Post-Scheduling Roadmap & Safety Checklist -->
<section class="w-full bg-surface-container-lowest py-16 border-t border-slate-100 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div>
            <span class="text-xs text-primary uppercase font-bold tracking-wider font-headline">Hassle-Free Fulfillment</span>
            <h2 class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface mt-1">What Happens After Scheduling?</h2>
            <p class="text-xs sm:text-sm text-slate-text-body mt-1">From quote booking to instant spot transfer in three transparent stages in Chennai.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-3xl bg-surface-subtle border border-slate-200/60 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="w-10 h-10 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-extrabold text-base">1</span>
                    <span class="material-symbols-outlined text-primary text-[28px]">event_available</span>
                </div>
                <h3 class="font-headline font-bold text-base text-on-surface">Slot Confirmation & Call</h3>
                <p class="text-xs text-slate-text-body leading-relaxed">Choose your preferred morning or evening pickup slot. Our verified field partner will call 30 minutes prior to arrival in Chennai.</p>
                <div class="mt-auto pt-2 text-xs font-semibold text-brand-green-deep flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">id_card</span>
                    <span>Uniformed & ID-verified technician</span>
                </div>
            </div>

            <div class="p-6 rounded-3xl bg-surface-subtle border border-slate-200/60 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="w-10 h-10 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-extrabold text-base">2</span>
                    <span class="material-symbols-outlined text-primary text-[28px]">qr_code_scanner</span>
                </div>
                <h3 class="font-headline font-bold text-base text-on-surface">Quick 3-Min Digital Verification</h3>
                <p class="text-xs text-slate-text-body leading-relaxed">The agent validates specs against your selected questionnaire choices. Zero awkward negotiations – what you see is what we pay.</p>
                <div class="mt-auto pt-2 text-xs font-semibold text-brand-green-deep flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">handshake</span>
                    <span>Zero-bargain policy guarantee</span>
                </div>
            </div>

            <div class="p-6 rounded-3xl bg-surface-subtle border border-slate-200/60 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="w-10 h-10 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-extrabold text-base">3</span>
                    <span class="material-symbols-outlined text-primary text-[28px]">payments</span>
                </div>
                <h3 class="font-headline font-bold text-base text-on-surface">Instant Payment & Heavy Lifting</h3>
                <p class="text-xs text-slate-text-body leading-relaxed">Funds are transferred to your preferred UPI or bank account right on the spot before unmounting and transportation to our recycling facilities.</p>
                <div class="mt-auto pt-2 text-xs font-semibold text-brand-green-deep flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                    <span>Instant E-Waste Resale Certificate</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Save Quote Toast -->
<div id="saveToast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-800">
        <span class="material-symbols-outlined text-primary-fixed text-[22px]">bookmark_added</span>
        <div>
            <div class="text-xs font-headline font-bold">Quote Saved Successfully!</div>
            <div class="text-[11px] text-slate-300">We've reserved this scrap rate for the next 7 days in Chennai.</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const baseProductPrice = {{ $product['base_price'] }};
    const maxProductPrice = {{ $product['max_price'] }};

    const variantSelect = document.getElementById('variantSelect');
    const brandSelect = document.getElementById('brandSelect');
    const conditionSelect = document.getElementById('conditionSelect');
    const materialSelect = document.getElementById('materialSelect');
    const ageSelect = document.getElementById('ageSelect');
    const priceDisplay = document.getElementById('calculatedPrice');

    function calculateValuation() {
        let price = baseProductPrice;

        if (variantSelect.value === 'heavy') price += 1200;
        else if (variantSelect.value === 'compact') price -= 600;

        if (conditionSelect.value === 'working_fine') price *= 1.25;
        else if (conditionSelect.value === 'dead_scrap') price *= 0.70;

        if (materialSelect.value === 'pure_copper') price += 800;
        else if (materialSelect.value === 'aluminium') price -= 400;

        if (ageSelect.value === 'under_3') price += 500;
        else if (ageSelect.value === 'above_7') price -= 600;

        price = Math.round(price / 50) * 50;
        if (price < 600) price = 600;

        priceDisplay.textContent = '₹' + price.toLocaleString('en-IN');
    }

    [variantSelect, brandSelect, conditionSelect, materialSelect, ageSelect].forEach(el => {
        el?.addEventListener('change', calculateValuation);
    });

    function handleScheduleClick() {
        guardAction(() => {
            const btn = document.getElementById('scheduleBtn');
            btn.innerHTML = `<span class="material-symbols-outlined text-[18px] animate-spin">refresh</span><span>Opening Schedule Calendar...</span>`;
            setTimeout(() => {
                alert(`Pickup scheduled! Our Chennai technician will call you to confirm your slot for ${priceDisplay.textContent}.`);
                btn.innerHTML = `<span class="material-symbols-outlined text-[20px]">calendar_month</span><span>Proceed to Schedule Pickup</span>`;
            }, 500);
        });
    }

    function handleSaveQuote() {
        const toast = document.getElementById('saveToast');
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.add('translate-y-24', 'opacity-0');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }, 3000);
    }

    calculateValuation();

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof isUserLoggedIn === 'function' && !isUserLoggedIn()) {
            setTimeout(() => {
                showLoginToast('Login first to buy or sell');
            }, 400);
        }
    });
</script>
@endpush
