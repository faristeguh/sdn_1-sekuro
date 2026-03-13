<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeacherSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Teacher::truncate();

        $teachers = [
            [
                'name' => 'Nikmah Faizun, S.Pd.',
                'subject' => 'Kepala Sekolah',
                'email' => 'nikmah.faizun@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Bahtiyar Idi Siswanto, S.Pd.',
                'subject' => 'Wakil Kepala Sekolah',
                'email' => 'bahtiyar.idi@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Siti Hidayatun N, S.Pd.',
                'subject' => 'Sekretaris',
                'email' => 'siti.hidayatun@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Noni Anifa, S.Pd.',
                'subject' => 'Bendahara',
                'email' => 'noni.anifa@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Liyasa Fiyana, S.Pd.',
                'subject' => 'Guru Matematika',
                'email' => 'liyasa.fiyana@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Nurul Mustamiah, S.Pd.',
                'subject' => 'Guru Bahasa Indonesia',
                'email' => 'nurul.mustamiah@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Siti Alimah, S.Pd.',
                'subject' => 'Guru Pendidikan Agama Islam',
                'email' => 'siti.alimah@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Ahmad Veriyanto, S.Pd.',
                'subject' => 'Guru Pendidikan Jasmani',
                'email' => 'ahmad.veriyanto@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Didik Darmaji, S.Pd.',
                'subject' => 'Operator Sekolah',
                'email' => 'didik.darmaji@sdbangsri.sch.id',
                'phone' => '',
            ],
            [
                'name' => 'Rubani',
                'subject' => 'Penjaga Sekolah',
                'email' => 'rubani@sdbangsri.sch.id',
                'phone' => '',
            ],
        ];

        foreach ($teachers as $data) {
            Teacher::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'email' => $data['email'],
                'phone' => $data['phone'],
                'subject' => $data['subject'],
                'image' => null,
            ]);
        }
    }
}
