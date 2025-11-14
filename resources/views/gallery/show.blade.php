@extends('layouts.app')

@section('title', $gallery->title . ' - Gallery Cahaya Rancamaya Islamic Boarding School')

@section('styles')
    <style>
        .gallery-hero-card {
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 55px rgba(0,0,0,0.12);
        }

        .interaction-buttons .btn {
            border-radius: 999px;
            font-weight: 600;
        }

        .comment-thread {
            border-bottom: 1px solid #eee;
            padding: 1.25rem 0;
        }

        .comment-author {
            font-weight: 600;
            color: #2c2c2c;
        }

        .comment-time {
            font-size: 0.85rem;
            color: #9a9a9a;
        }

        .comment-actions button {
            border-radius: 999px;
        }

        .reply-item {
            background: #f7f4ef;
            border-radius: 16px;
            padding: 0.85rem 1rem;
        }

        .reply-form {
            border-left: 3px solid #1ab6a6;
            padding-left: 1rem;
            margin-top: 1rem;
        }

        .empty-state {
            color: #9a9a9a;
        }
    </style>
@endsection

@section('content')
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">
            <i class="fas fa-image me-2"></i>{{ $gallery->title }}
        </h1>
        <div>
            @auth('admin')
                <a href="{{ route('gallery.edit', $gallery) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
            @endauth
            <a href="{{ route('gallery.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card gallery-hero-card">
                <img src="{{ Storage::url($gallery->image_path) }}" class="card-img-top" alt="{{ $gallery->title }}" style="max-height: 500px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $gallery->title }}</h5>
                    @if($gallery->description)
                        <p class="card-text">{{ $gallery->description }}</p>
                    @endif
                    
                    <!-- Social Interaction Buttons -->
                    <div class="social-interactions mb-4">
                        <div class="d-flex flex-wrap gap-3 align-items-center interaction-buttons">
                            <!-- Like Button -->
                            <button class="btn btn-outline-danger like-btn" data-gallery-id="{{ $gallery->id }}">
                                <i class="{{ request()->ip() && $gallery->likes()->where('ip_address', request()->ip())->exists() ? 'fas' : 'far' }} fa-heart me-2"></i>
                                <span class="like-count">{{ $gallery->likesCount() }}</span> Suka
                            </button>
                            
                            <!-- Share Buttons -->
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-outline-primary share-btn" data-url="{{ route('gallery.show', $gallery) }}" data-title="{{ $gallery->title }}">
                                    <i class="fas fa-share me-2"></i>Bagikan
                                </button>
                                <a class="btn btn-outline-success" target="_blank" rel="noopener" href="https://api.whatsapp.com/send?text={{ urlencode($gallery->title . ' ' . route('gallery.show', $gallery)) }}">
                                    <i class="fab fa-whatsapp me-2"></i>WhatsApp
                                </a>
                                <button class="btn btn-outline-secondary copy-link-btn" data-url="{{ route('gallery.show', $gallery) }}">
                                    <i class="fas fa-copy me-2"></i>Salin Link
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary me-2">
                                <i class="fas fa-tag me-1"></i>{{ ucfirst($gallery->category) }}
                            </span>
                            @if($gallery->is_featured)
                                <span class="badge bg-warning">
                                    <i class="fas fa-star me-1"></i>Featured
                                </span>
                            @endif
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>{{ $gallery->created_at->format('d M Y H:i') }}
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Comments Section -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-comments me-2"></i>Komentar ({{ $gallery->comments()->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Comment Form -->
                    <form id="comment-form" action="{{ route('comments.store', $gallery) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="comment" class="form-label">Komentar</label>
                            <textarea class="form-control @error('comment') is-invalid @enderror" 
                                      id="comment" name="comment" rows="3" required>{{ old('comment') }}</textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i>Kirim Komentar
                        </button>
                    </form>
                    
                    <!-- Comments List -->
                    <div class="comments-list" id="comments-list">
                        @php
                            $comments = $gallery->comments()->with('approvedReplies')->orderBy('created_at', 'desc')->get();
                        @endphp
                        @forelse($comments as $comment)
                            <div class="comment-thread" data-comment-id="{{ $comment->id }}">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <span class="comment-author">{{ $comment->name }}</span>
                                        <div class="comment-time">{{ $comment->created_at->diffForHumans() }}</div>
                                    </div>
                                    @auth('admin')
                                        <div class="btn-group btn-group-sm">
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                        onclick="return confirm('Hapus komentar ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endauth
                                </div>
                                <p class="mt-3 mb-3">{{ $comment->comment }}</p>
                                
                                <!-- Reply Button -->
                                <div class="comment-actions mt-2 d-flex align-items-center gap-2">
                                    <button class="btn btn-sm btn-outline-secondary reply-toggle" data-comment-id="{{ $comment->id }}" data-reply-count="{{ $replies->count() }}">
                                        <i class="fas fa-reply me-2"></i>Balas ({{ $replies->count() }})
                                    </button>
                                </div>
                                
                                <!-- Reply Form (Hidden by default) -->
                                <div class="reply-form mt-3" id="reply-form-{{ $comment->id }}" style="display: none;">
                                    <form class="reply-form-inner" data-action="{{ route('replies.store', $comment) }}" data-comment-id="{{ $comment->id }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" name="name" class="form-control form-control-sm mb-2" placeholder="Nama Anda" required>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Email Anda" required>
                                            </div>
                                        </div>
                                        <textarea class="form-control form-control-sm mb-2" name="reply" rows="2" placeholder="Tulis balasan Anda..." required></textarea>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="fas fa-paper-plane me-1"></i>Kirim Balasan
                                            </button>
                                            <button type="button" class="btn btn-secondary btn-sm reply-cancel" 
                                                    data-comment-id="{{ $comment->id }}">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                
                                <!-- Replies List -->
                                @php
                                    $replies = $comment->approvedReplies()->orderBy('created_at', 'asc')->get();
                                @endphp
                                <div class="replies mt-3 ms-4" data-reply-list="{{ $comment->id }}">
                                    @foreach($replies as $reply)
                                        <div class="reply-item mb-2" data-reply-id="{{ $reply->id }}">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <div>
                                                    <strong class="small">{{ $reply->name }}</strong>
                                                    <div class="comment-time">{{ $reply->created_at->diffForHumans() }}</div>
                                                </div>
                                                @auth('admin')
                                                    <form action="{{ route('replies.destroy', $reply) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                                onclick="return confirm('Hapus balasan ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endauth
                                            </div>
                                            <p class="small mt-1 mb-0">{{ $reply->reply }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 empty-state">
                                <i class="fas fa-comments fa-3x mb-3"></i>
                                <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Gallery
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Judul:</strong></td>
                            <td>{{ $gallery->title }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kategori:</strong></td>
                            <td>{{ ucfirst($gallery->category) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                @if($gallery->is_featured)
                                    <span class="badge bg-warning">Featured</span>
                                @else
                                    <span class="badge bg-secondary">Normal</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Dibuat:</strong></td>
                            <td>{{ $gallery->created_at->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Diperbarui:</strong></td>
                            <td>{{ $gallery->updated_at->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @auth('admin')
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-cogs me-2"></i>Aksi Admin
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('gallery.edit', $gallery) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-1"></i>Edit Gallery
                            </a>
                            <form action="{{ route('gallery.destroy', $gallery) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus gallery ini?')">
                                    <i class="fas fa-trash me-1"></i>Hapus Gallery
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</div>

@section('scripts')
<script>
    const isAdmin = @json(auth('admin')->check());
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', function() {
            const galleryId = this.dataset.galleryId;
            const likeCount = this.querySelector('.like-count');
            const heartIcon = this.querySelector('i');
            
            fetch(`/gallery/${galleryId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                likeCount.textContent = data.likesCount;
                
                if (data.liked) {
                    this.classList.remove('btn-outline-danger');
                    this.classList.add('btn-danger');
                    heartIcon.classList.add('fas');
                    heartIcon.classList.remove('far');
                } else {
                    this.classList.remove('btn-danger');
                    this.classList.add('btn-outline-danger');
                    heartIcon.classList.remove('fas');
                    heartIcon.classList.add('far');
                }
                
                showToast(data.message, 'success');
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat menyukai gallery', 'error');
            });
        });
    });

    document.querySelectorAll('.share-btn').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.dataset.url;
            const title = this.dataset.title;
            
            if (navigator.share) {
                navigator.share({ title, url });
            } else {
                copyToClipboard(url);
            }
        });
    });

    document.querySelectorAll('.copy-link-btn').forEach(button => {
        button.addEventListener('click', function() {
            copyToClipboard(this.dataset.url);
        });
    });

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            showToast('Link berhasil disalin!', 'success');
        }, function(err) {
            console.error('Could not copy text: ', err);
            showToast('Gagal menyalin link', 'error');
        });
    }

    function showToast(message, type = 'info') {
        const toastContainer = document.getElementById('toast-container') || createToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }

    document.addEventListener('click', function(event) {
        if (event.target.closest('.reply-toggle')) {
            const button = event.target.closest('.reply-toggle');
            const commentId = button.dataset.commentId;
            const replyForm = document.getElementById(`reply-form-${commentId}`);

            if (replyForm.style.display === 'none') {
                replyForm.style.display = 'block';
                button.innerHTML = '<i class="fas fa-times me-2"></i>Batal';
            } else {
                replyForm.style.display = 'none';
                button.innerHTML = `<i class="fas fa-reply me-2"></i>Balas (${button.dataset.replyCount || 0})`;
            }
        }
    });

    const commentForm = document.getElementById('comment-form');
    const commentsList = document.getElementById('comments-list');

    commentForm.addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(commentForm);

        fetch(commentForm.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(data => {
            showToast(data.message, 'success');
            commentForm.reset();
            appendComment(data);
        })
        .catch(error => {
            console.error(error);
            showToast('Gagal mengirim komentar', 'error');
        });
    });

    function escapeHtml(text) {
        return text.replace(/[&<>"']/g, function(m) {
            return ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[m];
        });
    }

    function appendComment(payload) {
        const comment = payload.comment;
        const commentThread = document.createElement('div');
        commentThread.className = 'comment-thread';
        commentThread.dataset.commentId = comment.id;
        commentThread.innerHTML = `
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <span class="comment-author">${escapeHtml(comment.name)}</span>
                    <div class="comment-time">Baru saja</div>
                </div>
                ${isAdmin ? `
                    <div class="btn-group btn-group-sm">
                        <form action="${payload.delete_url}" method="POST" class="d-inline">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                ` : ''}
            </div>
            <p class="mt-3 mb-3">${escapeHtml(comment.comment)}</p>
            <div class="comment-actions mt-2 d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary reply-toggle" data-comment-id="${comment.id}" data-reply-count="0">
                    <i class="fas fa-reply me-2"></i>Balas (0)
                </button>
            </div>
            <div class="reply-form mt-3" id="reply-form-${comment.id}" style="display: none;">
                <form class="reply-form-inner" data-action="${payload.reply_store_url}" data-comment-id="${comment.id}">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control form-control-sm mb-2" placeholder="Nama Anda" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Email Anda" required>
                        </div>
                    </div>
                    <textarea class="form-control form-control-sm mb-2" name="reply" rows="2" placeholder="Tulis balasan Anda..." required></textarea>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-paper-plane me-1"></i>Kirim Balasan
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm reply-cancel" data-comment-id="${comment.id}">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
            <div class="replies mt-3 ms-4" data-reply-list="${comment.id}"></div>
        `;

        if (commentsList.querySelector('.empty-state')) {
            commentsList.innerHTML = '';
        }

        commentsList.prepend(commentThread);
    }

    function appendReply(commentId, payload) {
        const repliesContainer = commentsList.querySelector(`[data-reply-list="${commentId}"]`);
        if (!repliesContainer) return;

        const reply = payload.reply;
        const replyItem = document.createElement('div');
        replyItem.className = 'reply-item mb-2';
        replyItem.dataset.replyId = reply.id;
        replyItem.innerHTML = `
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <strong class="small">${escapeHtml(reply.name)}</strong>
                    <div class="comment-time">Baru saja</div>
                </div>
                ${isAdmin ? `
                    <form action="${payload.delete_url}" method="POST" class="d-inline">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                ` : ''}
            </div>
            <p class="small mt-2 mb-0">${escapeHtml(reply.reply)}</p>
        `;

        repliesContainer.appendChild(replyItem);
    }

    document.addEventListener('submit', function(event) {
        if (event.target.classList.contains('reply-form-inner')) {
            event.preventDefault();
            const form = event.target;
            const commentId = form.dataset.commentId;
            const formData = new FormData(form);

            if (!formData.has('_token')) {
                formData.append('_token', csrfToken);
            }

            fetch(form.dataset.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData,
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => Promise.reject(err));
                }
                return response.json();
            })
            .then(data => {
                showToast(data.message, 'success');
                form.reset();
                const replyFormWrapper = document.getElementById(`reply-form-${commentId}`);
                replyFormWrapper.style.display = 'none';

                appendReply(commentId, data);

                const toggleButton = document.querySelector(`.reply-toggle[data-comment-id="${commentId}"]`);
                if (toggleButton) {
                    const currentCount = parseInt(toggleButton.dataset.replyCount || '0', 10) + 1;
                    toggleButton.dataset.replyCount = currentCount;
                    toggleButton.innerHTML = `<i class="fas fa-reply me-2"></i>Balas (${currentCount})`;
                }
            })
            .catch(error => {
                console.error(error);
                showToast('Gagal mengirim balasan', 'error');
            });
        }
    });

    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('reply-cancel')) {
            const commentId = event.target.dataset.commentId;
            const replyForm = document.getElementById(`reply-form-${commentId}`);
            const replyToggle = document.querySelector(`.reply-toggle[data-comment-id="${commentId}"]`);

            replyForm.style.display = 'none';
            if (replyToggle) {
                const currentCount = replyToggle.dataset.replyCount || replyToggle.textContent.match(/\d+/)?.[0] || 0;
                replyToggle.innerHTML = `<i class="fas fa-reply me-2"></i>Balas (${currentCount})`;
            }
        }
    });
</script>
@endsection
@endsection
