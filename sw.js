'use strict';

/**
 * Service Worker PWA SMAN 4 Tasikmalaya
 * Menyediakan fitur offline, precaching, dan fast loading
 */

const VERSION = 'sman4-v4';
const ROOT = new URL('./', self.location.href);
const CACHE_NAME = 'sman4-pwa-' + VERSION;
const OFFLINE_URL = new URL('assets/pwa/offline.html', ROOT).href;

const PRECACHE_ASSETS = [
    OFFLINE_URL,
    new URL('manifest.json', ROOT).href,
    new URL('manifest_kiosk.json', ROOT).href,
    new URL('assets/pwa/icon-192.png', ROOT).href,
    new URL('assets/pwa/icon-512.png', ROOT).href,
    new URL('assets/pwa/apple-touch-icon.png', ROOT).href,
    new URL('assets/web/logo_web.png', ROOT).href,
    new URL('assets/web/favicon.png', ROOT).href
];

// 1. Install Event: Cache essential shell
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return cache.addAll(PRECACHE_ASSETS);
        }).then(() => self.skipWaiting())
    );
});

// 2. Activate Event: Clean up outdated caches
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys => {
            return Promise.all(
                keys.filter(key => key.startsWith('sman4-pwa-') && key !== CACHE_NAME).map(key => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

// 3. Fetch Event: Intelligent Strategy
self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);

    // Only process GET requests
    if (request.method !== 'GET') return;

    // Strategy A: HTML Page Navigations (Network-First with Cache / Offline fallback)
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .then(networkResponse => {
                    if (networkResponse && networkResponse.status === 200) {
                        const responseClone = networkResponse.clone();
                        caches.open(CACHE_NAME).then(cache => {
                            cache.put(request, responseClone);
                        });
                    }
                    return networkResponse;
                })
                .catch(async () => {
                    const cache = await caches.open(CACHE_NAME);
                    const cachedResponse = await cache.match(request);
                    if (cachedResponse) {
                        return cachedResponse;
                    }
                    return (await cache.match(OFFLINE_URL)) || Response.error();
                })
        );
        return;
    }

    // Strategy B: Static Assets (Images, CSS, JS, Fonts) - Stale-While-Revalidate
    if (
        url.origin === ROOT.origin &&
        (url.pathname.match(/\.(css|js|png|jpg|jpeg|svg|webp|woff2?|ttf|ico)$/) ||
         url.pathname.startsWith(ROOT.pathname + 'assets/'))
    ) {
        event.respondWith(
            caches.open(CACHE_NAME).then(cache => {
                return cache.match(request).then(cachedResponse => {
                    const fetchPromise = fetch(request).then(networkResponse => {
                        if (networkResponse && networkResponse.status === 200) {
                            cache.put(request, networkResponse.clone());
                        }
                        return networkResponse;
                    }).catch(() => {
                        // Network error, ignore
                    });
                    return cachedResponse || fetchPromise;
                });
            })
        );
        return;
    }
});

// 4. Push Notification Support
self.addEventListener('push', event => {
    let data = {};
    try { 
        data = event.data ? event.data.json() : {}; 
    } catch (e) {
        data = { title: 'SMAN 4 Tasikmalaya', body: 'Ada informasi / pengumuman baru di website sekolah.' };
    }
    
    const title = data.title || 'SMAN 4 Tasikmalaya';
    const options = {
        body: data.body || 'Buka aplikasi SMAN 4 untuk membaca informasi terbaru.',
        icon: new URL('assets/pwa/icon-192.png', ROOT).href,
        badge: new URL('assets/web/favicon.png', ROOT).href,
        data: { url: data.url || ROOT.href }
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

// 5. Notification Click
self.addEventListener('notificationclick', event => {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) ? event.notification.data.url : ROOT.href;

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(clients => {
            for (let client of clients) {
                if (client.url === targetUrl && 'focus' in client) {
                    return client.focus();
                }
            }
            if (self.clients.openWindow) {
                return self.clients.openWindow(targetUrl);
            }
        })
    );
});
