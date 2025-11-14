@extends('layouts.app')

@section('title', 'Profil - Cahaya Rancamaya Islamic Boarding School')

@section('content')
<div class="main-content">
    <h1 class="section-title">
        <i class="fas fa-info-circle me-2"></i>Profil Sekolah
    </h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Cahaya Rancamaya Islamic Boarding School</h3>
                    <p class="card-text">
                        Cahaya Rancamaya Islamic Boarding School adalah institusi pendidikan yang berkomitmen untuk memberikan 
                        pendidikan berkualitas tinggi dengan pendekatan yang holistik dan modern. Kami percaya 
                        bahwa setiap anak memiliki potensi unik yang perlu dikembangkan dengan penuh kasih sayang 
                        dan dedikasi.
                    </p>
                    
                    <h5 class="mt-4">Visi</h5>
                    <p>Menjadi sekolah terdepan dalam mencetak generasi unggul yang berkarakter, berprestasi, dan berakhlak mulia.</p>
                    
                    <h5 class="mt-4">Misi</h5>
                    <ul>
                        <li>Menyelenggarakan pendidikan berkualitas dengan kurikulum yang relevan</li>
                        <li>Mengembangkan karakter dan akhlak mulia pada setiap siswa</li>
                        <li>Menciptakan lingkungan belajar yang kondusif dan menyenangkan</li>
                        <li>Mengoptimalkan potensi akademik dan non-akademik siswa</li>
                        <li>Membangun kemitraan yang baik dengan orang tua dan masyarakat</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>Fasilitas Sekolah
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Ruang Kelas Ber-AC</li>
                        <li><i class="fas fa-check text-success me-2"></i>Laboratorium Komputer</li>
                        <li><i class="fas fa-check text-success me-2"></i>Perpustakaan Digital</li>
                        <li><i class="fas fa-check text-success me-2"></i>Lapangan Olahraga</li>
                        <li><i class="fas fa-check text-success me-2"></i>Kantin Sehat</li>
                        <li><i class="fas fa-check text-success me-2"></i>Ruang UKS</li>
                        <li><i class="fas fa-check text-success me-2"></i>WiFi Gratis</li>
                        <li><i class="fas fa-check text-success me-2"></i>Parkir Luas</li>
                    </ul>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Statistik Sekolah
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary">500+</h4>
                            <small>Siswa</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">50+</h4>
                            <small>Guru</small>
                        </div>
                        <div class="col-6 mt-3">
                            <h4 class="text-warning">15</h4>
                            <small>Kelas</small>
                        </div>
                        <div class="col-6 mt-3">
                            <h4 class="text-info">10+</h4>
                            <small>Tahun</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
