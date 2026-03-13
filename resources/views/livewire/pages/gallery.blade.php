<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-6xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Galeri</span>
            </div>
            <h1
                style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">
                Galeri Foto</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Dokumentasi kegiatan
                dan momen berharga SD Negeri 2 Sekuro</p>
        </div>
    </div>

    <div class="max-w-6xl px-6 py-12 mx-auto">

        {{-- Category Filter --}}
        @if (count($categories) > 0)
            <div class="flex flex-wrap gap-2 mb-10 reveal">
                <button wire:click="$set('category', '')"
                    class="px-4 py-2 text-sm font-bold transition-all rounded-full"
                    style="font-family:'Plus Jakarta Sans',sans-serif;
                       background: {{ $category === '' ? '#0EA5E9' : 'white' }};
                       color: {{ $category === '' ? 'white' : '#64748B' }};
                       border: 1.5px solid {{ $category === '' ? '#0EA5E9' : '#E2E8F0' }};">
                    Semua
                </button>
                @foreach ($categories as $cat)
                    <button wire:click="$set('category', '{{ $cat }}')"
                        class="px-4 py-2 text-sm font-bold transition-all rounded-full"
                        style="font-family:'Plus Jakarta Sans',sans-serif;
                           background: {{ $category === $cat ? '#0EA5E9' : 'white' }};
                           color: {{ $category === $cat ? 'white' : '#64748B' }};
                           border: 1.5px solid {{ $category === $cat ? '#0EA5E9' : '#E2E8F0' }};">
                        {{ ucfirst($cat) }}
                    </button>
                @endforeach
            </div>
        @endif

        {{-- Grid --}}
        @if ($galleries->count() > 0)
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $item)
                    <a href="{{ route('gallery.detail', $item->slug) }}"
                        class="gallery-item group block reveal delay-{{ (($loop->index % 3) + 1) * 100 }}">
                        <div class="relative overflow-hidden rounded-2xl" style="height:220px;">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                    class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
                            @else
                                <div class="flex items-center justify-center w-full h-full"
                                    style="background:linear-gradient(135deg,#E0F2FE,#F0F9FF);">
                                    <i class="text-4xl fas fa-images" style="color:rgba(14,165,233,0.2);"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 transition-opacity opacity-0 group-hover:opacity-100"
                                style="background:rgba(3,105,161,0.7);">
                                <i class="text-2xl text-white fas fa-search-plus"></i>
                                <span class="px-4 text-sm font-bold text-center text-white"
                                    style="font-family:'Plus Jakarta Sans',sans-serif;">{{ $item->title }}</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="font-bold transition-colors line-clamp-1 group-hover:text-sky-600"
                                style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;color:#0C4A6E;">
                                {{ $item->title }}
                            </h3>
                            @if ($item->category)
                                <span class="inline-block mt-1 px-2.5 py-0.5 text-xs font-bold rounded-full"
                                    style="background:#E0F2FE;color:#0369A1;font-family:'Plus Jakarta Sans',sans-serif;">
                                    {{ ucfirst($item->category) }}
                                </span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $galleries->links() }}
            </div>
        @else
            <div class="py-20 text-center reveal">
                <i class="mb-4 text-5xl fas fa-images" style="color:rgba(14,165,233,0.2);"></i>
                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#94A3B8;">Belum ada foto
                    tersedia</p>
            </div>
        @endif

        {{-- CTA --}}
        <div class="flex flex-col items-start gap-5 mt-14 rounded-2xl p-7 sm:flex-row reveal"
            style="background:linear-gradient(135deg,#0369A1,#0EA5E9);position:relative;overflow:hidden;">
            <div class="absolute inset-0"
                style="background-image:radial-gradient(circle,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:24px 24px;">
            </div>
            <div class="relative z-10 flex items-center justify-center w-12 h-12 rounded-xl shrink-0"
                style="background:rgba(255,255,255,0.15);">
                <i class="text-lg text-white fas fa-camera"></i>
            </div>
            <div class="relative z-10 flex-1">
                <h3 class="text-base font-bold mb-1.5 text-white" style="font-family:'Plus Jakarta Sans',sans-serif;">
                    Abadikan Momen Bersama Kami
                </h3>
                <p class="text-sm"
                    style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.75);line-height:1.75;">
                    Setiap kegiatan di SD Negeri 2 Sekuro selalu penuh kenangan berharga.
                </p>
            </div>
            <a href="#"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-bold text-sm shrink-0 relative z-10 transition-all hover:-translate-y-0.5"
                style="background:white;color:#0369A1;font-family:'Plus Jakarta Sans',sans-serif;">
                <i class="fas fa-envelope"></i> Hubungi Kami
            </a>
        </div>

    </div>
</div>
