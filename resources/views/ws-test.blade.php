<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reverb WS Test</title>
</head>
<body>
    <h1>WebSocket Test ke Reverb</h1>
    <pre id="log"></pre>

    <script>
        const log = (msg) => {
            document.getElementById('log').innerText += msg + "\n";
        };

        // Ganti "app-key" dan port sesuai konfigurasi .env kamu
        const socket = new WebSocket('ws://127.0.0.1:8080/app/{{ env("REVERB_APP_KEY") }}?protocol=7&client=js');


        socket.onopen = () => {
            log('✅ Connected to Reverb');

            // Subscribe ke channel publik
            socket.send(JSON.stringify({
                event: 'pusher:subscribe',
                data: { channel: 'debug-message' }
            }));
        };

        socket.onmessage = (event) => {
            log('📩 Message: ' + event.data);
        };

        socket.onerror = (err) => {
            log('❌ Error: ' + err.message);
        };

        socket.onclose = () => {
            log('🔌 Connection closed');
        };
    </script>
</body>
</html>
