<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\Comment;
use Illuminate\Http\Request;

class ReplyController extends Controller
{
    public function store(Request $request, Comment $comment)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'reply' => 'required|string|max:1000',
        ]);

        $reply = Reply::create([
            'comment_id' => $comment->id,
            'name' => $request->name,
            'email' => $request->email,
            'reply' => $request->reply,
            'is_approved' => true
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Balasan komentar berhasil dipublikasikan!',
                'reply' => $reply,
                'delete_url' => route('replies.destroy', $reply),
            ], 201);
        }

        return redirect()->back()->with('success', 'Balasan komentar berhasil dipublikasikan!');
    }

    public function approve(Reply $reply)
    {
        $reply->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Balasan komentar berhasil disetujui!');
    }

    public function destroy(Reply $reply)
    {
        $reply->delete();
        return redirect()->back()->with('success', 'Balasan komentar berhasil dihapus!');
    }
}