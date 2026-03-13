<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <a href="/gallery">Galeri</a>
                <i class="fas fa-chevron-right"></i>
                <span>{{ $gallery->title }}</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">{{ $gallery->title }}</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Kategori: {{ ucfirst($gallery->category) }}</p>
        </div>
    </div>

    <section class="py-14">
        <div class="px-6 mx-auto max-w-7xl">

            {{-- Menampilkan Daftar Kategori (Sesuai Opsi 2) --}}
            <div class="flex flex-wrap gap-3 mb-12 reveal">
                <span class="px-5 py-2 text-sm font-bold transition-all rounded-full"
                      style="font-family:'Plus Jakarta Sans',sans-serif;background:white;color:#475569;border:1.5px solid rgba(14,165,233,0.15);">
                    Kategori Tersedia:
                </span>
                @foreach ($categories as $cat)
                    <span class="px-5 py-2 text-sm font-bold transition-all rounded-full"
                          style="font-family:'Plus Jakarta Sans',sans-serif;{{ $gallery->category === $cat ? 'background:#0EA5E9;color:white;box-shadow:0 4px 12px rgba(14,165,233,0.3);' : 'background:white;color:#475569;border:1.5px solid rgba(14,165,233,0.15);' }}">
                        {{ ucfirst($cat) }}
                    </span>
                @endforeach
            </div>

            <h3 class="mb-6 text-xl font-bold" style="color:#0C4A6E;font-family:'Plus Jakarta Sans',sans-serif;">Galeri Lainnya di Kategori Ini</h3>

            {{-- Grid Galeri Terkait (Menggunakan $relatedGalleries, bukan $galleries) --}}
            <div class="grid gap-5 mb-12 md:grid-cols-2 lg:grid-cols-3">
                @forelse($relatedGalleries as $item)
                    <a href="{{ route('gallery.detail', $item->slug) }}" class="block gallery-item group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                        <div class="relative overflow-hidden rounded-xl" style="height:230px;">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                     class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105" loading="lazy">
                            @else
                                <div class="flex flex-col items-center justify-center w-full h-full gap-2" style="background:linear-gradient(135deg,#E0F2FE,#F0F9FF);">
                                    <i class="text-4xl fas fa-images" style="color:rgba(14,165,233,0.3);"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 flex items-end p-4 transition-opacity duration-300 opacity-0 group-hover:opacity-100"
                                 style="background:linear-gradient(to top, rgba(3,105,161,0.85), transparent);">
                                <span class="text-sm font-bold text-white line-clamp-2" style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $item->title }}</span>
                            </div>
                        </div>
                        <div class="px-1 mt-3">
                            <h3 class="mb-2 font-bold transition-colors line-clamp-1 group-hover:text-sky-600" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:#0C4A6E;">{{ $item->title }}</h3>
                            <span class="px-3 py-1 text-xs font-bold rounded-full" style="background:#E0F2FE;color:#0369A1;font-family:'Plus Jakarta Sans',sans-serif;">{{ ucfirst($item->category) }}</span>
                        </div>
                    </a>
                @empty
                    <div class="p-12 text-center col-span-full rounded-2xl" style="background:white;">
                        <i class="mb-4 text-5xl fas fa-images" style="color:rgba(14,165,233,0.15);"></i>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#64748B;">Tidak ada galeri terkait lainnya</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- CTA --}}
    <section class="relative py-16 overflow-hidden" style="background:linear-gradient(135deg,#0369A1,#075985);">
        <div class="absolute inset-0" style="background-image:radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);background-size:24px 24px;"></div>
        <div class="relative z-10 px-6 mx-auto text-center max-w-7xl reveal">
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.4rem,3vw,2rem);font-weight:800;color:white;" class="mb-3">Bergabunglah Bersama Kami</h2>
            <p class="max-w-lg mx-auto mb-7" style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.65);font-size:15px;">Jadilah bagian dari keluarga besar SD Negeri 2 Sekuro dan rasakan pengalaman belajar yang menyenangkan.</p>
            <a href="{{ route('ppdb') }}"
               class="inline-flex items-center gap-2 px-7 py-3.5 font-bold rounded-lg transition-all hover:-translate-y-1"
               style="background:white;color:#0369A1;font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;box-shadow:0 6px 20px rgba(0,0,0,0.15);">
                <i class="fas fa-graduation-cap"></i> Daftar PPDB 2026/2027
            </a>
        </div>
    </section>
</div>