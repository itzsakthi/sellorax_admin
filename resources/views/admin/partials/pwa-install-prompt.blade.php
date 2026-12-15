<!-- Smart Install Sellorax Admin App Popup (iOS Safari / iOS Chrome / Android / Desktop) -->
<div id="selloraxPwaModal" class="fixed inset-0 z-[80] hidden items-end sm:items-center justify-center bg-slate-900/55 backdrop-blur-sm p-3 sm:p-4" role="dialog" aria-modal="true" aria-labelledby="pwaInstallTitle">
    <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl border border-slate-200/80 overflow-hidden animate-fadeIn">
        <!-- Header -->
        <div class="p-5 bg-gradient-to-r from-emerald-50 via-white to-blue-50/50 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('icons/icon-180.png') }}" alt="Sellorax Admin App Icon" class="w-13 h-13 rounded-2xl shadow-md border border-slate-200/70 shrink-0" />
                <div>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-headline font-bold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Web App
                    </span>
                    <h3 id="pwaInstallTitle" class="font-headline font-extrabold text-base text-apple-text mt-0.5">Install Sellorax Admin App</h3>
                </div>
            </div>
            <button type="button" onclick="dismissSelloraxInstallModal()" aria-label="Close install prompt" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <!-- Body -->
        <div class="p-5 space-y-4">
            <p class="text-xs text-slate-600 leading-relaxed">
                Add <strong>Sellorax Admin</strong> to your Home Screen for a full-screen app experience. It loads directly from the live server so you always have the latest updates without App Store downloads.
            </p>

            <!-- iOS Safari / Chrome Instructions (Shown on iPhone / iPad) -->
            <div id="pwaIosGuide" class="hidden space-y-2.5 bg-slate-50 border border-slate-200/80 rounded-2xl p-4">
                <div class="text-[11px] font-headline font-bold uppercase tracking-wider text-primary" id="pwaIosBrowserLabel">
                    2 Quick Taps on iPhone
                </div>
                <div class="flex items-start gap-3 text-xs text-slate-700">
                    <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 flex items-center justify-center font-bold text-apple-blue shrink-0 shadow-2xs">1</span>
                    <div class="pt-0.5 leading-relaxed">
                        Tap the <strong class="text-slate-900 inline-flex items-center gap-0.5">Share <span class="material-symbols-outlined text-[15px] text-apple-blue align-middle">ios_share</span></strong> icon <span id="pwaIosShareLocation">at the bottom of your browser</span>.
                    </div>
                </div>
                <div class="flex items-start gap-3 text-xs text-slate-700">
                    <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 flex items-center justify-center font-bold text-apple-blue shrink-0 shadow-2xs">2</span>
                    <div class="pt-0.5 leading-relaxed">
                        Scroll and tap <strong class="text-slate-900 inline-flex items-center gap-0.5">Add to Home Screen <span class="material-symbols-outlined text-[15px] text-slate-700 align-middle">add_box</span></strong>, then tap <strong class="text-slate-900">Add</strong>.
                    </div>
                </div>
                <p id="pwaIosChromeHint" class="hidden text-[11px] text-amber-800 bg-amber-50 border border-amber-200/80 rounded-xl px-3 py-2">
                    On iOS 16.4+, Chrome shows <strong>Add to Home Screen</strong> inside the top-right Share menu. On older iOS versions, open this URL in <strong>Safari</strong> to add it.
                </p>
            </div>

            <!-- Native 1-Click Install Button (Android / Desktop Chrome / Edge) -->
            <div id="pwaNativeInstallBox" class="hidden space-y-2">
                <button type="button" id="pwaNativeInstallBtn" onclick="triggerNativePwaInstall()" class="w-full py-3.5 px-4 rounded-2xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-sm transition-all shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">install_mobile</span>
                    <span>Install Sellorax Admin Now</span>
                </button>
            </div>

            <!-- Fallback Browser Menu Guide (when browser hasn't fired native prompt yet) -->
            <div id="pwaFallbackGuide" class="hidden bg-slate-50 border border-slate-200/80 rounded-2xl p-4 text-xs text-slate-700 leading-relaxed space-y-1.5">
                <div class="text-[11px] font-headline font-bold uppercase tracking-wider text-primary">How to Install</div>
                <p>Open your browser menu (<strong>⋮</strong> or <strong>Share</strong>) and choose <strong>Add to Home screen</strong> or <strong>Install app</strong>.</p>
                <p class="text-[11px] text-slate-500">Note: Live installation requires HTTPS (or localhost).</p>
            </div>

            <!-- Footer Actions -->
            <div class="flex items-center justify-between gap-3 pt-1">
                <button type="button" onclick="dismissSelloraxInstallModal(true)" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                    Remind me later
                </button>
                <button type="button" onclick="dismissSelloraxInstallModal(true)" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-headline font-bold text-xs transition-colors">
                    Got it
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function initSelloraxAdminPwa() {
        // Register network-first Service Worker
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
            });
        }

        const isStandalone = window.navigator.standalone === true
            || window.matchMedia('(display-mode: standalone)').matches;

        const ua = navigator.userAgent || '';
        const isIos = /iPhone|iPad|iPod/i.test(ua)
            || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        const isIosChrome = isIos && /CriOS/i.test(ua);
        const isIosEdge = isIos && /EdgiOS/i.test(ua);

        let deferredPrompt = null;
        const DISMISS_KEY = 'sellorax_admin_pwa_dismissed_at';
        const DISMISS_MS = 24 * 60 * 60 * 1000;

        function wasDismissedRecently() {
            try {
                const ts = parseInt(localStorage.getItem(DISMISS_KEY) || '0', 10);
                return ts > 0 && (Date.now() - ts) < DISMISS_MS;
            } catch (e) {
                return false;
            }
        }

        function configureModalContent() {
            const iosGuide = document.getElementById('pwaIosGuide');
            const nativeBox = document.getElementById('pwaNativeInstallBox');
            const fallbackBox = document.getElementById('pwaFallbackGuide');
            const browserLabel = document.getElementById('pwaIosBrowserLabel');
            const shareLoc = document.getElementById('pwaIosShareLocation');
            const chromeHint = document.getElementById('pwaIosChromeHint');

            if (isIos) {
                iosGuide?.classList.remove('hidden');
                nativeBox?.classList.add('hidden');
                fallbackBox?.classList.add('hidden');
                if (isIosChrome || isIosEdge) {
                    if (browserLabel) browserLabel.textContent = isIosChrome ? '2 Quick Taps in Chrome (iPhone)' : '2 Quick Taps in Edge (iPhone)';
                    if (shareLoc) shareLoc.textContent = 'at the top-right of your address bar';
                    chromeHint?.classList.remove('hidden');
                } else {
                    if (browserLabel) browserLabel.textContent = '2 Quick Taps in Safari (iPhone)';
                    if (shareLoc) shareLoc.textContent = 'at the bottom toolbar of Safari';
                    chromeHint?.classList.add('hidden');
                }
            } else if (deferredPrompt) {
                iosGuide?.classList.add('hidden');
                nativeBox?.classList.remove('hidden');
                fallbackBox?.classList.add('hidden');
            } else {
                iosGuide?.classList.add('hidden');
                nativeBox?.classList.add('hidden');
                fallbackBox?.classList.remove('hidden');
            }
        }

        window.openSelloraxInstallModal = function () {
            if (isStandalone) return;
            configureModalContent();
            const modal = document.getElementById('selloraxPwaModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        };

        window.dismissSelloraxInstallModal = function (remember = false) {
            const modal = document.getElementById('selloraxPwaModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            if (remember) {
                try { localStorage.setItem(DISMISS_KEY, String(Date.now())); } catch (e) {}
            }
        };

        window.triggerNativePwaInstall = async function () {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            try {
                await deferredPrompt.userChoice;
            } catch (e) {}
            deferredPrompt = null;
            window.dismissSelloraxInstallModal(true);
        };

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            document.querySelectorAll('.pwa-install-trigger').forEach(el => el.classList.remove('hidden'));
            if (!isStandalone && !wasDismissedRecently()) {
                setTimeout(() => window.openSelloraxInstallModal(), 500);
            }
        });

        window.addEventListener('appinstalled', () => {
            deferredPrompt = null;
            window.dismissSelloraxInstallModal(true);
            document.querySelectorAll('.pwa-install-trigger').forEach(el => el.classList.add('hidden'));
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (isStandalone) {
                document.querySelectorAll('.pwa-install-trigger').forEach(el => el.classList.add('hidden'));
                return;
            }

            // Show manual Install App trigger when not yet installed in standalone mode
            document.querySelectorAll('.pwa-install-trigger').forEach(el => el.classList.remove('hidden'));

            if (isIos && !wasDismissedRecently()) {
                setTimeout(() => window.openSelloraxInstallModal(), 650);
            }
        });
    })();
</script>
