<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Prestasi</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Prestasi Siswa</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Pencapaian membanggakan dari peserta didik SD Negeri 2 Sekuro</p>
        </div>
    </div>

    <div class="px-6 pb-16 mx-auto max-w-7xl py-14">
        @if($prestasis->isEmpty())
            <div class="text-center rounded-2xl p-14" style="background:white;">
                <i class="mb-5 text-6xl fas fa-trophy" style="color:rgba(14,165,233,0.15);"></i>
                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:17px;font-weight:700;color:#64748B;">Belum ada prestasi yang dipublikasikan</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach($prestasis as $prestasi)
                    @php $award = getAwardIcon($prestasi->category); @endphp
                    <div class="flex flex-col h-full card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">

                        {{-- Icon area --}}
                        <div class="flex items-center justify-center py-8 mb-4 rounded-xl" style="background:#E0F2FE;">
                            <div class="flex items-center justify-center w-16 h-16 transition-transform duration-300 rounded-xl group-hover:scale-110"
                                 style="background:linear-gradient(135deg,#0369A1,#0EA5E9);box-shadow:0 6px 20px rgba(14,165,233,0.3);">
                                <i class="{{ $award['icon'] }} text-white text-2xl"></i>
                            </div>
                        </div>

                        <div class="flex flex-col flex-1">
                            <h3 class="mb-2 line-clamp-2"
                                style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;color:#0C4A6E;">
                                {{ $prestasi->title }}
                            </h3>
                            @if($prestasi->category)
                                <span class="mb-3 text-xs font-bold tracking-wide uppercase"
                                      style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                                    {{ $prestasi->category }}
                                </span>
                            @endif
                            <p class="flex-1 mb-4 text-sm line-clamp-3"
                               style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.75;">
                                {{ $prestasi->description }}
                            </p>
                            @if($prestasi->achievement_date)
                                <div class="flex items-center gap-2 mb-3 text-xs"
                                     style="color:#94A3B8;font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;">
                                    <i class="fas fa-calendar" style="color:#0EA5E9;"></i>
                                    {{ $prestasi->achievement_date->format('d M Y') }}
                                </div>
                            @endif
                            <div class="pt-3 mt-auto border-t border-slate-100">
                                <a href="{{ route('prestasi.detail', $prestasi->slug) }}"
                                   class="inline-flex items-center gap-2 text-sm font-bold transition-all hover:gap-3"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                                    Selengkapnya <i class="text-xs fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $prestasis->links() }}
            </div>
        @endif
    </div>
</div>