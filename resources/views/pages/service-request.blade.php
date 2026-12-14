@extends('layouts.app')

@section('title', 'Book Appliance Service & Repair in Chennai - Sellorax')

@section('content')


<!-- Page Heading Hero Block -->
<section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-primary text-xs font-bold font-headline uppercase tracking-wider">
                <span class="material-symbols-outlined text-[15px] fill-1">build_circle</span>
                <span>Sellorax Certified Service</span>
            </div>
            <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface">Book an Appliance Service or Repair</h1>
            <p class="text-xs sm:text-sm text-slate-text-subtle max-w-2xl leading-relaxed">
                Expert doorstep diagnosis, genuine parts replacement, and multi-point tune-ups backed by our 30-day work warranty across Chennai.
            </p>
        </div>
        <!-- Quick Trust Micro-Metric -->
        <div class="flex items-center gap-3 bg-surface-container-lowest px-4 py-2.5 rounded-2xl shadow-xs border border-slate-200/60 flex-shrink-0">
            <div class="w-10 h-10 rounded-xl bg-brand-green-surface flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[22px]">timer</span>
            </div>
            <div>
                <div class="text-[11px] text-slate-text-subtle font-medium">Average Doorstep ETA</div>
                <div class="text-sm font-headline font-bold text-primary">Under 90 Minutes</div>
            </div>
        </div>
    </div>
</section>

