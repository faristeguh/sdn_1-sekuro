<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Agenda</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Agenda Kegiatan</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">Jadwal dan kegiatan sekolah terkini</p>
        </div>
    </div>

    <div class="max-w-5xl px-6 py-12 mx-auto">

        {{-- Filter Tabs --}}
        <div class="flex flex-wrap gap-3 mb-10 reveal">
            <button wire:click="$set('filter', 'all')"
                    class="px-5 py-2 text-sm font-bold transition-all rounded-full"
                    style="font-family:'Plus Jakarta Sans',sans-serif;{{ $filter === 'all' ? 'background:#0EA5E9;color:white;box-shadow:0 4px 12px rgba(14,165,233,0.3);' : 'background:white;color:#475569;border:1.5px solid rgba(14,165,233,0.15);' }}">
                Semua
            </button>
            <button wire:click="$set('filter', 'upcoming')"
                    class="px-5 py-2 text-sm font-bold transition-all rounded-full"
                    style="font-family:'Plus Jakarta Sans',sans-serif;{{ $filter === 'upcoming' ? 'background:#0EA5E9;color:white;box-shadow:0 4px 12px rgba(14,165,233,0.3);' : 'background:white;color:#475569;border:1.5px solid rgba(14,165,233,0.15);' }}">
                <i class="mr-1 fas fa-clock"></i> Mendatang
            </button>
            <button wire:click="$set('filter', 'completed')"
                    class="px-5 py-2 text-sm font-bold transition-all rounded-full"
                    style="font-family:'Plus Jakarta Sans',sans-serif;{{ $filter === 'completed' ? 'background:#64748B;color:white;' : 'background:white;color:#475569;border:1.5px solid rgba(14,165,233,0.15);' }}">
                <i class="mr-1 fas fa-check"></i> Selesai
            </button>
        </div>

        {{-- Agenda List --}}
        <div class="pb-16 space-y-3" wire:loading.class="transition-opacity opacity-50">
            @forelse($agendas as $agenda)
                @php
                    $isUpcoming = $agenda->status === 'upcoming';
                    $showTime   = $agenda->formatted_time && $agenda->formatted_time !== '00:00';
                @endphp
                <div class="agenda-item reveal">
                    <div class="flex flex-col items-start justify-between gap-4 sm:flex-row">
                        <div class="flex-1">
                            <h3 class="mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0C4A6E;">{{ $agenda->title }}</h3>
                            <div class="flex flex-wrap gap-4 mb-3" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:600;color:#64748B;">
                                <span class="flex items-center gap-1.5">
                                    <i class="fas fa-calendar" style="color:#0EA5E9;"></i>
                                    {{ $agenda->event_date->format('d M Y') }}
                                </span>
                                @if($showTime)
                                    <span class="flex items-center gap-1.5">
                                        <i class="fas fa-clock" style="color:#0EA5E9;"></i>
                                        {{ $agenda->formatted_time }} WIB
                                    </span>
                                @endif
                                @if($agenda->location)
                                    <span class="flex items-center gap-1.5">
                                        <i class="fas fa-map-marker-alt" style="color:#0EA5E9;"></i>
                                        {{ $agenda->location }}
                                    </span>
                                @endif
                            </div>
                            @if($agenda->description)
                                <p class="text-sm" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.75;">
                                    {{ Str::limit($agenda->description, 200) }}
                                </p>
                            @endif
                        </div>
                        <span class="shrink-0 text-xs font-bold px-3 py-1.5 rounded-full whitespace-nowrap"
                              style="font-family:'Plus Jakarta Sans',sans-serif;{{ $isUpcoming ? 'background:#E0F2FE;color:#0369A1;' : 'background:#F1F5F9;color:#94A3B8;' }}">
                            {{ $isUpcoming ? 'Mendatang' : 'Selesai' }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center rounded-2xl" style="background:white;border:1px solid rgba(14,165,233,0.08);">
                    <i class="mb-4 text-4xl fas fa-calendar-times" style="color:rgba(14,165,233,0.2);"></i>
                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#64748B;">Tidak ada agenda untuk kategori ini</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $agendas->links() }}
        </div>
    </div>
</div>