@extends('layouts.app')

@section('title', 'Manajemen Komentar - Admin')

@section('content')
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">
            <i class="fas fa-comments me-2"></i>Manajemen Komentar & Balasan
        </h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" id="commentTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments" type="button" role="tab">
                <i class="fas fa-comment me-1"></i>Komentar ({{ $comments->total() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="replies-tab" data-bs-toggle="tab" data-bs-target="#replies" type="button" role="tab">
                <i class="fas fa-reply me-1"></i>Balasan ({{ $replies->total() }})
            </button>
        </li>
    </ul>

    <div class="tab-content" id="commentTabsContent">
        <!-- Comments Tab -->
        <div class="tab-pane fade show active" id="comments" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-comment me-2"></i>Daftar Komentar
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($comments as $comment)
                        <div class="comment-item border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <h6 class="mb-0 me-3">{{ $comment->name }}</h6>
                                        <span class="badge bg-{{ $comment->is_approved ? 'success' : 'warning' }}">
                                            {{ $comment->is_approved ? 'Disetujui' : 'Pending' }}
                                        </span>
                                        <small class="text-muted ms-3">{{ $comment->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                    <p class="mb-2">{{ $comment->comment }}</p>
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted me-3">
                                            <i class="fas fa-image me-1"></i>
                                            <a href="{{ route('gallery.show', $comment->gallery) }}" class="text-decoration-none">
                                                {{ $comment->gallery->title }}
                                            </a>
                                        </span>
                                        <span class="text-muted">
                                            <i class="fas fa-reply me-1"></i>{{ $comment->replies()->count() }} balasan
                                        </span>
                                    </div>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    @if(!$comment->is_approved)
                                        <form action="{{ route('comments.approve', $comment) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check me-1"></i>Setujui
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Hapus komentar ini?')">
                                            <i class="fas fa-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada komentar</p>
                        </div>
                    @endforelse
                    
                    {{ $comments->links() }}
                </div>
            </div>
        </div>

        <!-- Replies Tab -->
        <div class="tab-pane fade" id="replies" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-reply me-2"></i>Daftar Balasan Komentar
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($replies as $reply)
                        <div class="reply-item border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <h6 class="mb-0 me-3">{{ $reply->name }}</h6>
                                        <span class="badge bg-{{ $reply->is_approved ? 'success' : 'warning' }}">
                                            {{ $reply->is_approved ? 'Disetujui' : 'Pending' }}
                                        </span>
                                        <small class="text-muted ms-3">{{ $reply->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                    <p class="mb-2">{{ $reply->reply }}</p>
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted me-3">
                                            <i class="fas fa-comment me-1"></i>
                                            Balasan untuk: {{ $reply->comment->name }}
                                        </span>
                                        <span class="text-muted">
                                            <i class="fas fa-image me-1"></i>
                                            <a href="{{ route('gallery.show', $reply->comment->gallery) }}" class="text-decoration-none">
                                                {{ $reply->comment->gallery->title }}
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <div class="btn-group btn-group-sm">
                                    @if(!$reply->is_approved)
                                        <form action="{{ route('replies.approve', $reply) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check me-1"></i>Setujui
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('replies.destroy', $reply) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Hapus balasan ini?')">
                                            <i class="fas fa-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-reply fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada balasan komentar</p>
                        </div>
                    @endforelse
                    
                    {{ $replies->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
