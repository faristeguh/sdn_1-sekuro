<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-6xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Peraturan Sekolah</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Peraturan Sekolah</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Tata tertib untuk menciptakan lingkungan belajar yang tertib, aman, dan kondusif</p>
        </div>
    </div>

    <div class="max-w-6xl px-6 mx-auto space-y-12 py-14">

        {{-- Intro --}}
        <div class="flex flex-col items-start gap-5 p-6 card sm:flex-row sm:items-center reveal">
            <div class="flex items-center justify-center w-14 h-14 rounded-xl shrink-0"
                 style="background:linear-gradient(135deg,#0369A1,#0EA5E9);box-shadow:0 6px 16px rgba(14,165,233,0.3);">
                <i class="text-xl text-white fas fa-gavel"></i>
            </div>
            <div>
                <div class="mb-1 eyebrow">Tata Tertib Sekolah</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.1rem;font-weight:800;color:#0C4A6E;" class="mb-1">
                    Peraturan SD Negeri 2 Sekuro
                </h2>
                <p class="text-sm" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.75;">
                    Peraturan ini berlaku bagi seluruh warga sekolah. Kepatuhan merupakan wujud tanggung jawab
                    sebagai bagian dari <strong style="color:#0369A1;">Profil Pelajar Pancasila</strong>.
                </p>
            </div>
        </div>

        {{-- Grid Peraturan --}}
        @php
            $sections = [
                ['icon' => 'fa-clock',
                 'label' => 'Kehadiran & Waktu',
                 'subtitle' => 'Ketepatan waktu dan kehadiran',
                 'items' => [
                     'Siswa wajib hadir paling lambat pukul 07.00 WIB.',
                     'Terlambat lebih dari 15 menit wajib melapor ke guru piket.',
                     'Ketidakhadiran harus disertai surat keterangan orang tua atau dokter.',
                     'Siswa wajib mengikuti KBM hingga jam pelajaran berakhir.',
                 ]],
                ['icon' => 'fa-tshirt',
                 'label' => 'Pakaian & Penampilan',
                 'subtitle' => 'Seragam dan kerapian',
                 'items' => [
                     'Senin–Selasa: seragam putih-merah lengkap.',
                     'Rabu–Kamis: batik identitas sekolah.',
                     'Jumat: seragam pramuka atau pakaian olahraga.',
                     'Pakaian harus bersih, rapi, dan dimasukkan.',
                     'Rambut putra pendek, rapi, tidak diwarnai.',
                 ]],
                ['icon' => 'fa-users',
                 'label' => 'Perilaku & Etika',
                 'subtitle' => 'Sikap dan tata krama',
                 'items' => [
                     'Bersikap sopan kepada guru, staf, dan sesama siswa.',
                     'Dilarang berkata kasar, menghina, atau melakukan bullying.',
                     'Wajib menjaga kebersihan kelas dan lingkungan sekolah.',
                     'Dilarang membawa benda berbahaya ke lingkungan sekolah.',
                 ]],
                ['icon' => 'fa-mobile-alt',
                 'label' => 'Penggunaan Perangkat',
                 'subtitle' => 'HP dan gadget',
                 'items' => [
                     'Dilarang menggunakan HP selama jam pelajaran berlangsung.',
                     'Hanya diizinkan jika diminta guru untuk keperluan pembelajaran.',
                     'Sekolah tidak bertanggung jawab atas kehilangan perangkat.',
                 ]],
                ['icon' => 'fa-book-open',
                 'label' => 'Akademik & Tugas',
                 'subtitle' => 'Kewajiban belajar',
                 'items' => [
                     'Wajib mengerjakan dan mengumpulkan tugas tepat waktu.',
                     'Dilarang menyontek atau melakukan plagiarisme dalam bentuk apapun.',
                     'Wajib membawa perlengkapan belajar sesuai jadwal.',
                     'Wajib mengikuti seluruh ujian yang telah dijadwalkan.',
                 ]],
                ['icon' => 'fa-exclamation-triangle',
                 'label' => 'Sanksi & Konsekuensi',
                 'subtitle' => 'Tindakan atas pelanggaran',
                 'items' => [
                     'Ringan: teguran lisan dan pencatatan di buku pelanggaran.',
                     'Sedang: pemanggilan orang tua dan pemberian tugas tambahan.',
                     'Berat: skorsing dan pemberitahuan resmi kepada orang tua.',
                     'Kerusakan fasilitas akibat kelalaian wajib diganti.',
                 ]],
            ];
        @endphp

        <div>
            <div class="mb-10 text-center reveal">
                <div class="justify-center eyebrow">Tata Tertib</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.4rem,3vw,2rem);font-weight:800;color:#0C4A6E;">Ketentuan yang Berlaku</h2>
                <span class="title-underline"></span>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                @foreach($sections as $i => $section)
                    <div class="overflow-hidden rounded-2xl reveal delay-{{ ($i % 2 + 1) * 100 }}"
                         style="background:white;border:1px solid rgba(14,165,233,0.08);">
                        <div class="flex items-center gap-3 px-5 py-4"
                             style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                            <div class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0"
                                 style="background:rgba(255,255,255,0.15);">
                                <i class="fas {{ $section['icon'] }} text-sm text-white"></i>
                            </div>
                            <div>
                                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:800;color:white;">{{ $section['label'] }}</h3>
                                <p style="font-family:'Inter',sans-serif;font-size:11.5px;color:rgba(255,255,255,0.6);">{{ $section['subtitle'] }}</p>
                            </div>
                        </div>
                        <div class="px-5 py-4">
                            <ul class="space-y-2.5">
                                @foreach($section['items'] as $item)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-2 w-1.5 h-1.5 rounded-full shrink-0" style="background:#0EA5E9;"></span>
                                        <span class="text-sm" style="font-family:'Inter',sans-serif;color:#475569;line-height:1.75;">{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Penutup --}}
        <div class="flex flex-col items-start gap-5 rounded-2xl p-7 sm:flex-row reveal"
             style="background:linear-gradient(135deg,#0369A1,#0EA5E9);position:relative;overflow:hidden;">
            <div class="absolute inset-0"
                 style="background-image:radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);background-size:24px 24px;"></div>
            <div class="relative z-10 flex items-center justify-center w-12 h-12 rounded-xl shrink-0"
                 style="background:rgba(255,255,255,0.15);">
                <i class="text-lg text-white fas fa-heart"></i>
            </div>
            <div class="relative z-10">
                <h3 class="text-base font-bold mb-1.5 text-white" style="font-family:'Plus Jakarta Sans',sans-serif;">
                    Disiplin adalah Kunci Kesuksesan
                </h3>
                <p class="text-sm" style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.75);line-height:1.8;">
                    Peraturan sekolah bukan sekadar kewajiban, melainkan sarana membentuk karakter siswa yang
                    <span style="color:#BAE6FD;font-weight:600;">bertanggung jawab, disiplin, dan berintegritas</span>.
                </p>
            </div>
        </div>

    </div>
</div>