<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-6xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('prestasi.index') }}">Prestasi</a>
                <i class="fas fa-chevron-right"></i>
                <span>Detail</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.4rem,3vw,2.2rem);font-weight:800;color:white;margin:0 0 10px;line-height:1.3;">{{ $prestasi->title }}</h1>
            <div class="flex flex-wrap gap-3">
                @if($prestasi->category)
                    <span class="badge-white">{{ $prestasi->category }}</span>
                @endif
                @if($prestasi->achievement_date)
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold"
                          style="color:rgba(255,255,255,0.65);font-family:'Plus Jakarta Sans',sans-serif;">
                        <i class="fas fa-calendar" style="color:#BAE6FD;"></i>
                        {{ $prestasi->achievement_date->format('d F Y') }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="max-w-6xl px-6 py-12 mx-auto">
        <div class="grid gap-8 lg:grid-cols-3">

            {{-- Main Content --}}
            <div class="lg:col-span-2">
                @if($prestasi->image)
                    <div class="mb-8 overflow-hidden shadow-lg rounded-2xl reveal" style="max-height:400px;">
                        <img src="{{ asset('storage/' . $prestasi->image) }}"
                             alt="{{ $prestasi->title }}"
                             class="object-cover w-full h-auto">
                    </div>
                @endif

                <div class="p-8 card reveal">
                    <h2 class="mb-5" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.2rem;font-weight:800;color:#0C4A6E;">Deskripsi</h2>
                    <div style="font-family:'Inter',sans-serif;font-size:15px;color:#475569;line-height:2;white-space:pre-line;">{{ $prestasi->description }}</div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky p-6 card top-24 reveal">
                    <h3 class="mb-5" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1rem;font-weight:800;color:#0C4A6E;">Informasi Prestasi</h3>

                    @if($prestasi->category)
                        <div class="pb-4 mb-4" style="border-bottom:1px solid rgba(14,165,233,0.08);">
                            <p class="text-xs font-bold uppercase tracking-widest mb-1.5"
                               style="font-family:'Plus Jakarta Sans',sans-serif;color:#94A3B8;">Kategori</p>
                            <span class="badge-light">{{ $prestasi->category }}</span>
                        </div>
                    @endif

                    @if($prestasi->achievement_date)
                        <div class="mb-6">
                            <p class="text-xs font-bold uppercase tracking-widest mb-1.5"
                               style="font-family:'Plus Jakarta Sans',sans-serif;color:#94A3B8;">Tanggal Pencapaian</p>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#0C4A6E;font-size:14px;">
                                {{ $prestasi->achievement_date->format('d F Y') }}
                            </p>
                        </div>
                    @endif

                    <a href="{{ route('prestasi.index') }}"
                       class="flex items-center justify-center gap-2 w-full py-2.5 px-5 rounded-lg font-bold text-sm transition-all hover:-translate-y-0.5"
                       style="background:#0EA5E9;color:white;font-family:'Plus Jakarta Sans',sans-serif;box-shadow:0 4px 12px rgba(14,165,233,0.3);">
                        <i class="text-xs fas fa-list"></i> Semua Prestasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>