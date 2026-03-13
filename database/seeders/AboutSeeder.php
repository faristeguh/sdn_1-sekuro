<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $sections = [
            [
                'key'            => 'principal_greeting',
                'title'          => 'Sambutan Kepala Sekolah',
                'principal_name' => 'Nikmah Faizun, S.Pd.',
                'content'        => '<p>Assalamu\'alaikum warahmatullahi wabarakatuh.</p>
<p>Puji syukur kehadirat Allah SWT atas segala limpahan rahmat dan karunia-Nya sehingga kita masih diberikan kesempatan untuk terus berkarya dalam dunia pendidikan.</p>
<p>Atas nama keluarga besar SD Negeri 1 Sekuro, kami menyambut dengan hangat kehadiran Anda di website resmi kami. SD Negeri 1 Sekuro adalah sekolah negeri yang telah berdiri sejak 1 April 1985 dan terus berkomitmen untuk memberikan pendidikan terbaik bagi generasi penerus bangsa.</p>
<p>Dengan visi <strong>"Terwujudnya Sekolah yang Unggul dalam mutu, cerdas, kreatif, terampil, berakhlak mulia, serta bertaqwa terhadap Tuhan Yang Maha Esa"</strong>, kami senantiasa berupaya menciptakan lingkungan belajar yang aktif, kreatif, efektif, dan menyenangkan bagi seluruh peserta didik.</p>
<p>Kami bangga dengan berbagai prestasi yang telah diraih oleh siswa-siswi kami, salah satunya adalah prestasi di bidang seni budaya daerah yang telah mengharumkan nama sekolah hingga tingkat provinsi. Hal ini tidak lepas dari kerja keras siswa, dukungan orang tua, serta dedikasi seluruh tenaga pendidik SD Negeri 1 Sekuro.</p>
<p>Semoga dengan kebersamaan dan sinergi yang baik antara sekolah, orang tua, dan masyarakat, kita dapat terus mewujudkan generasi yang cerdas, berkarakter, dan berdaya saing tinggi.</p>
<p>Wassalamu\'alaikum warahmatullahi wabarakatuh.</p>',
                'image'          => null,
            ],
            [
                'key'     => 'school_profile',
                'title'   => 'Profil Sekolah',
                'content' => '<p>SD NEGERI 1 SEKURO merupakan sekolah jenjang SD berstatus Negeri yang berada di wilayah Kabupaten Jepara, Jawa Tengah, di bawah naungan Kementerian Pendidikan dan Kebudayaan.</p>
<p>SD Negeri 1 Sekuro telah berdiri sejak 1 April 1985 dengan Nomor SK Pendirian 421.2/0020/v/76/85. Sekolah ini resmi beroperasional sejak 10 Januari 2018 berdasarkan Peraturan Bupati (Perbup) Nomor 1 Tahun 2018.</p>
<p>SD Negeri 1 Sekuro telah meraih akreditasi <strong>A</strong> berdasarkan SK Akreditasi Nomor 1347/BAN-SM/SK/2021 tertanggal 8 Desember 2021, sebagai bukti nyata komitmen sekolah dalam menjaga dan meningkatkan kualitas pendidikan.</p>',
            ],
            [
                'key'     => 'school_info',
                'title'   => 'Informasi Sekolah',
                'content' => json_encode([
                    'npsn'                => '20318796',
                    'nama_sekolah'        => 'SD NEGERI 1 SEKURO',
                    'naungan'             => 'Kementerian Pendidikan dan Kebudayaan',
                    'jenjang'             => 'SD',
                    'status'             => 'Negeri',
                    'kepala_sekolah'     => 'Nikmah Faizun, S.Pd.',
                    'tanggal_berdiri'    => '1 April 1985',
                    'sk_pendirian'       => '421.2/0020/v/76/85',
                    'tanggal_operasional'=> '10 Januari 2018',
                    'sk_operasional'     => 'Perbup Nomor 1 Tahun 2018',
                    'akreditasi'         => 'A',
                    'tanggal_akreditasi' => '8 Desember 2021',
                    'sk_akreditasi'      => '1347/BAN-SM/SK/2021',
                    'alamat'             => 'Desa Sekuro RT. 08 RW. 02, Kec. Mlonggo, Kab. Jepara, Jawa Tengah',
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            ],
            [
                'key'     => 'vision',
                'title'   => 'Visi Sekolah',
                'content' => '<p>Terwujudnya Sekolah yang Unggul dalam mutu, cerdas, kreatif, terampil, berakhlak mulia, serta bertaqwa terhadap Tuhan Yang Maha Esa.</p>',
            ],
            [
                'key'     => 'mission',
                'title'   => 'Misi Sekolah',
                'content' => '<ol>
                <li>Menjalankan sistem pembelajaran yang aktif, kreatif, efektif dan menyenangkan melalui bimbingan yang terpadu sehingga memperoleh hasil akademik yang optimal.</li>
                <li>Terciptanya suasana yang kondusif dan terkendali di lingkungan sekolah maupun masyarakat.</li>
                <li>Mendorong dan membantu siswa untuk mengenal dirinya, sehingga dapat berkembang secara optimal.</li>
                <li>Meningkatkan pengalaman ajaran agama yang dianut serta memberikan pendidikan budi pekerti kepada siswa agar dapat berperilaku sesuai ajaran agama dan norma budi pekerti.</li>
                </ol>',
            ],
        ];

        foreach ($sections as $section) {
            About::updateOrCreate(
                ['key' => $section['key']],
                $section
            );
        }
    }
}