importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
   
const firebaseConfig = {
    apiKey: "AIzaSyBZT7ai59WwGow0PZWm_SpRd3oVqWfsg1Y",
    authDomain: "proxima-ride-app.firebaseapp.com",
    projectId: "proxima-ride-app",
    storageBucket: "proxima-ride-app.appspot.com",
    messagingSenderId: "663185542429",
    appId: "1:663185542429:web:83293e957423573c3565f4",
    measurementId: "G-33E79Y4BN5"
};
  
// Initialize Firebase
firebase.initializeApp(firebaseConfig);
const messaging = firebase.messaging();

// Background message handler
messaging.onBackgroundMessage(function(payload) {
    console.log('[firebase-messaging-sw.js] Received background message ', payload);
    // Customize notification here
    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: payload.notification.icon
    };

    if (notificationTitle && notificationOptions.body) {
        self.registration.showNotification(notificationTitle, notificationOptions);
    } else {
        console.error('Notification data missing or malformed', payload);
    }
});