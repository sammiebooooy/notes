<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Notes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #fafafa; color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; padding: 36px; width: 100%; max-width: 380px; }
        h2 { font-size: 1.4rem; font-weight: 600; margin-bottom: 24px; }
        form { display: flex; flex-direction: column; gap: 12px; }
        input { border: 1px solid #ddd; border-radius: 8px; padding: 10px 14px; font-size: 0.9rem; color: #111; outline: none; transition: border-color 0.2s; background: #fafafa; }
        input:focus { border-color: #999; background: #fff; }
        input::placeholder { color: #aaa; }
        button { background: #111; color: #fff; border: none; border-radius: 8px; padding: 11px; font-size: 0.9rem; font-weight: 500; cursor: pointer; transition: opacity 0.2s; }
        button:hover { opacity: 0.8; }
        small { color: #e55; font-size: 0.8rem; }
        .footer { text-align: center; margin-top: 20px; font-size: 0.85rem; color: #888; }
        .footer a { color: #111; text-decoration: none; font-weight: 500; }
        .footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Register</h2>
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}">
            @error('name') <small>{{ $message }}</small> @enderror
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
            @error('email') <small>{{ $message }}</small> @enderror
            <input type="password" name="password" placeholder="Password">
            @error('password') <small>{{ $message }}</small> @enderror
            <input type="text" name="admin_key" placeholder="Admin Key (optional)">
            <button type="submit">Register</button>
        </form>
        <div class="footer">
            Have an account? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</body>
</html>
