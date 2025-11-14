<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Reply;
use Illuminate\Http\Request;

class CommentManagementController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['gallery', 'replies'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        $replies = Reply::with(['comment.gallery'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.comments.index', compact('comments', 'replies'));
    }

    public function approveComment(Comment $comment)
    {
        $comment->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Komentar berhasil disetujui!');
    }

    public function deleteComment(Comment $comment)
    {
        $comment->delete();
        return redirect()->back()->with('success', 'Komentar berhasil dihapus!');
    }

    public function approveReply(Reply $reply)
    {
        $reply->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Balasan komentar berhasil disetujui!');
    }

    public function deleteReply(Reply $reply)
    {
        $reply->delete();
        return redirect()->back()->with('success', 'Balasan komentar berhasil dihapus!');
    }
}