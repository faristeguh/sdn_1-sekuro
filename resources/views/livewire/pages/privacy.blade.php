<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-4xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Kebijakan Privasi</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0;">Kebijakan Privasi</h1>
        </div>
    </div>

    <div class="max-w-4xl px-6 py-12 mx-auto">
        <div class="p-8 card reveal">
            <div class="space-y-8">
                @php
                    $sections = [
                        ['Pengumpulan Data',
                         'Kami mengumpulkan data pribadi Anda hanya untuk keperluan yang jelas dan terbatas, seperti pendaftaran peserta didik baru dan keperluan komunikasi sekolah.'],
                        ['Penggunaan Data',
                         'Data pribadi Anda akan digunakan untuk memberikan layanan yang lebih baik, termasuk proses pendaftaran, komunikasi sekolah, dan keperluan administrasi.'],
                        ['Keamanan Data',
                         'Kami berkomitmen untuk melindungi keamanan data pribadi Anda dan tidak akan membagikan data kepada pihak ketiga tanpa persetujuan Anda.'],
                        ['Hak Anda',
                         'Anda memiliki hak untuk mengakses, mengubah, atau menghapus data pribadi Anda kapan saja dengan menghubungi pihak sekolah.'],
                        ['Hubungi Kami',
                         'Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami melalui email info@sdnegeri2sekuro.sch.id.'],
                    ];
                @endphp

                @foreach($sections as $i => $section)
                    <div class="{{ !$loop->last ? 'pb-8 border-b border-slate-100' : '' }}">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="flex items-center justify-center text-xs font-black rounded-lg w-7 h-7 shrink-0"
                                  style="background:#E0F2FE;color:#0EA5E9;font-family:'Plus Jakarta Sans',sans-serif;">
                                {{ $i + 1 }}
                            </span>
                            <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1rem;font-weight:800;color:#0C4A6E;">{{ $section[0] }}</h3>
                        </div>
                        <p style="font-family:'Inter',sans-serif;color:#475569;line-height:1.9;padding-left:40px;font-size:15px;">{{ $section[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-6 reveal">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 text-sm font-bold transition-all hover:-translate-x-1"
               style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                <i class="text-xs fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>