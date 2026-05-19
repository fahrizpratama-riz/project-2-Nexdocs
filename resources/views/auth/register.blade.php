<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - NexDocs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border: none;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }
        .btn-google-blue {
            background-color: #1a73e8;
            color: white;
        }
        .btn-google-blue:hover {
            background-color: #155cb4;
            color: white;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark mb-1">NexDocs</h3>
        <p class="text-muted small">Buat akun baru untuk memulai</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf <div class="mb-3">
            <label for="name" class="form-label text-secondary small fw-bold">Nama Lengkap</label>
            <input type="text" name="name" id="name" class="form-control shadow-none" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama Anda">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label text-secondary small fw-bold">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control shadow-none" value="{{ old('email') }}" required placeholder="nama@email.com">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label text-secondary small fw-bold">Password</label>
            <input type="password" name="password" id="password" class="form-control shadow-none" required placeholder="Minimal 8 karakter">
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label text-secondary small fw-bold">Ulangi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control shadow-none" required placeholder="Ketik ulang password">
        </div>

        <button type="submit" class="btn btn-google-blue w-100 fw-bold py-2 shadow-sm mb-3">Daftar Akun</button>
    </form>

    <div class="text-center mt-3">
        <span class="small text-muted">Sudah punya akun? </span>
        <a href="{{ route('login') }}" class="small text-decoration-none fw-bold" style="color: #1a73e8;">Login di sini</a>
    </div>
</div>

</body>
</html>