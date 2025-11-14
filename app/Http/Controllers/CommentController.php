<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Gallery;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Gallery $gallery)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'gallery_id' => $gallery->id,
            'name' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment,
            'is_approved' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Komentar Anda berhasil dipublikasikan.',
                'comment' => $comment->load('approvedReplies'),
                'delete_url' => route('comments.destroy', $comment),
                'reply_store_url' => route('replies.store', $comment),
            ], 201);
        }

        return back()->with('success', 'Komentar Anda berhasil dipublikasikan.');
    }

    public function approve(Comment $comment)
    {
        $comment->update(['is_approved' => true]);
        return back()->with('success', 'Komentar telah disetujui.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Komentar telah dihapus.');
    }
}
