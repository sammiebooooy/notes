<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile — Notes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #fafafa; color: #111; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; padding: 40px 36px; width: 100%; max-width: 360px; text-align: center; }
        .avatar { width: 72px; height: 72px; border-radius: 50%; background: #f0f0f0; border: 1px solid #e5e5e5; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 600; color: #555; }
        h2 { font-size: 1.3rem; font-weight: 600; margin-bottom: 4px; }
        .role { font-size: 0.85rem; color: #888; margin-bottom: 12px; }
        .bio { font-size: 0.875rem; color: #555; line-height: 1.6; margin-bottom: 24px; }
        a { display: inline-block; background: #111; color: #fff; text-decoration: none; border-radius: 8px; padding: 9px 24px; font-size: 0.875rem; font-weight: 500; transition: opacity 0.2s; }
        a:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="card">
        <div class="avatar">JC</div>
        <h2>Jun Canto</h2>
        <div class="role">Web Developer</div>
        <p class="bio">Building Web Apps.</p>
        <a href="{{ route('/') }}">Back</a>
    </div>
</body>
</html>
