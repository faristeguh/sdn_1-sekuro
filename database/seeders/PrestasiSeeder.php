<?php

namespace Database\Seeders;

use App\Models\Prestasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PrestasiSeeder extends Seeder
{
    public function run(): void
    {
        Prestasi::truncate();

        $prestasis = [
            [
                'title'            => 'Juara 1 Lomba Ndagel Ijen (Putra) Tingkat Kabupaten Jepara',
                'slug'             => 'juara-1-lomba-ndagel-ijen-putra-tingkat-kabupaten-jepara',
                'description'      => 'Siswa SD Negeri 1 Sekuro berhasil meraih Juara 1 Lomba Ndagel Ijen (Putra) pada Festival Tunas Bahasa Ibu (FTBI) Jenjang SD Tingkat Kabupaten Jepara Tahun 2024. Prestasi membanggakan ini mendapatkan hadiah uang pembinaan sebesar Rp. 2.000.000.',
                'category'         => 'Juara 1',
                'achievement_date' => '2024-01-01',
                'status'           => 'published',
            ],
            [
                'title'            => 'Juara 1 Ndagel Ijen Tingkat Kecamatan',
                'slug'             => 'juara-1-ndagel-ijen-tingkat-kecamatan',
                'description'      => 'Siswa SD Negeri 1 Sekuro berhasil meraih Juara 1 Lomba Ndagel Ijen Tingkat Kecamatan Tahun 2024, menunjukkan kemampuan luar biasa dalam seni budaya daerah.',
                'category'         => 'Juara 1',
                'achievement_date' => '2024-01-01',
                'status'           => 'published',
            ],
            [
                'title'            => 'Juara 1 Ndagel Ijen Tingkat Kabupaten',
                'slug'             => 'juara-1-ndagel-ijen-tingkat-kabupaten',
                'description'      => 'Siswa SD Negeri 1 Sekuro berhasil meraih Juara 1 Lomba Ndagel Ijen Tingkat Kabupaten Tahun 2024, membuktikan kemampuan terbaik dalam pelestarian seni budaya daerah.',
                'category'         => 'Juara 1',
                'achievement_date' => '2024-01-01',
                'status'           => 'published',
            ],
            [
                'title'            => 'Delegasi Ndagel Ijen Tingkat Provinsi',
                'slug'             => 'delegasi-ndagel-ijen-tingkat-provinsi',
                'description'      => 'Siswa SD Negeri 1 Sekuro terpilih sebagai Delegasi Ndagel Ijen Tingkat Provinsi Tahun 2024, mewakili Kabupaten Jepara dalam ajang seni budaya daerah di tingkat provinsi.',
                'category'         => 'Delegasi',
                'achievement_date' => '2024-01-01',
                'status'           => 'published',
            ],
        ];

        foreach ($prestasis as $item) {
            Prestasi::create($item);
        }
    }
}