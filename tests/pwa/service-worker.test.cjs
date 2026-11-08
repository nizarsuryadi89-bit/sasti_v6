const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');
const source = fs.readFileSync(path.join(__dirname, '../../sw.js'), 'utf8');

function worker(scope = '/sasti_v6/') {
    const events = {}, stores = new Map(), deleted = [], network = [], notifications = [], opened = [];
    let offline = false;
    const cache = name => {
        if (!stores.has(name)) stores.set(name, new Map());
        const store = stores.get(name);
        return {
            async addAll(urls) { urls.forEach(url => store.set(url, new Response('public:' + url))); },
            async match(request, options) {
                let url = typeof request === 'string' ? request : request.url;
                if (options?.ignoreSearch) url = url.split('?')[0];
                return store.get(url)?.clone();
            }
        };
    };
    const self = {
        location: { href: 'https://school.test' + scope + 'sw.js' },
        addEventListener(name, callback) { events[name] = callback; },
        registration: { async showNotification(title, options) { notifications.push({ title, options }); } },
        clients: { async claim() {}, async matchAll() { return []; }, async openWindow(url) { opened.push(url); } }
    };
    vm.runInNewContext(source, {
        self, URL, Response,
        caches: { async open(name) { return cache(name); }, async keys() { return [...stores.keys()]; }, async delete(name) { deleted.push(name); return stores.delete(name); } },
        async fetch(request) { network.push(request.url); if (offline) throw new Error('offline'); return new Response('private response'); }
    });
    return {
        stores, deleted, network, notifications, opened,
        offline() { offline = true; },
        async dispatch(name, details = {}) {
            let result, waiting;
            events[name]({ ...details, respondWith(value) { result = value; }, waitUntil(value) { waiting = value; } });
            await waiting;
            return result;
        },
        request(url, mode = 'navigate', method = 'GET') {
            return this.dispatch('fetch', { request: { url, mode, method } });
        }
    };
}

for (const scope of ['/', '/sasti_v6/']) {
    test('Only public allowlist is cached, including when installed at ' + scope, async () => {
        const w = worker(scope);
        await w.dispatch('install');
        const store = [...w.stores.values()][0];
        assert.equal(store.size, 6);
        assert.ok([...store.keys()].every(url => url.startsWith('https://school.test' + scope + 'assets/')));
        await w.request('https://school.test' + scope + 'auth');
        await w.request('https://school.test' + scope + 'home/nilai');
        assert.equal(store.size, 6);
        assert.equal(w.network.length, 2);
        w.offline();
        const response = await w.request('https://school.test' + scope + 'home/nilai');
        assert.match(await response.text(), /offline\.html/);
        assert.equal(await w.request('https://school.test' + scope + 'auth/login', 'navigate', 'POST'), undefined);
        assert.equal(await w.request('https://cdn.test/a.js', 'no-cors'), undefined);
        assert.equal(await w.request('https://school.test' + scope + 'pwa/config', 'cors'), undefined);
    });
}

test('Public assets work offline; activation preserves other apps caches', async () => {
    const w = worker();
    await w.dispatch('install');
    w.stores.set('sasti-pwa-/sasti_v6/-old', new Map());
    w.stores.set('sasti-pwa-/other/-v1', new Map());
    w.stores.set('unrelated', new Map());
    await w.dispatch('activate');
    assert.deepEqual(w.deleted, ['sasti-pwa-/sasti_v6/-old']);
    w.offline();
    const response = await w.request('https://school.test/sasti_v6/assets/js/pwa.js?v=1', 'cors');
    assert.ok(response.ok);
});

test('Push hides contents and prevents navigation outside application scope', async () => {
    const w = worker();
    await w.dispatch('push', { data: { json: () => ({ title: 'private', body: 'student data', url: 'https://evil.test/', tag: 'p1' }) } });
    assert.equal(w.notifications[0].options.data.url, 'https://school.test/sasti_v6/home');
    assert.doesNotMatch(w.notifications[0].options.body, /student data/);
    await w.dispatch('push', { data: { json() { throw new Error('malformed payload'); } } });
    assert.equal(w.notifications.length, 2);
    await w.dispatch('notificationclick', { notification: { close() {}, data: { url: 'https://school.test/another-app' } } });
    assert.deepEqual(w.opened, ['https://school.test/sasti_v6/home']);
    await w.dispatch('notificationclick', { notification: { close() {}, data: { url: 'https://school.test/sasti_v6/pwa/pengumuman/9' } } });
    assert.equal(w.opened[1], 'https://school.test/sasti_v6/pwa/pengumuman/9');
});

test('Manifest has relative scope and real PNG icons of declared dimensions', () => {
    const root = path.join(__dirname, '../..');
    const manifest = JSON.parse(fs.readFileSync(path.join(root, 'manifest.webmanifest'), 'utf8'));
    assert.equal(manifest.scope, './');
    assert.equal(manifest.display, 'standalone');
    for (const icon of manifest.icons) {
        const png = fs.readFileSync(path.join(root, icon.src));
        assert.equal(png.subarray(1, 4).toString(), 'PNG');
        assert.equal(icon.sizes, png.readUInt32BE(16) + 'x' + png.readUInt32BE(20));
    }
});
