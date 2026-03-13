<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-4xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <a href="{{ route('news') }}">Berita</a>
                <i class="fas fa-chevron-right"></i>
                <span>Detail</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.4rem,3vw,2.2rem);font-weight:800;color:white;margin:0;line-height:1.3;">{{ $news->title }}</h1>
        </div>
    </div>

    <div class="max-w-4xl px-6 py-12 mx-auto">

        {{-- Meta --}}
        <div class="flex flex-wrap items-center gap-3 mb-8 reveal">
            <span class="inline-flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full"
                  style="background:#E0F2FE;color:#0369A1;font-family:'Plus Jakarta Sans',sans-serif;">
                <i class="fas fa-calendar" style="color:#0EA5E9;"></i>
                {{ \Carbon\Carbon::parse($news->published_at)->format('d M Y') }}
            </span>
            <span class="inline-flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full"
                  style="background:#F1F5F9;color:#64748B;font-family:'Plus Jakarta Sans',sans-serif;">
                <i class="fas fa-clock" style="color:#94A3B8;"></i>
                {{ \Carbon\Carbon::parse($news->published_at)->format('H:i') }} WIB
            </span>
        </div>

        {{-- Featured Image --}}
        <div class="mb-8 overflow-hidden shadow-lg rounded-2xl reveal" style="height:360px;">
            @if($news->featured_image)
                <img src="{{ asset('storage/' . $news->featured_image) }}"
                     alt="{{ $news->title }}"
                     class="object-cover w-full h-full">
            @else
                <div class="flex items-center justify-center w-full h-full font-black text-white"
                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);font-size:5rem;">
                    {{ strtoupper(substr($news->title, 0, 1)) }}
                </div>
            @endif
        </div>

        {{-- Content --}}
        <div class="p-8 mb-8 card reveal">
            <div style="font-family:'Inter',sans-serif;font-size:15px;color:#475569;line-height:2.1;">
                {!! nl2br($news->content) !!}
            </div>
        </div>

        {{-- Back --}}
        <a href="{{ route('news') }}"
           class="inline-flex items-center gap-2 text-sm font-bold transition-all hover:-translate-x-1"
           style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
            <i class="text-xs fas fa-arrow-left"></i> Kembali ke Berita
        </a>
    </div>
</div>