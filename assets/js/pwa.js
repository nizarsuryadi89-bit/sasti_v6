(function () {
    'use strict';
    const script = document.currentScript;
    if (!script || !('serviceWorker' in navigator) || !window.isSecureContext || window.self !== window.top) return;
    const options = script.dataset;
    const base = new URL(options.base);
    const embedded = new URLSearchParams(location.search).get('nomenu') === '1';
    let installPrompt = null;
    let registration = null;
    let config = null;
    let dismissed = false;
    try { dismissed = sessionStorage.getItem('sasti-pwa-dismiss:' + base.pathname) === '1'; } catch (error) { /* Storage is optional. */ }
    const standalone = () => window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
    const ios = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const tools = document.createElement('aside');
    tools.className = 'sasti-pwa-tools';
    tools.setAttribute('aria-label', 'Aplikasi SASTI');
    tools.hidden = true;
    tools.innerHTML = '<button type="button" class="sasti-pwa-close" aria-label="Tutup">×</button>' +
        '<p role="status" aria-live="polite"></p><button type="button" data-install hidden>Pasang SASTI</button>' +
        '<button type="button" data-push hidden>Aktifkan notifikasi</button>';
    document.body.appendChild(tools);
    const message = tools.querySelector('p');
    const installButton = tools.querySelector('[data-install]');
    const pushButton = tools.querySelector('[data-push]');
    function render() {
        const canInstall = !standalone() && (!!installPrompt || ios);
        const canPush = config && config.enabled && ('PushManager' in window) && ('Notification' in window) && (!ios || standalone());
        tools.hidden = embedded || dismissed || (!canInstall && !canPush);
        installButton.hidden = !canInstall;
        pushButton.hidden = !canPush;
        document.querySelectorAll('[data-sasti-pwa-settings]').forEach(button => { button.hidden = embedded || (!canInstall && !canPush); });
        message.textContent = canPush ? 'Terima notifikasi pengumuman sekolah di perangkat ini.' : 'Buka SASTI langsung dari layar utama.';
    }
    tools.querySelector('.sasti-pwa-close').addEventListener('click', () => {
        dismissed = true;
        tools.hidden = true;
        try { sessionStorage.setItem('sasti-pwa-dismiss:' + base.pathname, '1'); } catch (error) { /* Optional. */ }
    });
    document.querySelectorAll('[data-sasti-pwa-settings]').forEach(button => button.addEventListener('click', () => {
        dismissed = false;
        try { sessionStorage.removeItem('sasti-pwa-dismiss:' + base.pathname); } catch (error) { /* Optional. */ }
        render();
        (pushButton.hidden ? installButton : pushButton).focus();
    }));
    window.addEventListener('beforeinstallprompt', event => {
        event.preventDefault(); installPrompt = event; render();
    });
    window.addEventListener('appinstalled', () => { installPrompt = null; render(); });
    installButton.addEventListener('click', async () => {
        if (!installPrompt) {
            message.textContent = 'Di Safari, ketuk Bagikan, lalu Tambahkan ke Layar Utama. Buka SASTI dari ikon tersebut.';
            return;
        }
        const prompt = installPrompt;
        installPrompt = null;
        await prompt.prompt();
        await prompt.userChoice;
        render();
    });
    async function request(url, data) {
        const response = await fetch(url, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-PWA-CSRF': config.csrf },
            body: JSON.stringify(data)
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Belum dapat menyimpan pengaturan. Coba lagi.');
        return result;
    }
    function applicationKey(value) {
        const raw = atob(value.replace(/-/g, '+').replace(/_/g, '/'));
        return Uint8Array.from(raw, item => item.charCodeAt(0));
    }
    async function syncSubscription(subscription) {
        await request(options.subscribe, subscription.toJSON());
        pushButton.textContent = 'Matikan notifikasi';
        pushButton.dataset.active = '1';
    }
    pushButton.addEventListener('click', async () => {
        pushButton.disabled = true;
        try {
            let subscription = await registration.pushManager.getSubscription();
            if (pushButton.dataset.active === '1') {
                // Remove on the server first, so a failed request cannot leave hidden subscriptions.
                await request(options.unsubscribe, { endpoint: subscription ? subscription.endpoint : '' });
                if (subscription) await subscription.unsubscribe();
                delete pushButton.dataset.active;
                pushButton.textContent = 'Aktifkan notifikasi';
                message.textContent = 'Notifikasi pengumuman dimatikan pada perangkat ini.';
            } else {
                // Permission is requested only in response to this explicit click.
                const permission = await Notification.requestPermission();
                if (permission !== 'granted') throw new Error('Izin notifikasi belum diberikan. Anda bisa mengaturnya melalui pengaturan browser.');
                subscription = subscription || await registration.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: applicationKey(config.public_key) });
                await syncSubscription(subscription);
                message.textContent = 'Notifikasi pengumuman sekolah sudah aktif.';
            }
        } catch (error) {
            message.textContent = error.message || 'Notifikasi belum dapat diaktifkan. Coba lagi.';
        } finally { pushButton.disabled = false; }
    });
    async function start() {
        try {
            registration = await navigator.serviceWorker.register(new URL('sw.js', base).href, { scope: base.pathname, updateViaCache: 'none' });
            await navigator.serviceWorker.ready;
            render();
            if (options.user !== '1' || embedded) return;
            const response = await fetch(options.config, { credentials: 'same-origin', cache: 'no-store' });
            if (!response.ok) return;
            config = await response.json();
            if (config.enabled && registration.pushManager && 'Notification' in window) {
                const existing = await registration.pushManager.getSubscription();
                if (existing && Notification.permission === 'granted') await syncSubscription(existing);
            }
            render();
        } catch (error) {
            // PWA support must never interrupt the existing application.
            console.warn('SASTI PWA belum tersedia:', error.message);
        }
    }
    start();
}());
