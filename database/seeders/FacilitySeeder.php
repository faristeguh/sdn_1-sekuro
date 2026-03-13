<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Facility::truncate();

        $facilities = [
            [
                'name'        => 'Ruang Kelas',
                'slug'        => 'ruang-kelas',
                'description' => '6 ruang kelas yang nyaman dan bersih, dilengkapi dengan papan tulis dan fasilitas belajar untuk mendukung kegiatan pembelajaran sehari-hari.',
                'icon'        => 'fas fa-door-open',
                'kondisi'     => 'tersedia',
            ],
            [
                'name'        => 'Halaman Sekolah',
                'slug'        => 'halaman-sekolah',
                'description' => 'Halaman sekolah yang luas untuk berbagai kegiatan siswa, upacara bendera, olahraga, dan aktivitas luar ruangan lainnya.',
                'icon'        => 'fas fa-tree',
                'kondisi'     => 'tersedia',
            ],
            [
                'name'        => 'Laboratorium Komputer',
                'slug'        => 'laboratorium-komputer',
                'description' => 'Laboratorium komputer dengan unit komputer berspesifikasi terkini untuk mendukung pembelajaran teknologi informasi dan komunikasi.',
                'icon'        => 'fas fa-desktop',
                'kondisi'     => 'tersedia',
            ],
            [
                'name'        => 'Fasilitas Olahraga',
                'slug'        => 'fasilitas-olahraga',
                'description' => 'Fasilitas olahraga lengkap untuk mendukung kegiatan jasmani dan ekstrakurikuler siswa agar tetap aktif dan sehat.',
                'icon'        => 'fas fa-running',
                'kondisi'     => 'tersedia',
            ],
            [
                'name'        => 'Taman Apotek Hidup',
                'slug'        => 'taman-apotek-hidup',
                'description' => 'Taman apotek hidup yang ditanami berbagai tanaman obat sebagai media pembelajaran siswa tentang tanaman herbal dan manfaatnya.',
                'icon'        => 'fas fa-leaf',
                'kondisi'     => 'tersedia',
            ],
        ];

        foreach ($facilities as $data) {
            Facility::create($data);
        }
    }
}