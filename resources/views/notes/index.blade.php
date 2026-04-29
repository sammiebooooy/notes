@extends('layouts.app')

@section('content')
<div style="max-width:480px;margin:0 auto;padding:32px 16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;">
        <span style="font-weight:600;">Notes</span>
        <a href="{{ route('show') }}" style="font-size:0.85rem;color:#555;text-decoration:none;">Profile</a>
    </div>

    <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:20px;margin-bottom:24px;">
        <form method="POST" action="/notes" style="display:flex;flex-direction:column;gap:10px;">
            @csrf
            <input name="title" placeholder="Title" style="border:1px solid #ddd;border-radius:8px;padding:9px 12px;font-size:0.9rem;outline:none;background:#fafafa;">
            <textarea name="content" rows="3" placeholder="Write a note…" style="border:1px solid #ddd;border-radius:8px;padding:9px 12px;font-size:0.9rem;outline:none;background:#fafafa;resize:none;font-family:inherit;"></textarea>
            <button style="background:#111;color:#fff;border:none;border-radius:8px;padding:10px;font-size:0.9rem;font-weight:500;cursor:pointer;">Add Note</button>
        </form>
    </div>

    @foreach($notes as $note)
        <div style="background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:16px;margin-bottom:12px;">
            <div style="font-weight:600;font-size:0.95rem;margin-bottom:4px;">{{ $note->title }}</div>
            <div style="font-size:0.875rem;color:#555;line-height:1.5;">{{ $note->content }}</div>
            <form method="POST" action="/notes/{{ $note->id }}">
                @csrf
                @method('DELETE')
                <button style="background:none;border:none;color:#bbb;font-size:0.8rem;cursor:pointer;margin-top:10px;padding:0;" onmouseover="this.style.color='#e55'" onmouseout="this.style.color='#bbb'">Delete</button>
            </form>
        </div>
    @endforeach

    @if($notes->isEmpty())
        <div style="text-align:center;color:#aaa;font-size:0.9rem;padding:40px 0;">No notes yet.</div>
    @endif
</div>
@endsection
