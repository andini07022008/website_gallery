@extends('layouts.app')

@section('title', 'Agenda - Cahaya Rancamaya Islamic Boarding School')

@section('content')
<div class="main-content">
    <h1 class="section-title">
        <i class="fas fa-calendar me-2"></i>Agenda Sekolah
    </h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>Agenda Bulan Ini
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Upacara Bendera</h6>
                                <p class="timeline-text">Upacara bendera rutin setiap hari Senin</p>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>Setiap Senin, 07:00 WIB
                                </small>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Pertemuan Orang Tua</h6>
                                <p class="timeline-text">Pertemuan rutin dengan orang tua siswa</p>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>25 Oktober 2025, 09:00 WIB
                                </small>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Lomba Olahraga</h6>
                                <p class="timeline-text">Lomba olahraga antar kelas</p>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>30 Oktober 2025, 08:00 WIB
                                </small>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Pameran Karya Siswa</h6>
                                <p class="timeline-text">Pameran hasil karya kreatif siswa</p>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>5 November 2025, 10:00 WIB
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Jadwal Harian
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>07:00 - 07:30</strong></td>
                            <td>Upacara/Morning Assembly</td>
                        </tr>
                        <tr>
                            <td><strong>07:30 - 09:00</strong></td>
                            <td>Pelajaran 1 & 2</td>
                        </tr>
                        <tr>
                            <td><strong>09:00 - 09:15</strong></td>
                            <td>Istirahat</td>
                        </tr>
                        <tr>
                            <td><strong>09:15 - 10:45</strong></td>
                            <td>Pelajaran 3 & 4</td>
                        </tr>
                        <tr>
                            <td><strong>10:45 - 11:00</strong></td>
                            <td>Istirahat</td>
                        </tr>
                        <tr>
                            <td><strong>11:00 - 12:30</strong></td>
                            <td>Pelajaran 5 & 6</td>
                        </tr>
                        <tr>
                            <td><strong>12:30 - 13:00</strong></td>
                            <td>Istirahat Makan</td>
                        </tr>
                        <tr>
                            <td><strong>13:00 - 14:30</strong></td>
                            <td>Pelajaran 7 & 8</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bell me-2"></i>Pengumuman
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Libur Nasional:</strong> Tanggal 1 November 2025
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Ujian Tengah Semester:</strong> 15-20 November 2025
                    </div>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Penerimaan Siswa Baru:</strong> Dibuka mulai 1 Desember 2025
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -35px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        border-left: 3px solid #007bff;
    }
    
    .timeline-title {
        margin-bottom: 5px;
        color: #333;
    }
    
    .timeline-text {
        margin-bottom: 10px;
        color: #666;
    }
</style>
@endsection
@endsection
