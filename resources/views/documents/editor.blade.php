<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $document->title }} - NexDocs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .editor-container { max-width: 800px; margin: 30px auto; background: white; padding: 40px; border-radius: 4px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); min-height: 500px; }
        .editor-textarea { width: 100%; border: none; outline: none; resize: none; min-height: 450px; font-size: 16px; line-height: 1.6; }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white border-bottom px-4">
    <span class="navbar-brand fw-bold text-primary">📝 NexDocs</span>
    <span class="text-muted small">User Aktif: <strong>{{ Auth::user()->name }}</strong></span>
</nav>

<div class="container">
    <div class="editor-container">
        <h2 class="fw-bold text-dark mb-4" contenteditable="false">{{ $document->title }}</h2>
        <hr>
        
        <textarea class="editor-textarea" id="document-content" placeholder="Mulai mengetik tugas kelompok di sini...">{{ $document->content }}</textarea>
    </div>
</div>
@vite(['resources/js/app.js'])

<script>
    const documentId = "{{ $document->id }}";
    const editor = document.getElementById('document-content');

    // 1. Live Update (Mengetik Otomatis Menyimpan & Kirim via WebSocket)
    editor.addEventListener('input', function() {
        let contentValue = editor.value;

        // Kirim perubahan ke database Laravel
        fetch(`/documents/${documentId}/live-update`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                content: contentValue,
                cursor_position: editor.selectionStart
            })
        });
    });

    // 2. Multi-user & Live Cursor (Mendengar ketikan dari user lain secara real-time)
    // Fitur ini otomatis aktif jika Laravel Reverb / Pusher kamu sudah dinyalakan
    Echo.private(`documents.${documentId}`)
        .listen('DocumentUpdated', (e) => {
            if (e.userId !== "{{ Auth::id() }}") {
                // Update isi teks di layar kita jika orang lain sedang mengetik
                editor.value = e.document.content;
                console.log(`${e.userInfo.user_name} sedang mengetik...`);
            }
        });
</script>
</body>
</html>