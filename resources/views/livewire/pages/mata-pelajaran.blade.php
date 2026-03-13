<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-6xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Mata Pelajaran</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Mata Pelajaran</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">
                Kurikulum <span style="color:#BAE6FD;font-weight:600;">Merdeka Belajar</span> sesuai standar Kemendikbud
            </p>
        </div>
    </div>

    <div class="max-w-6xl px-6 mx-auto py-14 space-y-14">

        {{-- Info Kurikulum --}}
        <div class="flex flex-col items-start gap-5 p-6 card sm:flex-row sm:items-center reveal">
            <div class="flex items-center justify-center w-14 h-14 rounded-xl shrink-0"
                 style="background:linear-gradient(135deg,#0369A1,#0EA5E9);box-shadow:0 6px 16px rgba(14,165,233,0.3);">
                <i class="text-xl text-white fas fa-graduation-cap"></i>
            </div>
            <div>
                <div class="mb-1 eyebrow">Kurikulum yang Digunakan</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.1rem;font-weight:800;color:#0C4A6E;" class="mb-1">Kurikulum Merdeka Belajar</h2>
                <p class="text-sm" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.75;">
                    SD Negeri 2 Sekuro menerapkan <strong style="color:#0369A1;">Kurikulum Merdeka</strong> dari
                    <strong style="color:#0369A1;">Kementerian Pendidikan dan Kebudayaan</strong> Republik Indonesia,
                    mengembangkan potensi siswa secara holistik.
                </p>
            </div>
        </div>

        {{-- Daftar Mata Pelajaran --}}
        <div>
            <div class="mb-10 text-center reveal">
                <div class="justify-center eyebrow">Daftar Mata Pelajaran</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.4rem,3vw,2rem);font-weight:800;color:#0C4A6E;">Mata Pelajaran SD Negeri 2 Sekuro</h2>
                <span class="title-underline"></span>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                {{-- Mapel Utama --}}
                <div class="overflow-hidden rounded-2xl reveal" style="border:1px solid rgba(14,165,233,0.1);">
                    <div class="flex items-center gap-3 px-5 py-4"
                         style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                        <i class="text-sm text-white fas fa-flag"></i>
                        <div>
                            <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:800;color:white;">Mata Pelajaran Utama</h3>
                            <p style="font-family:'Inter',sans-serif;font-size:12px;color:rgba(255,255,255,0.65);">Kurikulum Merdeka — semua kelas</p>
                        </div>
                    </div>
                    @php
                        $mapelUtama = [
                            'Pendidikan Pancasila',
                            'Bahasa Indonesia',
                            'Matematika',
                            'Ilmu Pengetahuan Alam & Sosial (IPAS)',
                            'Pendidikan Agama & Budi Pekerti',
                            'Pendidikan Jasmani & Olahraga (PJOK)',
                            'Seni Budaya dan Prakarya (SBdP)',
                        ];
                    @endphp
                    <div class="px-5 py-1 bg-white">
                        @foreach($mapelUtama as $i => $nama)
                            <div class="flex items-center gap-4 py-3 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                                <span class="w-6 text-xs font-black tabular-nums shrink-0"
                                      style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                                    {{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="w-px h-3.5 shrink-0 bg-slate-200"></span>
                                <span class="text-sm" style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;color:#334155;">{{ $nama }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-5 py-2.5 border-t border-slate-100" style="background:#F8FAFC;">
                        <p class="text-xs" style="font-family:'Plus Jakarta Sans',sans-serif;color:#94A3B8;">
                            Total <strong style="color:#0369A1;">{{ count($mapelUtama) }}</strong> mata pelajaran
                        </p>
                    </div>
                </div>

                {{-- Muatan Lokal --}}
                <div class="overflow-hidden delay-200 rounded-2xl reveal" style="border:1px solid rgba(14,165,233,0.1);">
                    <div class="flex items-center gap-3 px-5 py-4" style="background:#0369A1;">
                        <i class="text-sm text-white fas fa-map-marker-alt"></i>
                        <div>
                            <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:800;color:white;">Muatan Lokal</h3>
                            <p style="font-family:'Inter',sans-serif;font-size:12px;color:rgba(255,255,255,0.65);">Kearifan lokal & pengembangan diri</p>
                        </div>
                    </div>
                    @php
                        $mapelLokal = ['Bahasa Jawa', 'Bahasa Inggris'];
                    @endphp
                    <div class="px-5 py-4 space-y-3 bg-white">
                        @foreach($mapelLokal as $i => $nama)
                            <div class="flex items-center gap-4 p-3 rounded-xl"
                                 style="background:#F0F9FF;border:1px solid rgba(14,165,233,0.1);">
                                <div class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0"
                                     style="background:#0EA5E9;">
                                    <i class="fas {{ $i === 0 ? 'fa-language' : 'fa-globe' }} text-xs text-white"></i>
                                </div>
                                <span class="text-sm font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">{{ $nama }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-5 py-2.5 border-t border-slate-100" style="background:#F8FAFC;">
                        <p class="text-xs" style="font-family:'Plus Jakarta Sans',sans-serif;color:#94A3B8;">
                            Total <strong style="color:#0369A1;">{{ count($mapelLokal) }}</strong> mata pelajaran
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Keunggulan --}}
        <div>
            <div class="mb-10 text-center reveal">
                <div class="justify-center eyebrow">Unggulan Kami</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.4rem,3vw,2rem);font-weight:800;color:#0C4A6E;">Keunggulan Pembelajaran</h2>
                <span class="title-underline"></span>
            </div>

            @php
                $keunggulan = [
                    ['fa-heart',         'Pendidikan Berkarakter',   'Penanaman nilai Profil Pelajar Pancasila sejak dini.'],
                    ['fa-users',         'Pembelajaran Kolaboratif', 'Mendorong kerja sama dan kemampuan sosial siswa.'],
                    ['fa-lightbulb',     'Berpikir Kritis',          'Melatih kemampuan analisis dan pemecahan masalah.'],
                    ['fa-comments',      'Komunikasi Aktif',         'Buku komunikasi interaktif antara guru dan orang tua.'],
                    ['fa-paint-brush',   'Kreativitas & Seni',       'Mengembangkan bakat dan kreativitas melalui SBdP.'],
                    ['fa-running',       'Aktif & Sehat',            'Keseimbangan akademik dan kesehatan jasmani siswa.'],
                ];
            @endphp

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($keunggulan as $i => $item)
                    <div class="flex items-start gap-4 p-5 card reveal delay-{{ ($i % 3 + 1) * 100 }}">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl shrink-0"
                             style="background:#E0F2FE;">
                            <i class="fas {{ $item[0] }} text-sm" style="color:#0EA5E9;"></i>
                        </div>
                        <div>
                            <p class="mb-1 text-sm font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">{{ $item[1] }}</p>
                            <p class="text-xs" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.7;">{{ $item[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- CTA --}}
        <div class="flex flex-col items-start gap-5 rounded-2xl p-7 sm:flex-row reveal"
             style="background:linear-gradient(135deg,#0369A1,#0EA5E9);position:relative;overflow:hidden;">
            <div class="absolute top-0 right-0 w-40 h-40 rounded-full opacity-10"
                 style="background:white;transform:translate(30%,-30%);"></div>
            <div class="flex items-center justify-center w-12 h-12 rounded-xl shrink-0"
                 style="background:rgba(255,255,255,0.15);">
                <i class="text-lg text-white fas fa-users"></i>
            </div>
            <div class="relative z-10 flex-1">
                <h3 class="font-bold text-base mb-1.5 text-white" style="font-family:'Plus Jakarta Sans',sans-serif;">
                    Tertarik Mendaftarkan Putra/Putri Anda?
                </h3>
                <p class="text-sm" style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.75);line-height:1.75;">
                    SD Negeri 2 Sekuro membuka pendaftaran peserta didik baru setiap tahun ajaran.
                </p>
            </div>
            <a href="{{ route('ppdb') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-bold text-sm shrink-0 transition-all hover:-translate-y-0.5"
               style="background:white;color:#0369A1;font-family:'Plus Jakarta Sans',sans-serif;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                <i class="fas fa-graduation-cap"></i> Daftar Sekarang
            </a>
        </div>

    </div>
</div>