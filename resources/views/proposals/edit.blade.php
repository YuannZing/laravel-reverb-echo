{{-- resources/views/proposals/edit.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Proposal #{{ $proposal->id }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/js/app.js'])
    <style>
        body {
            font-family: system-ui, Arial, sans-serif;
            padding: 24px;
        }

        .row {
            display: grid;
            gap: 12px;
            max-width: 840px;
        }

        label {
            font-weight: 600;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 220px;
            resize: vertical;
        }

        .status {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #aaa;
        }

        .dot.online {
            background: #22c55e;
        }

        .muted {
            color: #666;
            font-size: 12px;
        }

        .small {
            font-size: 12px;
            color: #888;
        }
    </style>
</head>

<body>
    <h1>Editor Proposal #{{ $proposal->id }}</h1>

    <div class="status">
        <span id="conn-dot" class="dot"></span>
        <span id="conn-text" class="muted">Menyambungkan...</span>
    </div>

    <div class="row">
        <label for="title">Judul</label>
        <input id="title" type="text" value="{{ $proposal->title }}" />

        <label for="content">Konten</label>
        <textarea id="content">{{ $proposal->content }}</textarea>

        <label for="closing">Penutup</label>
        <input id="closing" type="text" value="{{ $proposal->closing }}" placeholder="(opsional)" />
        <div class="small">Edit dari 2 browser berbeda untuk uji realtime.</div>
    </div>


    <script type="module">
        const proposalId = {{ $proposal->id }};
        if (typeof crypto.randomUUID !== 'function') {
            crypto.randomUUID = function () {
                let d = new Date().getTime();
                let d2 = ((typeof performance !== 'undefined') && performance.now && (performance.now() * 1000)) || 0;
                return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
                    let r = Math.random() * 16;
                    if (d > 0) {
                        r = (d + r) % 16 | 0;
                        d = Math.floor(d / 16);
                    } else {
                        r = (d2 + r) % 16 | 0;
                        d2 = Math.floor(d2 / 16);
                    }
                    return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
                });
            };
        }
        const editorId = crypto.randomUUID();

        const $title = document.getElementById('title');
        const $content = document.getElementById('content');
        const $closing = document.getElementById('closing');
        const $dot = document.getElementById('conn-dot');
        const $text = document.getElementById('conn-text');

        // --- indikator koneksi ---
        function setOnlineState(online) {
            if (online) {
                $dot.classList.add('online');
                $text.textContent = 'Online — tersambung ke Reverb';
            } else {
                $dot.classList.remove('online');
                $text.textContent = 'Offline — mencoba menyambung...';
            }
        }

        (function bindConn() {
            const conn = window.Echo.connector.pusher.connection;
            const update = () => setOnlineState(conn.state === 'connected');
            conn.bind('connected', update);
            conn.bind('disconnected', update);
            conn.bind('error', () => setOnlineState(false));
            update();
        })();

        // --- subscribe channel Reverb ---
        const channel = window.Echo.channel(`proposal.${proposalId}`);

        // Terima update dari server
        channel.listen('.ProposalUpdated', (data) => {
            if (data.editorId === editorId) return; // jangan overwrite diri sendiri
            if (typeof data.title === 'string' && data.title !== $title.value) $title.value = data.title;
            if (typeof data.content === 'string' && data.content !== $content.value) $content.value = data.content;
            if ((data.closing ?? '') !== $closing.value) $closing.value = data.closing ?? '';
        });

        // --- cache sementara ---
        async function saveToCache() {
            try {
                await axios.post(`/proposals/${proposalId}/cache`, {
                    title: $title.value,
                    content: $content.value,
                    closing: $closing.value || null
                });
            } catch (e) { console.error('Gagal save cache', e); }
        }

        async function loadFromCache() {
            try {
                const res = await axios.get(`/proposals/${proposalId}/cache`);
                const data = res.data;
                if (data.title) $title.value = data.title;
                if (data.content) $content.value = data.content;
                if (data.closing !== null) $closing.value = data.closing;
            } catch (e) { console.error('Gagal load cache', e); }
        }

        await loadFromCache();

        // --- autosave DB tiap 1 menit ---
        // let lastSaveTime = Date.now();
        // setInterval(async () => {
        //     const now = Date.now();
        //     if (now - lastSaveTime >= 60000) {
        //         try {
        //             const res = await axios.get(`/proposals/${proposalId}/cache`);
        //             const cachedData = res.data;
        //             await axios.put(`/proposals/${proposalId}`, { ...cachedData, editorId });
        //             lastSaveTime = Date.now();
        //             console.log('✅ Autosave ke DB');
        //         } catch (err) { console.error('❌ Gagal autosave', err); }
        //         lastSaveTime = now;
        //     }
        // }, 5000);
        setInterval(async () => {
            try {
                const res = await axios.get(`/proposals/${proposalId}/cache`);
                const cachedData = res.data;
                await axios.put(`/proposals/${proposalId}`, { ...cachedData, editorId });
                console.log('✅ Autosave ke DB');
            } catch (err) {
                console.error('❌ Gagal autosave', err);
            }
        }, 60000); // langsung tiap 60 detik


        // --- handle input (optimistic + broadcast) ---
        let broadcastTimer;
        function handleInput() {
            clearTimeout(broadcastTimer);
            broadcastTimer = setTimeout(async () => {
                // Optimistic update sudah dilakukan secara otomatis di input
                // Broadcast ke server untuk Reverb
                try {
                    await axios.post(`/proposals/${proposalId}/broadcast`, {
                        editorId,
                        title: $title.value,
                        content: $content.value,
                        closing: $closing.value
                    });
                } catch (e) {
                    console.error('Broadcast gagal', e);
                }

                saveToCache();
            }, 50);
        }

        $title.addEventListener('input', handleInput);
        $content.addEventListener('input', handleInput);
        $closing.addEventListener('input', handleInput);
    </script>

</body>

</html>