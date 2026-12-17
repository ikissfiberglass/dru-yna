import { DatabaseSync } from 'node:sqlite';
import { applicationDefault, initializeApp } from 'firebase-admin/app';
import { getMessaging } from 'firebase-admin/messaging';

const [databasePath, email, title, body] = process.argv.slice(2);
if (!databasePath || !email || !title || !body) {
    console.error('Usage: node scripts/send-notification.mjs <sqlite-path> <email> <title> <body>');
    process.exit(1);
}

const database = new DatabaseSync(databasePath, {readOnly: true});
let token;
try {
    token = database.prepare('SELECT notification_token AS token FROM "user" WHERE email = ?')
        .get(email.trim().toLowerCase())?.token;
} finally {
    database.close();
}
if (!token) {
    console.error('No enabled notifications for this account.');
    process.exit(1);
}
try {
    const firebase = initializeApp({credential: applicationDefault()});
    const message = await getMessaging(firebase).send({token, notification: {title, body}});
    console.log(message);
} catch (error) {
    console.error('Firebase delivery failed:', error.code || error.name);
    process.exitCode = 1;
}
