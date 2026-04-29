<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Notes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #fafafa; color: #111; min-height: 100vh; padding: 32px 16px; }
        .container { max-width: 480px; margin: 0 auto; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; }
        .header-info span { font-weight: 600; font-size: 1rem; display: block; }
        .header-info small { font-size: 0.8rem; color: #888; }
        .logout-btn { background: none; border: 1px solid #ddd; border-radius: 8px; padding: 6px 14px; font-size: 0.85rem; cursor: pointer; color: #555; transition: all 0.2s; }
        .logout-btn:hover { border-color: #999; color: #111; }
        .note { background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; padding: 16px; margin-bottom: 12px; }
        .note-title { font-weight: 600; font-size: 0.95rem; margin-bottom: 4px; }
        .note-content { font-size: 0.875rem; color: #555; line-height: 1.5; }
        .note-meta { font-size: 0.78rem; color: #aaa; margin-top: 8px; }
        .empty { text-align: center; color: #aaa; font-size: 0.9rem; padding: 40px 0; }
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="header-info">
            <span>{{ auth()->user()->name }}</span>
            <small>Admin · all notes</small>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </header>

    @if(isset($notes) && count($notes) > 0)
        @foreach($notes as $note)
            <div class="note">
                <div class="note-title">{{ $note->title }}</div>
                <div class="note-content">{{ $note->content }}</div>
                <div class="note-meta">by {{ $note->user->name }}</div>
            </div>
        @endforeach
    @else
        <div class="empty">No notes yet.</div>
    @endif
</div>
</body>
</html>
