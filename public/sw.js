/*
 * Service Worker WedFlow CRM.
 * Hanya aset statis yang dicache. Halaman yang memuat data pengguna
 * sengaja tidak disimpan agar tidak bocor di perangkat bersama.
 */
const CACHE_NAME = 'wedflow-static-v1';
const STATIC_PATHS = [
    '/template/',
    '/build/',
    '/icons/',
];

self.addEventListener('install', function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(function (cache) {
                return cache.addAll(['/offline.html', '/manifest.webmanifest', '/icons/icon-192.png']);
            })
            .then(function () {
                return self.skipWaiting();
            }),
    );
});

self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys()
            .then(function (keys) {
                return Promise.all(
                    keys.filter(function (key) {
                        return key !== CACHE_NAME;
                    }).map(function (key) {
                        return caches.delete(key);
                    }),
                );
            })
            .then(function () {
                return self.clients.claim();
            }),
    );
});

self.addEventListener('fetch', function (event) {
    const request = event.request;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(function () {
                return caches.match('/offline.html');
            }),
        );
        return;
    }

    const isStatic = STATIC_PATHS.some(function (path) {
        return url.pathname.startsWith(path);
    });

    if (!isStatic) {
        return;
    }

    event.respondWith(
        caches.match(request).then(function (cached) {
            if (cached) {
                return cached;
            }

            return fetch(request).then(function (response) {
                if (response.ok) {
                    const copy = response.clone();
                    caches.open(CACHE_NAME).then(function (cache) {
                        cache.put(request, copy);
                    });
                }

                return response;
            });
        }),
    );
});
