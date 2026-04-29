<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #fafafa; color: #111; min-height: 100vh; padding: 32px 16px; }
        .container { max-width: 480px; margin: 0 auto; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; }
        header span { font-weight: 600; font-size: 1rem; }
        .logout-btn { background: none; border: 1px solid #ddd; border-radius: 8px; padding: 6px 14px; font-size: 0.85rem; cursor: pointer; color: #555; transition: all 0.2s; }
        .logout-btn:hover { border-color: #999; color: #111; }
        .add-form { background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; padding: 20px; margin-bottom: 24px; display: flex; flex-direction: column; gap: 10px; }
        input, textarea { border: 1px solid #ddd; border-radius: 8px; padding: 9px 12px; font-size: 0.9rem; color: #111; outline: none; background: #fafafa; font-family: inherit; transition: border-color 0.2s; }
        input:focus, textarea:focus { border-color: #999; background: #fff; }
        input::placeholder, textarea::placeholder { color: #aaa; }
        textarea { resize: none; }
        .add-btn { background: #111; color: #fff; border: none; border-radius: 8px; padding: 10px; font-size: 0.9rem; font-weight: 500; cursor: pointer; transition: opacity 0.2s; }
        .add-btn:hover { opacity: 0.8; }
        .note { background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; padding: 16px; margin-bottom: 12px; }
        .note-title { font-weight: 600; font-size: 0.95rem; margin-bottom: 4px; }
        .note-content { font-size: 0.875rem; color: #555; line-height: 1.5; }
        .note-meta { font-size: 0.78rem; color: #aaa; margin-top: 8px; }
        .delete-btn { background: none; border: none; color: #bbb; font-size: 0.8rem; cursor: pointer; margin-top: 10px; padding: 0; transition: color 0.2s; }
        .delete-btn:hover { color: #e55; }
        .empty { text-align: center; color: #aaa; font-size: 0.9rem; padding: 40px 0; }
    </style>
</head>
<body>
<div class="container">
    @php $user = auth()->user(); @endphp

    <header>
        <span>{{ $user->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </header>

    @if($user->role != 1)
    <div class="add-form">
        <form method="POST" action="/notes" style="display:flex;flex-direction:column;gap:10px;">
            @csrf
            <input type="text" name="title" placeholder="Title" required>
            <textarea name="content" rows="3" placeholder="Write a note…" required></textarea>
            <button type="submit" class="add-btn">Add Note</button>
        </form>
    </div>
    @endif

    @if(isset($notes) && count($notes) > 0)
        @foreach($notes as $note)
            <div class="note">
                <div class="note-title">{{ $note->title }}</div>
                <div class="note-content">{{ $note->content }}</div>
                @if($user->role == 1)
                    <div class="note-meta">by {{ $note->user->name }}</div>
                @endif
                @if($user->role != 1)
                    <form method="POST" action="/notes/{{ $note->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                @endif
            </div>
        @endforeach
    @else
        <div class="empty">No notes yet.</div>
    @endif
</div>
</body>
</html>
