
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Manajemen Konten</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: #eff6ff;
        }

        .login-box {
            width: 380px;
            max-width: 92%;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 10px 35px #00000012;
        }

        h2 { color: #1e3a8a; margin-bottom: 8px; }
        p { color: #64748b; }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 24px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #1d4ed8; }

        .error { color: #dc2626; font-size: 13px; }
        .success { color: #15803d; font-size: 13px; }
    </style>
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>

<body>
    <div class="login-box">
        <h2>Media Content</h2>
        <p>Login ke Sistem Manajemen Konten</p>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('login.submit') }}"
              method="POST">
            @csrf

            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email"
                   required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password"
                   required>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>