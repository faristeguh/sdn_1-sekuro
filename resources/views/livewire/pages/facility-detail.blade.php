<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-4xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('facilities') }}">Fasilitas</a>
                <i class="fas fa-chevron-right"></i>
                <span>{{ $facility->name }}</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:white;margin:0;">{{ $facility->name }}</h1>
        </div>
    </div>

    <div class="max-w-4xl px-6 py-12 mx-auto">

        {{-- Main Image --}}
        <div class="mb-8 overflow-hidden shadow-lg rounded-2xl reveal" style="height:360px;">
            @if($facility->image)
                <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="object-cover w-full h-full">
            @else
                <div class="flex items-center justify-center w-full h-full" style="background:linear-gradient(135deg,#E0F2FE,#F0F9FF);">
                    <i class="{{ $facility->icon ?? 'fas fa-building' }} text-6xl" style="color:rgba(14,165,233,0.2);"></i>
                </div>
            @endif
        </div>

        {{-- Description --}}
        <div class="mb-6 card p-7 reveal">
            <div style="font-family:'Inter',sans-serif;font-size:15px;color:#475569;line-height:2;">{!! nl2br($facility->description) !!}</div>
        </div>

        {{-- Info card --}}
        <div class="mb-10 card p-7 reveal">
            <h3 class="mb-5" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1rem;font-weight:800;color:#0C4A6E;">Informasi Fasilitas</h3>
            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest mb-1.5" style="font-family:'Plus Jakarta Sans',sans-serif;color:#94A3B8;">Nama Fasilitas</p>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#0C4A6E;">{{ $facility->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest mb-1.5" style="font-family:'Plus Jakarta Sans',sans-serif;color:#94A3B8;">Status</p>
                    @php
                        $statusMap = [
                            'tersedia'  => ['background:#22C55E;color:white;',  'Tersedia'],
                            'perbaikan' => ['background:#F59E0B;color:white;',  'Perbaikan'],
                            'belum_ada' => ['background:#EF4444;color:white;',  'Belum Ada'],
                            'akan_ada'  => ['background:#0EA5E9;color:white;',  'Akan Ada'],
                        ];
                        $st = $statusMap[$facility->kondisi] ?? ['background:#64748B;color:white;', '-'];
                    @endphp
                    <span class="text-xs font-bold px-3 py-1.5 rounded-full" style="{{ $st[0] }}font-family:'Plus Jakarta Sans',sans-serif;">{{ $st[1] }}</span>
                </div>
            </div>
        </div>

        {{-- Other Facilities --}}
        @if($otherFacilities->count() > 0)
            <div class="mb-10">
                <h3 class="mb-6 reveal" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.2rem;font-weight:800;color:#0C4A6E;">Fasilitas Lainnya</h3>
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($otherFacilities as $other)
                        <a href="{{ route('facility.detail', $other->slug) }}" class="block facility-card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                            <div class="relative overflow-hidden" style="height:150px;">
                                @if($other->image)
                                    <img src="{{ asset('storage/' . $other->image) }}" alt="{{ $other->name }}" class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex items-center justify-center w-full h-full" style="background:linear-gradient(135deg,#E0F2FE,#F0F9FF);">
                                        <i class="{{ $other->icon ?? 'fas fa-building' }} text-3xl" style="color:rgba(14,165,233,0.3);"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h4 class="font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:#0C4A6E;">{{ $other->name }}</h4>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <a href="{{ route('facilities') }}" class="inline-flex items-center gap-2 text-sm font-bold transition-all hover:-translate-x-1" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
            <i class="text-xs fas fa-arrow-left"></i> Kembali ke Fasilitas
        </a>
    </div>
</div>