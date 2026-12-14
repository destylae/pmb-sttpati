<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin PMB | STT Pati</title>
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .pita-admin {
            background: #f4b400;
            color: #1a3a6b;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 8px;
        }

        .card-body {
            padding: 30px;
        }

        .header-text h4 {
            color: #1a3a6b;
            font-weight: 800;
            margin: 15px 0 5px 0;
        }

        .header-text p {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #1a3a6b;
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: #1a3a6b;
        }

        .btn-login {
            width: 100%;
            background: #1a3a6b;
            color: #fff;
            font-weight: 700;
            padding: 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 20px;
            font-size: 14px;
        }

        .btn-login:hover {
            background: #f4b400;
            color: #1a3a6b;
        }

        .garis-pemisah {
            display: flex;
            align-items: center;
            text-align: center;
            color: #adb5bd;
            font-size: 12px;
            margin: 20px 0;
        }

        .garis-pemisah::before,
        .garis-pemisah::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e5e7eb;
        }

        .garis-pemisah:not(:empty)::before {
            margin-right: .25em;
        }

        .garis-pemisah:not(:empty)::after {
            margin-left: .25em;
        }

        .tautan-pendaftar {
            display: block;
            text-align: center;
            font-size: 13px;
            color: #1a3a6b;
            font-weight: 600;
            text-decoration: none;
        }

        .tautan-pendaftar:hover {
            text-decoration: underline;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <!-- Pita Atas -->
        <div class="pita-admin">
            <i class="fas fa-shield-alt"></i> Akses Khusus &middot; Admin PMB
        </div>

        <div class="card-body">
            <!-- Header -->
            <div class="header-text text-center">
                <img src="{{ asset('assets/img/logo-stt.png') }}" alt="Logo STT Pati" style="height: 55px;">
                <h4>Portal Admin PMB</h4>
                <p>Sekolah Tinggi Teknik Pati</p>
            </div>

            <!-- Error Message -->
            @if ($errors->any())
                <div class="alert-danger">
                    @foreach ($errors->all() as $error)
                        <div><i class="fas fa-exclamation-triangle"></i> {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Form -->
            <form action="/login" method="POST">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}"
                        placeholder="Masukkan email admin" required autofocus>
                </div>

                <div style="margin-bottom: 5px;">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Masukkan kata sandi" required>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-right-to-bracket" style="margin-right: 5px;"></i> Masuk ke Dashboard
                </button>
            </form>

            <!-- Pemisah -->
            <div class="garis-pemisah">Bukan bagian dari admin?</div>

            <!-- Tautan Calon Mahasiswa -->
            <a href="/login-pendaftar" class="tautan-pendaftar">
                <i class="fas fa-user-graduate" style="margin-right: 5px;"></i>
                Masuk sebagai Calon Mahasiswa
            </a>
        </div>
    </div>
</body>

</html>
