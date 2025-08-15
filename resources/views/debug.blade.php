<!DOCTYPE html>
<html>
<head>
    <title>WebSocket Tanpa NPM</title>
</head>
<body>
    <h1>Real-time Update</h1>
    <p>Lihat konsol browser untuk notifikasi real-time.</p>

    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>

    <script>
        // Inisialisasi Pusher menggunakan konfigurasi Laravel
        const pusher = new Pusher('{{ config('reverb.apps.0.key') }}', {
            wsHost: window.location.hostname,
            wsPort: 8080,
            wssPort: 8080,
            forceTLS: false, // Sesuaikan jika menggunakan HTTPS
            disableStats: true,
        });

        // Berlangganan ke channel yang spesifik
        const channel = pusher.subscribe('proposal.1');

        // Mendengarkan event dari channel tersebut
        // Pastikan nama event ini sama persis dengan yang di broadcast di backend
        channel.bind('ProposalUpdated', function(data) {
            console.log('Event Real-time diterima:', data);
            alert(`Ada perubahan proposal: ${JSON.stringify(data)}`);
            // Contoh: perbarui elemen di halaman
            // document.getElementById('status').innerText = data.new_status;
        });
    </script>
</body>
</html>