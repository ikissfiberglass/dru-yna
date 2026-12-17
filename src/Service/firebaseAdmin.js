import { initializeApp, applicationDefault } from "firebase-admin/app";
import { getMessaging } from "firebase-admin/messaging";

initializeApp({
    credential: applicationDefault()
});

async function sendNotification(token) {
    await getMessaging().send({
        token: token,
        notification: {
            title: "Nowe zadanie!",
            body: "Przydzielono Ci nowe zadanie."
        }
    });
}
