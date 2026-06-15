import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
window.Pusher = Pusher;

// فحص المتغيرات البيئية قبل تهيئة Echo
const pusherKey = process.env.MIX_PUSHER_APP_KEY;
const pusherCluster = process.env.MIX_PUSHER_APP_CLUSTER;
if (!pusherKey || !pusherCluster) {
    console.error('Pusher environment variables are missing. Check .env file.');
} else {
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: pusherKey,
        cluster: pusherCluster,
        encrypted: true,
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message');
    const messagesDiv = document.getElementById('messages');

    if (!chatForm || !messageInput || !messagesDiv) {
        console.error('One or more DOM elements not found:', { chatForm, messageInput, messagesDiv });
        return;
    }

    // فقط تهيئة Echo بدون منطق الإرسال
    window.Echo.connector.pusher.connection.bind('connected', () => {
        console.log('Connected to Pusher');
    });
    window.Echo.connector.pusher.connection.bind('error', (err) => {
        console.error('Pusher connection error:', err);
    });
});