<!-- Main Booking Layout -->
<section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: The Interactive Booking Form -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            
            <!-- Card 1: Appliance Selection Dropdown -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">1</span>
                        <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface">Choose Your Appliance</h2>
                    </div>
                    <span class="text-xs text-slate-text-subtle font-medium">Saved Sellorax purchases</span>
                </div>
                <p class="text-xs text-slate-text-body">
                    Choose from the below list of products you purchased to service in Chennai, or register a custom unit.
                </p>

                <!-- Interactive Appliance Dropdown -->
                <div class="relative">
                    <label class="sr-only" for="appliance-selector">Choose appliance</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">devices_other</span>
                        <select id="appliance-selector" onchange="updateAppliancePreview(this.value)" class="w-full pl-11 pr-10 py-3.5 rounded-2xl bg-surface-container-low border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                            <option value="voltas_ac" selected>Voltas 1.5 Ton 3-Star Inverter Split AC (Purchased: 04 Mar 2024 | Order #SL-6219)</option>
                            <option value="samsung_tv">Samsung 43" 4K Smart Crystal UHD LED TV (Purchased: 12 Jan 2025 | Order #SL-8841)</option>
                            <option value="whirlpool_fridge">Whirlpool 240L Double Door Refrigerator (Purchased: 20 Aug 2024 | Order #SL-7430)</option>
                            <option value="custom_device">+ Add another appliance not listed above (Custom Request)</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle pointer-events-none text-[20px]">expand_more</span>
                    </div>
                </div>

                <!-- Appliance Preview Card (Dynamic Container) -->
                <div id="appliance-summary-card" class="bg-surface-container-low rounded-2xl p-4 border border-slate-200/60 flex flex-col sm:flex-row items-center gap-4 transition-all">
                    <div class="w-24 h-24 rounded-xl bg-white p-2 flex items-center justify-center flex-shrink-0 shadow-xs border border-slate-100">
                        <img id="preview-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIf7Ix8QM_FgMSxZhBWGPpwkSCsqdoT2ZMVMOtLPN5qllmSGJ4PenjIhYV_vLR6icZPv0YMuRb_Tu99KYLn83z5JDxOczysBNRRtbSu_lJaKH1_Ir75iVk_asbQUHvCJREC2G588MHXXptQPjqFix3QiDvpG91l3Shzrw_RcwEmSoupoIbDO55TVQEy4d1LBxbxmBkRlAcINt3aJhG7QG2wHlJfoCXpeH1iB2ehtTl" alt="Selected Appliance" class="w-full h-full object-contain" />
                    </div>
                    <div class="flex-1 min-w-0 space-y-1 w-full text-center sm:text-left">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <span id="preview-badge" class="px-2.5 py-0.5 rounded-full bg-brand-green-surface text-brand-green-deep text-[11px] font-bold">Active Extended Coverage</span>
                            <span id="preview-order-tag" class="text-xs text-slate-text-subtle font-mono">Order #SL-6219</span>
                        </div>
                        <h3 id="preview-title" class="font-headline font-bold text-sm text-on-surface truncate">Voltas 1.5 Ton 3-Star Inverter Split AC</h3>
                        <p id="preview-date" class="text-xs text-slate-text-subtle">Delivered & Installed on 04 Mar 2024 • Serial: VLT-2024-X8911</p>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white text-primary text-xs font-semibold shadow-xs border border-slate-100">
                            <span class="material-symbols-outlined text-[16px]">verified</span>
                            <span>Verified Device</span>
                        </span>
                    </div>
                </div>

                <!-- Custom appliance fallback entry -->
                <div id="custom-appliance-entry" class="hidden bg-surface-container-low rounded-2xl p-4 space-y-3 border border-slate-200/60">
                    <div class="text-xs font-bold text-on-surface">Enter Custom Device Information</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" placeholder="Brand & Model (e.g. LG Front Load 7Kg)" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs text-on-surface focus:outline-none" />
                        <input type="text" placeholder="Approximate Purchase Year" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs text-on-surface focus:outline-none" />
                    </div>
                </div>
            </div>

            <!-- Card 2: Describe the Issue -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">2</span>
                    <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface">Describe the Issue</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="issue-selector" class="block text-xs font-bold text-on-surface mb-1.5">Primary Reported Fault</label>
                        <div class="relative">
                            <select id="issue-selector" class="w-full px-4 py-3 rounded-xl bg-surface-container-low border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:outline-none">
                                <option selected>Cooling / Heating Issue</option>
                                <option>Not Turning On / Power Fault</option>
                                <option>Unusual Noise / Vibration</option>
                                <option>Gas Leakage / Refill</option>
                                <option>General Preventive Maintenance & Deep Clean</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle pointer-events-none text-[20px]">expand_more</span>
                        </div>
                    </div>
                    <div>
                        <label for="severity-selector" class="block text-xs font-bold text-on-surface mb-1.5">Appliance Current Condition</label>
                        <div class="relative">
                            <select id="severity-selector" class="w-full px-4 py-3 rounded-xl bg-surface-container-low border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:outline-none">
                                <option>Operates intermittently</option>
                                <option>Completely unresponsive</option>
                                <option>Tripping the household MCB</option>
                                <option>Periodic servicing required only</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle pointer-events-none text-[20px]">expand_more</span>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="additional-notes" class="block text-xs font-bold text-on-surface mb-1.5">Additional Notes for Field Engineer (Optional)</label>
                    <textarea id="additional-notes" rows="2" placeholder="Mention error code (e.g. E4), strange odors, or previous servicing history in Chennai..." class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs text-on-surface placeholder:text-slate-text-subtle focus:bg-white focus:outline-none"></textarea>
                </div>
            </div>

            <!-- Card 3: Preferred Schedule -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">3</span>
                    <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface">Select Preferred Schedule</h2>
                </div>
                <div>
                    <div class="text-xs font-bold text-on-surface mb-2">Available Chennai Service Dates</div>
                    <div id="date-selector-group" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        <button type="button" onclick="selectDate(this)" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-brand-green-surface text-primary ring-2 ring-primary transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider">Today</span>
                            <span class="font-headline text-base font-extrabold">24 Oct</span>
                            <span class="text-[10px] text-brand-green-deep font-semibold">3 Slots Free</span>
                        </button>
                        <button type="button" onclick="selectDate(this)" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-text-subtle">Tomorrow</span>
                            <span class="font-headline text-base font-extrabold">25 Oct</span>
                            <span class="text-[10px] text-slate-text-subtle font-medium">6 Slots Free</span>
                        </button>
                        <button type="button" onclick="selectDate(this)" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-text-subtle">Sat</span>
                            <span class="font-headline text-base font-extrabold">26 Oct</span>
                            <span class="text-[10px] text-slate-text-subtle font-medium">8 Slots Free</span>
                        </button>
                        <button type="button" onclick="selectDate(this)" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-text-subtle">Sun</span>
                            <span class="font-headline text-base font-extrabold">27 Oct</span>
                            <span class="text-[10px] text-slate-text-subtle font-medium">Fast filling</span>
                        </button>
                    </div>
                </div>

                <div>
                    <div class="text-xs font-bold text-on-surface mb-2">Preferred Doorstep Arrival Window</div>
                    <div id="slot-selector-group" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="slot-pill relative flex items-center gap-3 p-3.5 rounded-2xl bg-brand-green-surface text-on-surface cursor-pointer ring-2 ring-primary">
                            <input type="radio" name="time_slot" value="morning" checked class="accent-primary" />
                            <div class="flex flex-col">
                                <span class="text-xs font-bold font-headline text-primary">Morning Window</span>
                                <span class="text-[11px] text-slate-text-body">09:00 AM - 12:00 PM</span>
                            </div>
                        </label>
                        <label class="slot-pill relative flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container-low text-on-surface cursor-pointer hover:bg-surface-container">
                            <input type="radio" name="time_slot" value="afternoon" class="accent-primary" />
                            <div class="flex flex-col">
                                <span class="text-xs font-bold font-headline">Afternoon Window</span>
                                <span class="text-[11px] text-slate-text-body">12:00 PM - 04:00 PM</span>
                            </div>
                        </label>
                        <label class="slot-pill relative flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container-low text-on-surface cursor-pointer hover:bg-surface-container">
                            <input type="radio" name="time_slot" value="evening" class="accent-primary" />
                            <div class="flex flex-col">
                                <span class="text-xs font-bold font-headline">Evening Window</span>
                                <span class="text-[11px] text-slate-text-body">04:00 PM - 08:00 PM</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Card 4: Doorstep Service Address -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">4</span>
                        <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface">Doorstep Service Address in Chennai</h2>
                    </div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-low text-on-surface text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        <span>Chennai District</span>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1.5">Registered Contact Name</label>
                        <input type="text" value="Raja Ram" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs font-semibold text-on-surface focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1.5">Phone Number (for OTP)</label>
                        <input type="text" value="+91 98400 55123" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs font-semibold text-on-surface focus:outline-none" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-on-surface mb-1.5">Flat, Building, Street Address</label>
                        <input type="text" value="14, 2nd Main Road, Gandhi Nagar, Adyar" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs font-semibold text-on-surface focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1.5">Chennai Pincode</label>
                        <div class="relative">
                            <input type="text" value="600020" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs font-semibold text-on-surface focus:outline-none" />
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-primary text-[18px]">check_circle</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Cost Breakdown & Sticky Confirmation -->
        <aside class="lg:col-span-4 flex flex-col gap-6 lg:sticky lg:top-24">
            <!-- Cost Summary Card -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-lg p-6 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <span class="font-headline font-bold text-base text-on-surface">Service Cost Estimate</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed text-[11px] font-bold">Standard Visit</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Doorstep Inspection Fee</span>
                        <span class="font-bold text-on-surface">₹199</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Diagnostics & Health Check</span>
                        <span class="text-primary font-bold">Included</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Eco-Safe E-Waste & Component Handling</span>
                        <span class="text-primary font-bold">Free</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-text-subtle pt-1 border-t border-slate-100">
                        <span>Platform Safety & Tool Sanitization</span>
                        <span>₹0</span>
                    </div>
                </div>

                <!-- Adjustable Notice -->
                <div class="p-3.5 rounded-2xl bg-brand-green-surface flex items-start gap-2.5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">info</span>
                    <p class="text-[11px] text-brand-green-deep leading-relaxed">
                        The <strong>₹199 inspection fee</strong> is 100% adjustable against your final spare parts or labor bill if you approve repairs.
                    </p>
                </div>

                <!-- Total -->
                <div class="flex items-baseline justify-between pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-[10px] text-slate-text-subtle font-bold uppercase">Payable at Doorstep</span>
                        <span class="text-xs text-slate-text-body block">Post technician review</span>
                    </div>
                    <div class="text-right">
                        <span class="font-headline text-2xl font-extrabold text-primary">₹199</span>
                        <div class="text-[10px] text-slate-text-subtle">Taxes included</div>
                    </div>
                </div>

                <button onclick="guardAction(() => handleServiceBooking())" type="button" class="w-full py-4 px-4 rounded-2xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-md active:scale-95">
                    <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                    <span>Confirm & Schedule Service Request</span>
                </button>

                <p class="text-[11px] text-slate-text-subtle text-center">
                    No cancellation fee if rescheduled up to 1 hour before slot in Chennai.
                </p>
            </div>

            <!-- Guarantee Highlights -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 space-y-3.5">
                <div class="font-headline font-bold text-xs text-on-surface">Our Service Guarantee</div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-on-surface">30-Day Service Warranty</div>
                        <div class="text-[11px] text-slate-text-subtle">Free re-visit if same issue resurfaces within 30 days.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[18px]">precision_manufacturing</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-on-surface">100% Genuine Spare Parts</div>
                        <div class="text-[11px] text-slate-text-subtle">Brand-certified authentic spares with ISO compliance.</div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const APPLIANCE_DATA = {
        voltas_ac: {
            title: 'Voltas 1.5 Ton 3-Star Inverter Split AC',
            order: 'Order #SL-6219',
            date: 'Delivered & Installed on 04 Mar 2024 • Serial: VLT-2024-X8911',
            badge: 'Active Extended Coverage',
            image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDIf7Ix8QM_FgMSxZhBWGPpwkSCsqdoT2ZMVMOtLPN5qllmSGJ4PenjIhYV_vLR6icZPv0YMuRb_Tu99KYLn83z5JDxOczysBNRRtbSu_lJaKH1_Ir75iVk_asbQUHvCJREC2G588MHXXptQPjqFix3QiDvpG91l3Shzrw_RcwEmSoupoIbDO55TVQEy4d1LBxbxmBkRlAcINt3aJhG7QG2wHlJfoCXpeH1iB2ehtTl'
        },
        samsung_tv: {
            title: 'Samsung 43" 4K Smart Crystal UHD LED TV',
            order: 'Order #SL-8841',
            date: 'Delivered on 12 Jan 2025 • Panel Warranty Valid',
            badge: 'Active Standard Warranty',
            image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAsKuUGHnPolYb_m3XkrK2ReqTgct5MNEdQljrp7WHg_4WkLWrb3HHtF1lcSLVRuNpMa_4aRGBYMnDl4hn2Jul-FohOINPoSiSfC7AXOEVFFQ8-Je3ju07lE3OrOlovuCL3X622wUbhKywhONC2wPieh0CjyZUroPhlwQdUgQJi6KG6Ge6EHNK8HiHmmfB7oqxwUp2gB1uv_iee4rsCmbaOLhxoaew5DPhXJ172SUB0'
        },
        whirlpool_fridge: {
            title: 'Whirlpool 240L Double Door Refrigerator',
            order: 'Order #SL-7430',
            date: 'Delivered on 20 Aug 2024 • Compressor Warranty Valid',
            badge: 'Compressor Cover Active',
            image: 'https://lh3.googleusercontent.com/aida-public/AB6AXuA9E3oZu6UDeNC_Lr1ehbdW70td37DHsoqLCBrmyB2h2UWfqu5xHhDqTpiKaaQKDaZaEvgVK_lKizxep37GrHQgJhVpuptIgZ3b47rQWDnynuw_lOe4mGAB17TbqRgvBAb9he3Hlvej7YIXbCWmzZTZ2CYe9HEDPhaWbPjbZ-5INz4-audnC9mdPLvLH2QOFcyO-YKZry8WFBRjc5KmmebdoCwLE7WpafjAgFSA6-bh'
        }
    };

    function updateAppliancePreview(val) {
        const previewCard = document.getElementById('appliance-summary-card');
        const customEntry = document.getElementById('custom-appliance-entry');

        if (val === 'custom_device') {
            previewCard.classList.add('hidden');
            customEntry.classList.remove('hidden');
        } else {
            previewCard.classList.remove('hidden');
            customEntry.classList.add('hidden');
            const item = APPLIANCE_DATA[val];
            if (item) {
                document.getElementById('preview-title').textContent = item.title;
                document.getElementById('preview-order-tag').textContent = item.order;
                document.getElementById('preview-date').textContent = item.date;
                document.getElementById('preview-badge').textContent = item.badge;
                document.getElementById('preview-img').src = item.image;
            }
        }
    }

    function selectDate(el) {
        document.querySelectorAll('.date-chip').forEach(btn => {
            btn.className = 'date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all';
        });
        el.className = 'date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-brand-green-surface text-primary ring-2 ring-primary transition-all';
    }

    function handleServiceBooking() {
        alert('Service Request Confirmed! Our Chennai service coordinator will assign a certified technician and send you SMS details.');
    }
</script>
@endpush
