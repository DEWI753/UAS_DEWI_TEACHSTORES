
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir | TECHSTORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: #f2f5fa;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: #fff;
            padding: 38px 35px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(16, 39, 68, .09);
            border: 1px solid #e8edf4;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            background: #142d4e;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 14px;
            border-radius: 15px;
            font-size: 28px;
            font-weight: bold;
        }

        .brand-name {
            text-align: center;
            color: #142d4e;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .brand-subtitle {
            text-align: center;
            color: #7b8798;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .login-title {
            color: #142d4e;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .login-description {
            color: #7b8798;
            font-size: 13px;
            margin-bottom: 23px;
        }

        .form-label {
            color: #34445b;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            min-height: 46px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            font-size: 13px;
            padding: 10px 13px;
        }

        .form-control:focus {
            border-color: #426b9b;
            box-shadow: 0 0 0 3px rgba(66,107,155,.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #7b8798;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            min-height: 47px;
            background: #142d4e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 22px;
            transition: .2s;
        }

        .btn-login:hover {
            background: #214b79;
            color: white;
        }

        .remember-label {
            color: #68778c;
            font-size: 12px;
        }

        .forgot-link {
            color: #28598d;
            text-decoration: none;
            font-size: 12px;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            color: #9aa5b4;
            font-size: 11px;
            margin-top: 22px;
        }

        .alert {
            font-size: 12px;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <!-- Logo dan Identitas Aplikasi -->
        <div class="brand-logo">T</div>

        <div class="brand-name">
            TECHSTORE
        </div>

        <div class="brand-subtitle">
            Sistem Penjualan Laptop dan Elektronik
        </div>

        <hr class="mb-4">

        <!-- Judul Login -->
        <h5 class="login-title">Login Kasir</h5>

        <p class="login-description">
            Silakan masuk untuk mengakses Dashboard TECHSTORE.
        </p>

        <!-- Status Login -->
        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- Pesan Error -->
        @if($errors->any())
            <div class="alert alert-danger">
                Email atau password yang kamu masukkan tidak sesuai.
            </div>
        @endif

        <!-- Form Login Breeze -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">
                    Email Kasir
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email kasir"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                >

                @error('email')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">
                    Password
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>

                @error('password')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Remember Me dan Lupa Password -->
            <div class="d-flex justify-content-between align-items-center">

                <label class="remember-label">
                    <input
                        type="checkbox"
                        name="remember"
                        class="form-check-input me-1"
                    >
                    Ingat Saya
                </label>

                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="forgot-link">
                        Lupa Password?
                    </a>
                @endif

            </div>

            <!-- Tombol Login -->
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                LOGIN
            </button>

        </form>

        <div class="login-footer">
            © 2026 TECHSTORE. All Rights Reserved.
            <br>
            Sistem Informasi Penjualan
        </div>

    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

</body>
</html>
