<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shorter — Сокращатель ссылок</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0f1117; --surface: #1a1d27; --border: #2a2f3e;
            --text: #e8eaed; --muted: #8b919e; --accent: #6366f1;
            --accent-hover: #818cf8; --success: #34d399; --error: #f87171;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg); color: var(--text);
            min-height: 100vh; display: flex; flex-direction: column; align-items: center;
        }
        nav {
            width: 100%; max-width: 720px; display: flex;
            justify-content: flex-end; gap: 1rem; padding: 1.5rem 1rem 0;
        }
        nav a { color: var(--muted); font-size: 0.9rem; text-decoration: none; }
        nav a:hover { color: var(--text); }
        .container { width: 100%; max-width: 560px; padding: 2rem 1rem; flex: 1; }
        header { text-align: center; margin-bottom: 2.5rem; }
        header h1 { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; }
        header p { color: var(--muted); }
        .card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 12px; padding: 1.5rem;
        }
        form { display: flex; gap: 0.75rem; }
        input[type="url"] {
            flex: 1; background: var(--bg); border: 1px solid var(--border);
            border-radius: 8px; color: var(--text); font-size: 0.95rem;
            padding: 0.75rem 1rem; outline: none;
        }
        input[type="url"]:focus { border-color: var(--accent); }
        button[type="submit"] {
            background: var(--accent); border: none; border-radius: 8px;
            color: #fff; cursor: pointer; font-weight: 600;
            padding: 0.75rem 1.25rem; white-space: nowrap;
        }
        button[type="submit"]:hover { background: var(--accent-hover); }
        .alert { margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid var(--border); }
        .alert-label { color: var(--muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
        .alert-link { color: var(--success); font-size: 0.95rem; word-break: break-all; }
        .errors { color: var(--error); font-size: 0.875rem; margin-top: 0.75rem; }
        footer { color: var(--muted); font-size: 0.8rem; padding: 2rem; text-align: center; }
    </style>
</head>
<body>
    <nav>
        @auth
            <a href="{{ url('/cabinet') }}">Личный кабинет</a>
        @else
            <a href="{{ url('/cabinet/login') }}">Войти</a>
            <a href="{{ url('/cabinet/register') }}">Регистрация</a>
        @endauth
    </nav>

    <div class="container">
        <header>
            <h1>URL Shorter</h1>
            <p>Сократите длинную ссылку в один клик</p>
        </header>

        <div class="card">
            <form method="POST" action="{{ route('shorten') }}">
                @csrf
                <input type="url" name="url" placeholder="https://example.com/page" value="{{ old('url') }}" required>
                <button type="submit">Сократить</button>
            </form>

            @if ($errors->any())
                <div class="errors">{{ $errors->first() }}</div>
            @endif

            @if (session('short_url'))
                <div class="alert">
                    <p class="alert-label">Короткая ссылка</p>
                    <p class="alert-link">{{ session('short_url') }}</p>
                </div>
            @endif
        </div>
    </div>

    <footer>URL Shorter &copy; {{ date('Y') }}</footer>
</body>
</html>
