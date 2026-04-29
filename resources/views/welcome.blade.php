<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #fafafa; color: #111; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px; }
        .container { max-width: 400px; width: 100%; text-align: center; }
        h1 { font-size: 2rem; font-weight: 600; margin-bottom: 8px; }
        p { color: #666; margin-bottom: 32px; font-size: 0.95rem; }
        .actions { display: flex; gap: 12px; justify-content: center; }
        a { padding: 10px 24px; border-radius: 8px; font-size: 0.9rem; text-decoration: none; font-weight: 500; transition: opacity 0.2s; }
        .btn-primary { background: #111; color: #fff; }
        .btn-secondary { background: #fff; color: #111; border: 1px solid #ddd; }
        a:hover { opacity: 0.75; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Notes</h1>
        <p>A simple place to keep your thoughts.</p>
        <div class="actions">
            <a href="{{ route('login') }}" class="btn-primary">Login</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-secondary">Register</a>
            @endif
        </div>
    </div>
</body>
</html>
