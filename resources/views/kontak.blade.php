@extends('layouts.app')

@section('title', 'Kontak - Cahaya Rancamaya Islamic Boarding School')

@section('content')
<div class="main-content">
    <h1 class="section-title">
        <i class="fas fa-phone me-2"></i>Kontak Kami
    </h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i>Informasi Kontak
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-school me-2 text-primary"></i>Alamat Sekolah</h6>
                            <p>
                                Jl. Rancamaya No. 123<br>
                                Kelurahan Rancamaya<br>
                                Kecamatan Bogor Selatan<br>
                                Kota Bogor, Jawa Barat 16139
                            </p>
                            
                            <h6 class="mt-4"><i class="fas fa-phone me-2 text-success"></i>Telepon</h6>
                            <p>
                                <strong>Kantor:</strong> (0251) 123-4567<br>
                                <strong>Fax:</strong> (0251) 123-4568<br>
                                <strong>WhatsApp:</strong> +62 812-3456-7890
                            </p>
                        </div>
                        
                        <div class="col-md-6">
                            <h6><i class="fas fa-envelope me-2 text-info"></i>Email</h6>
                            <p>
                                <strong>Info Umum:</strong> info@cahayarancamaya.sch.id<br>
                                <strong>Pendaftaran:</strong> pendaftaran@cahayarancamaya.sch.id<br>
                                <strong>Kepala Sekolah:</strong> kepala@cahayarancamaya.sch.id
                            </p>
                            
                            <h6 class="mt-4"><i class="fas fa-clock me-2 text-warning"></i>Jam Operasional</h6>
                            <p>
                                <strong>Senin - Jumat:</strong> 07:00 - 16:00 WIB<br>
                                <strong>Sabtu:</strong> 07:00 - 12:00 WIB<br>
                                <strong>Minggu:</strong> Tutup
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-comments me-2"></i>Kirim Pesan
                    </h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">No. Telepon</label>
                                    <input type="tel" class="form-control" id="telepon">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="subjek" class="form-label">Subjek</label>
                                    <select class="form-select" id="subjek">
                                        <option value="">Pilih Subjek</option>
                                        <option value="pendaftaran">Pendaftaran Siswa Baru</option>
                                        <option value="informasi">Informasi Umum</option>
                                        <option value="keluhan">Keluhan</option>
                                        <option value="saran">Saran</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control" id="pesan" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-map me-2"></i>Lokasi Sekolah
                    </h5>
                </div>
                <div class="card-body">
                    <div class="map-placeholder bg-light p-4 text-center rounded">
                        <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Peta Lokasi Sekolah</p>
                        <small class="text-muted">Google Maps akan ditampilkan di sini</small>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-share-alt me-2"></i>Sosial Media
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-primary">
                            <i class="fab fa-facebook me-2"></i>Facebook
                        </a>
                        <a href="#" class="btn btn-info">
                            <i class="fab fa-twitter me-2"></i>Twitter
                        </a>
                        <a href="#" class="btn btn-danger">
                            <i class="fab fa-youtube me-2"></i>YouTube
                        </a>
                        <a href="#" class="btn btn-success">
                            <i class="fab fa-whatsapp me-2"></i>WhatsApp
                        </a>
                        <a href="#" class="btn btn-dark">
                            <i class="fab fa-instagram me-2"></i>Instagram
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-question-circle me-2"></i>FAQ
                    </h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Kapan pendaftaran dibuka?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Pendaftaran siswa baru dibuka setiap tahun mulai bulan Desember.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Apa saja persyaratan pendaftaran?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Persyaratan meliputi: fotokopi akta kelahiran, KK, foto, dan mengikuti tes masuk.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Bagaimana sistem pembelajaran?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Kami menggunakan kurikulum nasional dengan pendekatan pembelajaran yang aktif dan kreatif.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
