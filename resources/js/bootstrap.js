// versi 1

// import axios from 'axios';
// window.axios = axios;

// window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
// resources/js/bootstrap.js

// versi 2

import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// CSRF
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (token) window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;

// Echo + Reverb
window.Pusher = Pusher;
window.Echo = new Echo({
//   broadcaster: 'reverb',
  broadcaster: 'reverb',
  key: import.meta.env.VITE_REVERB_APP_KEY,
  wsHost: import.meta.env.VITE_REVERB_HOST ?? window.location.hostname,
  wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
  wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
  forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https',
  enabledTransports: ['ws', 'wss'],
});

// resources/js/bootstrap.js

// import axios from 'axios';

// window.axios = axios;

// // CSRF token
// const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
// if (token) window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;

// // Optional: header untuk AJAX
// window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
