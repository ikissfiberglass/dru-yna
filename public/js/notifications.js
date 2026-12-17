const settings = document.querySelector('[data-push-settings]');
const enable = settings.querySelector('[data-push-enable]');
const disable = settings.querySelector('[data-push-disable]');
const status = settings.querySelector('[role="status"]');
let client;

async function messagingClient() {
    if (!client) {
        const [firebase, messaging] = await Promise.all([
            import('https://www.gstatic.com/firebasejs/13.5.1/firebase-app.js'),
            import('https://www.gstatic.com/firebasejs/13.5.1/firebase-messaging.js'),
        ]);
        if (!(await messaging.isSupported())) {
            throw new Error(settings.dataset.unsupported);
        }
        const registration = await navigator.serviceWorker.register(settings.dataset.worker, {scope: '/'});
        const instance = messaging.getMessaging(firebase.initializeApp(JSON.parse(settings.dataset.config)));
        messaging.onMessage(instance, ({notification}) => {
            if (notification && Notification.permission === 'granted') {
                registration.showNotification(notification.title || 'Wykresix', {body: notification.body});
            }
        });
        client = {messaging, instance, registration};
    }
    return client;
}

async function save(method, token) {
    const response = await fetch(settings.dataset.url, {
        method,
        headers: {'Content-Type': 'application/json', Accept: 'application/json'},
        body: JSON.stringify({_token: settings.dataset.csrf, token}),
    });
    if (!response.ok) {
        const body = await response.json().catch(() => ({}));
        throw new Error(body.error || settings.dataset.failed);
    }
}

function show(enabled) {
    enable.hidden = enabled;
    disable.hidden = !enabled;
    status.textContent = enabled ? settings.dataset.enabled : settings.dataset.disabled;
}

function run(button, operation) {
    button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            await operation();
        } catch (error) {
            status.textContent = error.message || settings.dataset.failed;
        } finally {
            button.disabled = false;
        }
    });
}

const supported = isSecureContext && 'Notification' in window && 'serviceWorker' in navigator;
if (!supported) {
    status.textContent = settings.dataset.unsupported;
    enable.hidden = true;
}

run(enable, async () => {
    if (await Notification.requestPermission() !== 'granted') {
        status.textContent = settings.dataset.denied;
        return;
    }
    const {messaging, instance, registration} = await messagingClient();
    const token = await messaging.getToken(instance, {vapidKey: settings.dataset.vapid, serviceWorkerRegistration: registration});
    if (!token) throw new Error(settings.dataset.failed);
    await save('POST', token);
    show(true);
});

run(disable, async () => {
    await save('DELETE');
    show(false);
    if (client) await client.messaging.deleteToken(client.instance).catch(() => {});
});

if (supported && settings.dataset.active === 'true' && Notification.permission === 'granted') {
    messagingClient().catch(() => { status.textContent = settings.dataset.failed; });
}
