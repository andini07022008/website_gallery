<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Kegiatan Belajar Mengajar',
                'description' => 'Siswa-siswi sedang mengikuti pembelajaran di kelas dengan antusias.',
                'category' => 'Pembelajaran',
                'is_featured' => true,
                'image_path' => 'gallery/sample1.jpg'
            ],
            [
                'title' => 'Olahraga dan Kebugaran',
                'description' => 'Aktivitas olahraga rutin untuk menjaga kesehatan dan kebugaran siswa.',
                'category' => 'Olahraga',
                'is_featured' => true,
                'image_path' => 'gallery/sample2.jpg'
            ],
            [
                'title' => 'Kegiatan Ekstrakurikuler',
                'description' => 'Berbagai kegiatan ekstrakurikuler yang mengembangkan bakat siswa.',
                'category' => 'Ekstrakurikuler',
                'is_featured' => true,
                'image_path' => 'gallery/sample3.jpg'
            ],
            [
                'title' => 'Perpustakaan Sekolah',
                'description' => 'Ruang perpustakaan yang nyaman untuk kegiatan membaca dan belajar.',
                'category' => 'Fasilitas',
                'is_featured' => true,
                'image_path' => 'gallery/sample4.jpg'
            ],
            [
                'title' => 'Laboratorium Komputer',
                'description' => 'Fasilitas laboratorium komputer untuk pembelajaran teknologi.',
                'category' => 'Fasilitas',
                'is_featured' => true,
                'image_path' => 'gallery/sample5.jpg'
            ],
            [
                'title' => 'Kantin Sekolah',
                'description' => 'Kantin sekolah yang menyediakan makanan sehat untuk siswa.',
                'category' => 'Fasilitas',
                'is_featured' => true,
                'image_path' => 'gallery/sample6.jpg'
            ]
        ];

        foreach ($galleries as $galleryData) {
            Gallery::create($galleryData);
        }
    }
}