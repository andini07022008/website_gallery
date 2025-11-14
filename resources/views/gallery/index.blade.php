@extends('layouts.app')

@section('title', 'Gallery - Cahaya Rancamaya Islamic Boarding School')

@section('styles')
    <style>
        .gallery-page {
            background: transparent;
            padding: 0;
        }

        .gallery-page-header {
            background: #ffffff;
            border-radius: 22px;
            padding: 2rem 2.5rem;
            box-shadow: 0 20px 45px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .gallery-page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2a2a2a;
        }

        .gallery-grid {
            display: grid;
            gap: 2rem;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }

        .gallery-card {
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 55px rgba(0,0,0,0.12);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .gallery-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, #2bb3c0, #1ab6a6, #f3aa3e);
        }

        .gallery-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.18);
        }

        .gallery-card figure {
            margin: 0;
            position: relative;
        }

        .gallery-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        .gallery-card .gallery-meta {
            position: absolute;
            bottom: 16px;
            left: 16px;
            display: flex;
            gap: 0.5rem;
        }

        .gallery-card .gallery-meta span {
            background: rgba(0, 0, 0, 0.65);
            color: #fff;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .gallery-card .card-body {
            padding: 1.75rem 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .gallery-card .card-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c2c2c;
            margin-bottom: 0.5rem;
        }

        .gallery-card .card-text {
            color: #6c6c6c;
            line-height: 1.6;
        }

        .gallery-card .card-footer {
            background: #faf7f0;
            border-top: none;
            padding: 1.25rem 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gallery-card .stats {
            display: flex;
            gap: 1.5rem;
            color: #8a8a8a;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .gallery-card .stats i {
            margin-right: 0.4rem;
        }

        .admin-actions {
            display: flex;
            gap: 0.5rem;
        }

        @media (max-width: 576px) {
            .gallery-page-header {
                padding: 1.5rem;
            }

            .gallery-page-header h1 {
                font-size: 1.8rem;
            }

            .gallery-card img {
                height: 200px;
            }

            .gallery-card .card-body {
                padding: 1.5rem;
            }

            .gallery-card .stats {
                gap: 1rem;
            }
        }
    </style>
@endsection

@section('content')
<div class="main-content gallery-page">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="gallery-page-header w-100 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <div>
                <h1 class="mb-2">
                    <i class="fas fa-landmark me-2 text-secondary"></i>Gallery Sekolah
                </h1>
                <p class="text-muted mb-0">Kumpulan dokumentasi kegiatan dan prestasi Cahaya Rancamaya Islamic Boarding School.</p>
            </div>
            @auth('admin')
                <a href="{{ route('gallery.create') }}" class="btn btn-primary mt-3 mt-md-0">
                    <i class="fas fa-plus me-2"></i>Tambah Gallery
                </a>
            @endauth
        </div>
    </div>

    @if($galleries->count() > 0)
        <div class="gallery-grid">
            @foreach($galleries as $gallery)
                <div>
                    <article class="gallery-card h-100">
                        <figure>
                            <img src="{{ Storage::url($gallery->image_path) }}" alt="{{ $gallery->title }}">
                            <div class="gallery-meta">
                                <span><i class="fas fa-tag me-1"></i>{{ ucfirst($gallery->category) }}</span>
                                @if($gallery->is_featured)
                                    <span><i class="fas fa-star me-1 text-warning"></i>Featured</span>
                                @endif
                            </div>
                        </figure>

                        <div class="card-body">
                            <div>
                                <h5 class="card-title">{{ $gallery->title }}</h5>
                                @if($gallery->description)
                                    <p class="card-text">{{ Str::limit($gallery->description, 120) }}</p>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-center text-muted small">
                                <span><i class="fas fa-calendar me-1"></i>{{ $gallery->created_at->format('d M Y') }}</span>
                                <span><i class="fas fa-clock me-1"></i>{{ $gallery->created_at->format('H:i') }}</span>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="stats">
                                <span><i class="fas fa-heart text-danger"></i>{{ $gallery->likesCount() }}</span>
                                <span><i class="fas fa-comments text-primary"></i>{{ $gallery->approvedComments()->count() }}</span>
                                <span><i class="fas fa-share text-success"></i>Bagikan</span>
                            </div>
                            @auth('admin')
                                <div class="admin-actions ms-3">
                                    <a href="{{ route('gallery.edit', $gallery) }}" class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('gallery.destroy', $gallery) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus gallery ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endauth
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $galleries->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-images fa-5x text-muted mb-3"></i>
            <h3 class="text-muted">Belum ada gallery</h3>
            <p class="text-muted">
                @auth('admin')
                    Mulai dengan menambahkan gallery pertama Anda.
                @else
                    Gallery akan segera tersedia. Silakan kembali lagi nanti.
                @endauth
            </p>
            @auth('admin')
                <a href="{{ route('gallery.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Gallery Pertama
                </a>
            @endauth
        </div>
    @endif
</div>
@endsection
