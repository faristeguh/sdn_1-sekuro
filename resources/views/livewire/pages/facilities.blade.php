<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Fasilitas</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Fasilitas Sekolah</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Sarana dan prasarana lengkap untuk mendukung proses belajar mengajar</p>
        </div>
    </div>

    <section class="py-14">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($facilities as $facility)
                    <a href="{{ route('facility.detail', $facility->slug) }}" class="block facility-card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                        {{-- Image --}}
                        <div class="relative overflow-hidden" style="height:210px;">
                            @if($facility->image)
                                <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}"
                                     class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="flex flex-col items-center justify-center w-full h-full gap-3" style="background:linear-gradient(135deg,#E0F2FE,#F0F9FF);">
                                    <div class="flex items-center justify-center transition-transform duration-300 w-14 h-14 rounded-xl group-hover:scale-110"
                                         style="background:rgba(14,165,233,0.1);">
                                        <i class="{{ $facility->icon ?? 'fas fa-building' }} text-2xl" style="color:#0EA5E9;"></i>
                                    </div>
                                </div>
                            @endif

                            {{-- Kondisi badge --}}
                            @if($facility->kondisi)
                                @php
                                    $kondisiMap = [
                                        'tersedia'  => ['background:#22C55E;color:white;', 'fas fa-check-circle', 'Tersedia'],
                                        'perbaikan' => ['background:#F59E0B;color:white;',  'fas fa-tools',        'Perbaikan'],
                                        'belum_ada' => ['background:#EF4444;color:white;',  'fas fa-times-circle', 'Belum Ada'],
                                        'akan_ada'  => ['background:#0EA5E9;color:white;',  'fas fa-clock',        'Akan Ada'],
                                    ];
                                    $k = $kondisiMap[$facility->kondisi] ?? ['background:#64748B;color:white;', 'fas fa-info-circle', $facility->kondisi];
                                @endphp
                                <div class="absolute top-3 right-3">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1"
                                          style="{{ $k[0] }}font-family:'Plus Jakarta Sans',sans-serif;">
                                        <i class="{{ $k[1] }} text-xs"></i> {{ $k[2] }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- Content --}}
                        <div class="p-5">
                            <div class="flex items-center gap-3 mb-3">
                                @if($facility->icon)
                                    <span class="flex items-center justify-center w-8 h-8 rounded-lg shrink-0" style="background:#E0F2FE;">
                                        <i class="{{ $facility->icon }} text-sm" style="color:#0EA5E9;"></i>
                                    </span>
                                @endif
                                <h3 class="font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;color:#0C4A6E;">{{ $facility->name }}</h3>
                            </div>
                            <p class="mb-4 text-sm line-clamp-2" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.75;">{{ Str::limit($facility->description, 100) }}</p>
                            <div class="flex items-center gap-2 text-sm font-bold transition-all group-hover:gap-3" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                                Lihat Detail <i class="text-xs fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-12 text-center col-span-full rounded-2xl" style="background:white;">
                        <i class="mb-4 text-5xl fas fa-building" style="color:rgba(14,165,233,0.15);"></i>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#64748B;">Belum ada fasilitas yang ditambahkan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="relative py-16 overflow-hidden" style="background:linear-gradient(135deg,#0369A1,#075985);">
        <div class="absolute inset-0" style="background-image:radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);background-size:24px 24px;"></div>
        <div class="relative z-10 px-6 mx-auto text-center max-w-7xl reveal">
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.4rem,3vw,2rem);font-weight:800;color:white;" class="mb-3">Kunjungi Sekolah Kami</h2>
            <p class="max-w-lg mx-auto mb-7" style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.65);font-size:15px;">Lihat langsung fasilitas dan lingkungan belajar yang nyaman di SD Negeri 2 Sekuro.</p>
            <a href="mailto:info@sdnegeri2sekuro.sch.id"
               class="inline-flex items-center gap-2 px-7 py-3.5 font-bold rounded-lg transition-all hover:-translate-y-1"
               style="background:white;color:#0369A1;font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;box-shadow:0 6px 20px rgba(0,0,0,0.15);">
                <i class="fas fa-envelope"></i> Hubungi Kami
            </a>
        </div>
    </section>
</div>