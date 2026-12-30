import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

const isLocalHost = ['localhost', '127.0.0.1', 'fish.test'].includes(window.location.hostname);
const envHost = import.meta.env.VITE_REVERB_HOST;
const wsHost =
    !isLocalHost && (!envHost || envHost === 'localhost' || envHost === '127.0.0.1')
        ? window.location.hostname
        : envHost || window.location.hostname;

const isHttps = window.location.protocol === 'https:';

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost,
    wsPort: isHttps ? 443 : (import.meta.env.VITE_REVERB_PORT ?? 8080),
    wssPort: isHttps ? 443 : (import.meta.env.VITE_REVERB_PORT ?? 8080),
    forceTLS: isHttps,
    enabledTransports: ['ws', 'wss'],
});
