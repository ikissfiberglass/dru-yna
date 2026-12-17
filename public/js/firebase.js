import { initializeApp } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-app.js";
import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-messaging.js";

const firebaseConfig = {
    apiKey: "AIzaSyAVjJjqe5SBoztn4ufuLil28FMkYwADh_8",
    authDomain: "wykresix.firebaseapp.com",
    projectId: "wykresix",
    storageBucket: "wykresix.firebasestorage.app",
    messagingSenderId: "517664297593",
    appId: "1:517664297593:web:60f8143594bc36333afaa8"
};

const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);

export async function enableNotifications() {
    try {
        const permission = await Notification.requestPermission();

        if (permission !== "granted") {
            console.log("Brak zgody na powiadomienia");
            return;
        }

        const registration = await navigator.serviceWorker.register(
            "/firebase-messaging-sw.js"
        );

        const token = await getToken(messaging, {
            vapidKey: "BN2z1LQvw1cKZaCd3kj1E8D5PpLPv1hWq_9cAXVlRqRnDA0uWwm6AIyuDIHqlS4hED15DAHqrI8vGKSDxaGjpIw",
            serviceWorkerRegistration: registration
        });

        if (!token) {
            console.log("Nie udało się pobrać tokenu");
            return;
        }

        console.log("Token użytkownika:", token);

        if (!token) {
            console.log("Nie udało się pobrać tokenu");
            return;
        }

        const csrfToken = document
            .querySelector('meta[name="csrf-notification-token"]')
            ?.getAttribute("content");

        const response = await fetch("/api/notifications/token", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ token, _token: csrfToken })
        });

        if (!response.ok) {
            throw new Error("Nie udało się zapisać tokenu");
        }

        if (!response.ok) {
            throw new Error("Nie udało się zapisać tokenu");
        }

        console.log("Token zapisany na serwerze");

    } catch (error) {
        console.error("Błąd powiadomień:", error);
    }
}

onMessage(messaging, async (payload) => {
    console.log("Nowe powiadomienie:", payload);

    const title = payload.notification?.title || "Nowe powiadomienie";
    const body = payload.notification?.body || "";

    if (Notification.permission === "granted") {
        const registration = await navigator.serviceWorker.ready;

        await registration.showNotification(title, {
            body: body,
            icon: "/icon.png"
        });
    }
});


const button = document.getElementById("notificationsButton");

if (button) {
    button.addEventListener("click", enableNotifications);
}
