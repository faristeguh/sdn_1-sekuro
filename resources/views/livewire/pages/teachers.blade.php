<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Tenaga Pendidik</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Tenaga Pendidik</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Guru profesional dan berdedikasi di SD Negeri 2 Sekuro</p>
        </div>
    </div>

    <section class="py-16">
        <div class="px-6 mx-auto max-w-7xl">

            <div class="mb-12 text-center reveal">
                <div class="justify-center eyebrow">Tim Profesional</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:#0C4A6E;">Tenaga Pendidik & Pengajar</h2>
                <span class="title-underline"></span>
                <p class="max-w-xl mx-auto mt-4" style="font-family:'Inter',sans-serif;color:#64748B;font-size:15px;">
                    Guru-guru berpengalaman yang siap membimbing setiap siswa mencapai potensi terbaik mereka.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse($teachers as $teacher)
                    <div class="teacher-card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                        <div class="w-24 h-24 mx-auto mb-5 overflow-hidden transition-all duration-300 shadow-md rounded-2xl ring-4 ring-white group-hover:scale-105 group-hover:ring-sky-200">
                            @if($teacher->image)
                                <img src="{{ asset('storage/' . $teacher->image) }}"
                                     alt="{{ $teacher->name }}"
                                     class="object-cover w-full h-full">
                            @else
                                <div class="flex items-center justify-center w-full h-full"
                                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                                    <i class="text-3xl text-white fas fa-chalkboard-user opacity-80"></i>
                                </div>
                            @endif
                        </div>
                        <h3 class="mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:800;color:#0C4A6E;">{{ $teacher->name }}</h3>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:600;color:#0EA5E9;">{{ $teacher->subject }}</p>
                    </div>
                @empty
                    <div class="p-12 text-center col-span-full rounded-2xl" style="background:white;">
                        <i class="mb-4 text-5xl fas fa-user-tie" style="color:rgba(14,165,233,0.15);"></i>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#64748B;">Belum ada data guru yang ditambahkan</p>
                        <p class="mt-2 text-sm" style="color:#94A3B8;">Data sedang dalam proses pembaruan</p>
                    </div>
                @endforelse
            </div>

            <div class="flex justify-center mt-12">
                {{ $teachers->links() }}
            </div>
        </div>
    </section>
</div>