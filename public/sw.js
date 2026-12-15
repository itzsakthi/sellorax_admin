const CACHE_NAME = 'sellorax-admin-pwa-v1';
const STATIC_ASSETS = [
    '/manifest.webmanifest',
    '/icons/icon-180.png',
    '/icons/icon-192.png',
    '/icons/icon-512.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// Always fetch live admin pages from the network so the installed app stays 100% up to date
self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return;

    if (STATIC_ASSETS.includes(url.pathname)) {
        event.respondWith(
            caches.match(req).then((cached) => cached || fetch(req))
        );
        return;
    }

    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => new Response(
                '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline - Sellorax Admin</title><style>body{font-family:system-ui,sans-serif;background:#f5f5f7;color:#1d1d1f;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;text-align:center}.card{background:#fff;padding:28px;border-radius:20px;max-width:340px;box-shadow:0 10px 30px rgba(0,0,0,.08)}button{margin-top:16px;background:#055333;color:#fff;border:0;padding:10px 18px;border-radius:12px;font-weight:700;cursor:pointer}</style></head><body><div class="card"><h2>You are offline</h2><p>Connect to the internet to load the latest Sellorax Admin Console.</p><button onclick="location.reload()">Retry</button></div></body></html>',
                { status: 503, headers: { 'Content-Type': 'text/html' } }
            ))
        );
    }
});
