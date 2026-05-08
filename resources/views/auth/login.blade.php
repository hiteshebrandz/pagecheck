<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
    <style>
        :root {
            --bg: #0a0a0f;
            --surface: #12121a;
            --surface2: #1a1a26;
            --accent: #7b61ff;
            --text: #f0eff8;
            --muted: #8884a8;
            --border: rgba(123, 97, 255, 0.22);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at top right, rgba(123, 97, 255, 0.16), transparent 45%), var(--bg);
            font-family: 'DM Sans', Arial, sans-serif;
            color: var(--text);
            padding: 1rem;
        }
        .card {
            width: 100%;
            max-width: 460px;
            background: linear-gradient(160deg, var(--surface), var(--surface2));
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.4rem;
        }
        h1 { margin: 0 0 0.4rem; font-size: 1.6rem; }
        .muted { color: var(--muted); margin: 0 0 1.2rem; font-size: 0.95rem; }
        .field { display: grid; gap: 0.4rem; margin-bottom: 0.9rem; }
        label { font-size: 0.88rem; color: var(--muted); }
        input[type="email"], input[type="password"] {
            border: 1px solid var(--border);
            background: #10101a;
            color: var(--text);
            border-radius: 9px;
            padding: 0.68rem 0.75rem;
            font: inherit;
            width: 100%;
        }
        .row { display: flex; justify-content: space-between; align-items: center; margin: 0.8rem 0 1rem; }
        .btn {
            border: 0;
            background: var(--accent);
            color: #fff;
            border-radius: 9px;
            padding: 0.68rem 1rem;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
        }
        a { color: #b5a8ff; text-decoration: none; font-size: 0.88rem; }
        .error { color: #ff9ea7; font-size: 0.84rem; margin: 0.2rem 0 0; }
        .status { color: #00e5c8; margin-bottom: 0.8rem; }
        .home-link { display: inline-block; margin-top: 0.9rem; color: var(--muted); font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Welcome Back</h1>
        <p class="muted">Login to your dashboard.</p>

        @if (session('status'))
            <p class="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="row">
                <label style="display:flex; align-items:center; gap:0.4rem; color: var(--muted); font-size:0.88rem;">
                    <input id="remember_me" type="checkbox" name="remember">
                    Remember me
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button class="btn" type="submit">Log in</button>
        </form>

        <a class="home-link" href="{{ route('portfolio') }}">← Back to portfolio</a>
    </div>
</body>
</html>
