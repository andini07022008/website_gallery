@extends('layouts.app')

@section('title', 'Home - Cahaya Rancamaya Islamic Boarding School')

@section('content')
<!-- Hero Section -->
<section class="hero-section" style="background-image: url('{{ asset('images/home-background.png') }}');">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="hero-title">Gallery Sekolah</h1>
                <p class="hero-subtitle">Cahaya Rancamaya Islamic Boarding School - Dokumentasi Momen Berharga</p>
                <a href="{{ route('gallery.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-images me-2"></i>Lihat Gallery
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Kenapa Memilih Cahaya Rancamaya Islamic Boarding School?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Pendidikan Berkualitas</h5>
                        <p class="card-text">Sistem pembelajaran yang modern dan efektif untuk masa depan yang cerah.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Komunitas Hangat</h5>
                        <p class="card-text">Lingkungan yang mendukung dan penuh kasih sayang untuk setiap siswa.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Prestasi Terbaik</h5>
                        <p class="card-text">Mencetak generasi unggul dengan prestasi akademik dan non-akademik.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title">Gallery Terbaru</h2>
        <div class="row g-4">
            @if($featuredGalleries->count() > 0)
                @foreach($featuredGalleries as $gallery)
                    <div class="col-md-4 col-lg-2">
                        <a href="{{ route('gallery.show', $gallery) }}" class="text-decoration-none">
                            <div class="card h-100 gallery-card">
                                <img src="{{ Storage::url($gallery->image_path) }}" class="gallery-img" alt="{{ $gallery->title }}">
                                <div class="card-body p-2">
                                    <h6 class="card-title text-dark">{{ $gallery->title }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>{{ $gallery->created_at->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @else
                @for($i = 0; $i < 6; $i++)
                    <div class="col-md-4 col-lg-2">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/300x200?text=Gallery+{{ $i+1 }}" class="gallery-img" alt="Gallery {{ $i+1 }}">
                            <div class="card-body p-2">
                                <h6 class="card-title">Gallery {{ $i+1 }}</h6>
                                <small class="text-muted">Coming Soon</small>
                            </div>
                        </div>
                    </div>
                @endfor
            @endif
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('gallery.index') }}" class="btn btn-primary">
                <i class="fas fa-images me-2"></i>Lihat Semua Gallery
            </a>
        </div>
    </div>
</section>
@endsection