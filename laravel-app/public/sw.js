const CACHE_NAME = 'bjj-india-pwa-v2';
const CORE_ASSETS = [
    './',
    './index.html',
    './about.html',
    './courses.html',
    './gyms.html',
    './events.html',
    './competition-detail.html',
    './trainers.html',
    './contact.html',
    './assets/css/variables.css',
    './assets/css/style.css',
    './assets/css/responsive.css?v=2',
    './assets/js/main.js',
    './assets/images/bjj-logo.png',
    './assets/images/icon-192.png',
    './assets/images/icon-512.png',
    './manifest.webmanifest'
];

self.addEventListener('install', function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME).then(function (cache) {
            return cache.addAll(CORE_ASSETS);
        }).then(function () {
            return self.skipWaiting();
        })
    );
});

self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys().then(function (keys) {
            return Promise.all(
                keys.filter(function (key) {
                    return key !== CACHE_NAME;
                }).map(function (key) {
                    return caches.delete(key);
                })
            );
        }).then(function () {
            return self.clients.claim();
        })
    );
});

self.addEventListener('fetch', function (event) {
    if (event.request.method !== 'GET') return;

    const url = new URL(event.request.url);
    if (url.origin !== self.location.origin) return;

    const isCodeOrDoc =
        event.request.mode === 'navigate' ||
        url.pathname.endsWith('.html') ||
        url.pathname.endsWith('.css') ||
        url.pathname.endsWith('.js');

    if (isCodeOrDoc) {
        event.respondWith(
            fetch(event.request).then(function (response) {
                if (response && response.status === 200) {
                    const copy = response.clone();
                    caches.open(CACHE_NAME).then(function (cache) {
                        cache.put(event.request, copy);
                    });
                }
                return response;
            }).catch(function () {
                return caches.match(event.request).then(function (cached) {
                    return cached || (event.request.mode === 'navigate' ? caches.match('./index.html') : undefined);
                });
            })
        );
        return;
    }

    event.respondWith(
        caches.match(event.request).then(function (cached) {
            if (cached) return cached;
            return fetch(event.request).then(function (response) {
                if (response && response.status === 200) {
                    const copy = response.clone();
                    caches.open(CACHE_NAME).then(function (cache) {
                        cache.put(event.request, copy);
                    });
                }
                return response;
            });
        })
    );
});
