<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Berita</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Berita & Pengumuman</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Informasi terkini kegiatan dan pengumuman SD Negeri 2 Sekuro</p>
        </div>
    </div>

    <section class="py-14">
        <div class="px-6 mx-auto max-w-7xl">

            {{-- Search --}}
            <div class="max-w-lg mb-12 reveal">
                <div class="relative">
                    <i class="absolute text-sm -translate-y-1/2 fas fa-search left-4 top-1/2" style="color:#94A3B8;"></i>
                    <input type="text"
                           wire:model.live="search"
                           placeholder="Cari berita atau pengumuman..."
                           class="w-full pl-11 pr-5 py-3.5 rounded-xl outline-none transition-all"
                           style="background:white;border:1.5px solid rgba(14,165,233,0.15);font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;color:#334155;"
                           onfocus="this.style.borderColor='#0EA5E9';"
                           onblur="this.style.borderColor='rgba(14,165,233,0.15)';">
                </div>
            </div>

            {{-- News Grid --}}
            <div class="grid gap-6 mb-12 md:grid-cols-2 lg:grid-cols-3" wire:loading.class="transition-opacity opacity-50">
                @forelse($news as $item)
                    <div class="flex flex-col h-full news-card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                        <div class="relative h-48 overflow-hidden">
                            @if($item->featured_image)
                                <img src="{{ asset('storage/' . $item->featured_image) }}"
                                     alt="{{ $item->title }}"
                                     loading="lazy"
                                     class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="flex items-center justify-center w-full h-full text-4xl font-black text-white"
                                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                                    {{ strtoupper(substr($item->title, 0, 1)) }}
                                </div>
                            @endif
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full" style="background:rgba(14,165,233,0.9);color:white;font-family:'Plus Jakarta Sans',sans-serif;">
                                    {{ $item->published_at?->format('d M Y') ?? 'Terbaru' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col flex-1 p-5">
                            <h3 class="mb-3 line-clamp-2"
                                style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;color:#0C4A6E;line-height:1.5;">
                                {{ $item->title }}
                            </h3>
                            <p class="flex-1 mb-4 text-sm line-clamp-3" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.75;">
                                {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 100) }}
                            </p>
                            <div class="pt-3 border-t border-slate-100">
                                <a href="{{ route('news.detail', $item->slug) }}"
                                   class="inline-flex items-center gap-2 text-sm font-bold transition-all hover:gap-3"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                                    Baca Selengkapnya <i class="text-xs fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center col-span-full rounded-2xl" style="background:white;">
                        <i class="mb-4 text-5xl fas fa-newspaper" style="color:rgba(14,165,233,0.15);"></i>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#64748B;">Tidak ada berita yang ditemukan</p>
                        <p class="mt-1 text-sm" style="color:#94A3B8;">Coba ubah kata kunci pencarian</p>
                    </div>
                @endforelse
            </div>

            <div class="flex justify-center mt-4">
                {{ $news->links() }}
            </div>
        </div>
    </section>
</div>