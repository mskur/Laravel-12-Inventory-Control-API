<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login – Inventory</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }
        body {
            background: #f2f3f7;
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
        }
        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 380px;
            background: #fff;
            border-radius: 14px;
            padding: 32px 30px 28px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.15);
        }
        .login-title {
            text-align: center;
            margin-bottom: 24px;
            font-size: 22px;
            font-weight: 600;
            color: #1f2937;
        }
        .subtitle {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            margin-top: -10px;
            margin-bottom: 20px;
        }
        .alert {
            font-size: 13px;
            padding: 8px 10px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .form-group { margin-top: 12px; text-align: left; }
        label {
            font-size: 13px;
            color: #374151;
            font-weight: 500;
        }
        .input-wrapper {
            margin-top: 6px;
            position: relative;
        }
        .input-wrapper i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #9ca3af;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 10px 10px 30px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.1);
        }
        .btn {
            width: 100%;
            margin-top: 20px;
            padding: 11px;
            border-radius: 999px;
            border: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
        }
        .btn-primary {
            background: #ef4444;
            color: white;
        }
        .btn-primary:hover { background: #dc2626; }
        .footer-text {
            margin-top: 18px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
        }
        .footer-text span { font-weight: 500; }
    </style>
</head>
<body>
<div class="container">
    <div class="login-card">
        <div class="login-title">Log in</div>
        <div class="subtitle">Masuk ke sistem inventory Anda</div>

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="padding-left: 16px; margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li style="list-style: disc;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="form-group">
                <label for="email_user">Email</label>
                <div class="input-wrapper">
                    <i class="fa-regular fa-envelope"></i>
                    <input
                        type="email"
                        id="email_user"
                        name="email_user"
                        value="{{ old('email_user') }}"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password_user">Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input
                        type="password"
                        id="password_user"
                        name="password_user"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Login
            </button>
        </form>

        <div class="footer-text">
            © {{ date('Y') }} Inventory System. <span>Superadmin</span> yang mengatur akun.
        </div>
    </div>
</div>
</body>
</html>
