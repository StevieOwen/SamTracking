const CACHE_NAME = 'samtracking-static-v1';
const OFFLINE_URL = '/offline.html';

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll([
                OFFLINE_URL,
                '/pwa-icons/icon.svg'
            ]))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => Promise.all(
                cacheNames
                    .filter((cacheName) =>
                        cacheName.startsWith('samtracking-') &&
                        cacheName !== CACHE_NAME
                    )
                    .map((cacheName) => caches.delete(cacheName))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    // Only handle GET requests from this application.
    if (request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    // Never cache application pages or user-specific responses.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(async () => {
                return await caches.match(OFFLINE_URL);
            })
        );

        return;
    }

    // Cache static assets only.
    const isStaticAsset = [
        'style',
        'script',
        'image',
        'font'
    ].includes(request.destination);

    if (!isStaticAsset) {
        return;
    }

    event.respondWith(
        caches.match(request).then(async (cachedResponse) => {
            if (cachedResponse) {
                return cachedResponse;
            }

            try {
                const response = await fetch(request);

                if (response.ok && response.type === 'basic') {
                    const cache = await caches.open(CACHE_NAME);
                    cache.put(request, response.clone());
                }

                return response;
            } catch (error) {
                return Response.error();
            }
        })
    );
});