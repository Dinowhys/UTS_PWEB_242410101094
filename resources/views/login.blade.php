<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Kopi Nusantara</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            background: #2C1A0E;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .login-logo .icon {
            font-size: 2.8rem;
        }

        .login-logo h4 {
            color: #2C1A0E;
            font-weight: 700;
            margin: 0.3rem 0 0;
        }

        .login-logo small {
            color: #9e8070;
            font-size: 0.8rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #4a3728;
        }

        .form-control {
            border-radius: 8px;
            border: 1.5px solid #e0d4c5;
            font-size: 0.9rem;
            padding: 0.55rem 0.85rem;
        }

        .form-control:focus {
            border-color: #C8956C;
            box-shadow: 0 0 0 3px rgba(200, 149, 108, 0.15);
        }

        .btn-masuk {
            background: #6B3A2A;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.65rem;
            font-weight: 600;
            width: 100%;
            font-size: 0.9rem;
            transition: background 0.2s;
        }

        .btn-masuk:hover {
            background: #2C1A0E;
            color: #fff;
        }

        .hint {
            text-align: center;
            font-size: 0.75rem;
            color: #b09080;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <div class="icon">☕</div>
            <h4>Kopi Nusantara</h4>
            <small>Sistem Manajemen Biji Kopi</small>
        </div>

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn-masuk">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <p class="hint">Masukkan username & password untuk mengakses sistem</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
