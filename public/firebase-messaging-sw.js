importScripts(
    "https://www.gstatic.com/firebasejs/13.5.1/firebase-app-compat.js"
);
importScripts(
    "https://www.gstatic.com/firebasejs/13.5.1/firebase-messaging-compat.js"
);

const firebaseConfig = {
    apiKey: "AIzaSyAVjJjqe5SBoztn4ufuLil28FMkYwADh_8",
    authDomain: "wykresix.firebaseapp.com",
    projectId: "wykresix",
    storageBucket: "wykresix.firebasestorage.app",
    messagingSenderId: "517664297593",
    appId: "1:517664297593:web:60f8143594bc36333afaa8"
};

firebase.initializeApp(firebaseConfig);
firebase.messaging();

// const messaging = firebase.messaging();
