import axios from 'axios';

const input = document.getElementById('text');

// Listen ke channel
window.Echo.channel('debug-message')
    .listen('.MessageUpdated', (e) => {
        console.log('Event diterima:', e);
        input.value = e.text;
    });

input.addEventListener('input', () => {
    axios.post('/debug', { text: input.value });
});
