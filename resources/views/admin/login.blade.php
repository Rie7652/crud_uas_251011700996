<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Museum Kita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(0, 0, 0, 0.48), rgba(0, 0, 0, 0.48)),
                url('/images/background_museum_kita.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-card {
        width: 90%;
        max-width: 350px;
        background: #fff;
        padding: 24px 25px 20px;
        border-radius: 12px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.4);
        }

        .login-title {
            text-align: center;
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: bold;
            color: #171717;
            margin-bottom: 10px;
        }

        .gold-line {
            height: 2px;
            width: 100%;
            background: linear-gradient(to right, #d4af37, #a77b19);
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 16px;
            margin-bottom: 23px;
        }

        .form-label {
            font-size: 14px;
            font-weight: bold;
            color: #222;
            margin-bottom: 7px;
        }

        .form-control {
            height: 45px;
            border-radius: 7px;
            padding: 10px 12px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #c49a32;
            box-shadow: 0 0 0 0.2rem rgba(196, 154, 50, 0.15);
        }

        .account-info {
            text-align: center;
            font-size: 13px;
            color: #222;
            line-height: 1.7;
            margin: 17px 0;
        }

        .login-button {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 7px;
            background: #171717;
            color: white;
            font-size: 15px;
            font-weight: bold;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #d4af37;
            color: #171717;
        }

        .back-link {
            display: block;
            text-align: center;
            color: #777;
            text-decoration: none;
            font-size: 13px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .back-link:hover {
            color: #b08d20;
        }

        .footer {
            text-align: center;
            color: #777;
            font-size: 12px;
            margin-top: 15px;
        }

        @media (max-width: 600px) {
            .login-card {
                padding: 25px 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h1 class="login-title">MUSEUM KITA</h1>

        <div class="gold-line"></div>

        <p class="subtitle">Administrator Login</p>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan username atau email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="account-info">
                Username: <strong>admin@museumkita.com</strong><br>
                Password: <strong>admin12345</strong>
            </div>

            <button type="submit" class="login-button">
                LOGIN ADMIN
            </button>
        </form>

        <a href="{{ route('beranda') }}" class="back-link">
            &larr; Kembali ke Halaman Utama
        </a>

        <div class="footer">
            &copy; 2026 Museum Kita
        </div>

    </div>

</body>
</html>