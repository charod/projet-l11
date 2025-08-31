import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: false,
    wsHost: `ws-${import.meta.env.VITE_PUSHER_APP_CLUSTER}.pusher.com`,
    wsPort: 80,
    wssPort: 443,
    enabledTransports: ['ws', 'wss'],
    authEndpoint: 'http://localhost:8000/broadcasting/auth',
    auth: {
        withCredentials: true,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    }
});

// Optionnel : Ces lignes sont utiles pour le débogage et peuvent être supprimées en production.
window.Echo.connector.pusher.connection.bind('connected', () => {
    console.log('Connecté à Pusher!');
});
window.Echo.connector.pusher.connection.bind('disconnected', () => {
    console.log('Déconnecté de Pusher!');
});
window.Echo.connector.pusher.connection.bind('error', (err) => {
    console.error('Erreur Pusher:', err);
});
