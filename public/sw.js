const CACHE = 'app-v1';
const PRECACHE = ['/offline.html', '/icons/wykresix_logo_192.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((c) => c.addAll(PRECACHE)));
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match('/offline.html')));
        return;
    }

    const url = new URL(request.url);
    if (url.origin === location.origin && /\.(css|js|png|jpg|svg|woff2)$/.test(url.pathname)) {
        event.respondWith(
            caches.match(request).then((hit) =>
                    hit || fetch(request).then((res) => {
                        const copy = res.clone();
                        caches.open(CACHE).then((c) => c.put(request, copy));
                        return res;
                    })
            )
        );
    }
});
