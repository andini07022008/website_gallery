@extends('layouts.app')

@section('title', 'Dashboard Admin - Sekolah Cahaya Rancamaya')

@section('content')
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin
        </h1>
        <div>
            <span class="badge bg-success me-2">
                <i class="fas fa-user me-1"></i>{{ Auth::guard('admin')->user()->name }}
            </span>
            <a href="{{ route('admin.logout') }}" class="btn btn-danger" 
               onclick="return confirm('Apakah Anda yakin ingin logout?')">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-images fa-3x text-primary mb-3"></i>
                    <h3 class="card-title">{{ $galleries->total() }}</h3>
                    <p class="card-text">Total Gallery</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h3 class="card-title">{{ \App\Models\Gallery::where('is_featured', true)->count() }}</h3>
                    <p class="card-text">Featured Gallery</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-calendar fa-3x text-success mb-3"></i>
                    <h3 class="card-title">{{ \App\Models\Gallery::whereDate('created_at', today())->count() }}</h3>
                    <p class="card-text">Gallery Hari Ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-eye fa-3x text-info mb-3"></i>
                    <h3 class="card-title">{{ \App\Models\Gallery::count() }}</h3>
                    <p class="card-text">Total Views</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-comments fa-3x text-warning mb-3"></i>
                    <h3 class="card-title">{{ \App\Models\Comment::where('is_approved', false)->count() }}</h3>
                    <p class="card-text">Komentar Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-reply fa-3x text-info mb-3"></i>
                    <h3 class="card-title">{{ \App\Models\Reply::where('is_approved', false)->count() }}</h3>
                    <p class="card-text">Balasan Pending</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('gallery.create') }}" class="btn btn-primary w-100">
                                <i class="fas fa-plus me-2"></i>Tambah Gallery
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('gallery.index') }}" class="btn btn-info w-100">
                                <i class="fas fa-list me-2"></i>Lihat Semua Gallery
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.comments.index') }}" class="btn btn-warning w-100">
                                <i class="fas fa-comments me-2"></i>Kelola Komentar
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('home') }}" class="btn btn-success w-100" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>Lihat Website
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.logout') }}" class="btn btn-danger w-100" 
                               onclick="return confirm('Apakah Anda yakin ingin logout?')">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Galleries -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Gallery Terbaru
                    </h5>
                    <a href="{{ route('gallery.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @if($galleries->count() > 0)
                        <div class="row g-3">
                            @foreach($galleries->take(6) as $gallery)
                                <div class="col-md-4 col-lg-2">
                                    <div class="card h-100">
                                        <img src="{{ Storage::url($gallery->image_path) }}" 
                                             class="card-img-top" 
                                             style="height: 150px; object-fit: cover;" 
                                             alt="{{ $gallery->title }}">
                                        <div class="card-body p-2">
                                            <h6 class="card-title">{{ Str::limit($gallery->title, 20) }}</h6>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-tag me-1"></i>{{ $gallery->category }}
                                                </small>
                                                @if($gallery->is_featured)
                                                    <span class="badge bg-warning">Featured</span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <div class="btn-group w-100" role="group">
                                                    <a href="{{ route('gallery.show', $gallery) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('gallery.edit', $gallery) }}" 
                                                       class="btn btn-sm btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('gallery.destroy', $gallery) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-danger" 
                                                                onclick="return confirm('Hapus gallery ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-images fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada gallery</h5>
                            <p class="text-muted">Mulai dengan menambahkan gallery pertama Anda.</p>
                            <a href="{{ route('gallery.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Gallery Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
