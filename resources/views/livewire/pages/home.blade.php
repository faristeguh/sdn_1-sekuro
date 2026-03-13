<div style="background:#F0F9FF;min-height:100vh;">

    {{-- ============================================================
         HERO SECTION
    ============================================================ --}}
    <section class="relative overflow-hidden" style="background:linear-gradient(135deg,#0369A1 0%,#0EA5E9 100%);min-height:90vh;display:flex;align-items:center;">

        {{-- Background decorations --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute" style="top:-100px;right:-100px;width:420px;height:420px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>
            <div class="absolute" style="bottom:-80px;left:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.04);"></div>
            <div class="absolute inset-0" style="background-image:radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);background-size:32px 32px;"></div>
            <div class="absolute top-0 bottom-0 left-0 w-1" style="background:linear-gradient(to bottom,rgba(255,255,255,0.4),rgba(255,255,255,0));"></div>
        </div>

        <div class="relative z-10 w-full px-6 py-20 mx-auto max-w-7xl">
            <div class="grid items-center gap-16 lg:grid-cols-2">

                {{-- LEFT: Text --}}
                <div class="space-y-8 animate-fade-up">
                    {{-- Badge --}}
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full" style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);">
                        <i class="text-xs fas fa-award" style="color:#BAE6FD;"></i>
                        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:700;color:white;letter-spacing:0.1em;text-transform:uppercase;">Akreditasi A · NPSN 20318313</span>
                    </div>

                    <div>
                        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(2rem,5vw,3.2rem);font-weight:800;color:white;line-height:1.15;letter-spacing:-0.02em;">
                            Sekolah Dasar Negeri<br>
                            <span style="color:#BAE6FD;">1 Sekuro</span>
                        </h1>
                        <p class="mt-5" style="font-family:'Inter',sans-serif;font-size:16px;color:rgba(255,255,255,0.75);line-height:1.8;max-width:500px;">
                            Mencetak generasi penerus bangsa yang cerdas, berkarakter, dan berdaya saing. Di bawah naungan Kementerian Pendidikan dan Kebudayaan Republik Indonesia.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-1">
                        <a href="{{ route('ppdb') }}" class="btn-primary">
                            <i class="mr-2 fas fa-graduation-cap"></i> Daftar PPDB
                        </a>
                        <a href="{{ route('about') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 font-semibold transition-all border rounded-lg"
                           style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;color:white;border-color:rgba(255,255,255,0.3);">
                            Tentang Kami <i class="text-xs fas fa-arrow-right"></i>
                        </a>
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t" style="border-color:rgba(255,255,255,0.12);">
                        <div class="text-center">
                            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.8rem;font-weight:800;color:white;line-height:1;">127+</div>
                            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:600;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:0.08em;margin-top:4px;">Siswa Aktif</div>
                        </div>
                        <div class="text-center" style="border-left:1px solid rgba(255,255,255,0.1);border-right:1px solid rgba(255,255,255,0.1);">
                            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.8rem;font-weight:800;color:white;line-height:1;">12+</div>
                            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:600;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:0.08em;margin-top:4px;">Guru Profesional</div>
                        </div>
                        <div class="text-center">
                            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.8rem;font-weight:800;color:white;line-height:1;">1985+</div>
                            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:600;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:0.08em;margin-top:4px;">Tahun Berdiri</div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Image --}}
                <div class="relative flex items-center justify-center">
                    <div class="relative w-full max-w-sm mx-auto">
                        <div class="absolute inset-0 rounded-2xl" style="background:rgba(255,255,255,0.08);transform:rotate(3deg);"></div>
                        <div class="relative overflow-hidden border-2 rounded-2xl" style="border-color:rgba(255,255,255,0.2);box-shadow:0 24px 64px rgba(0,0,0,0.3);">
                            @if ($heroImage && $heroImage->image)
                                <img src="{{ asset('storage/' . $heroImage->image) }}" alt="SD Negeri 1 Sekuro"
                                     class="object-cover w-full h-auto" style="aspect-ratio:4/5;">
                            @else
                                <div class="flex flex-col items-center justify-center w-full gap-4" style="aspect-ratio:4/5;background:rgba(255,255,255,0.1);">
                                    <i class="text-white fas fa-school opacity-30" style="font-size:5rem;"></i>
                                    <span style="font-family:'Plus Jakarta Sans',sans-serif;color:rgba(255,255,255,0.4);font-weight:600;">SD Negeri 1 Sekuro</span>
                                </div>
                            @endif
                            <div class="absolute inset-0" style="background:linear-gradient(to top, rgba(3,105,161,0.5) 0%, transparent 50%);"></div>
                        </div>

                        {{-- Floating badge --}}
                        <div class="absolute px-4 py-3 bg-white shadow-xl rounded-xl -bottom-5 -right-5 animate-float" style="border:1px solid rgba(14,165,233,0.1);">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center rounded-lg w-9 h-9 shrink-0" style="background:#22C55E;">
                                    <i class="text-xs text-white fas fa-check"></i>
                                </div>
                                <div>
                                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:9px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.1em;">Status</p>
                                    <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:800;color:#0369A1;">Akreditasi A</p>
                                </div>
                            </div>
                        </div>

                        {{-- Top badge --}}
                        <div class="absolute px-3 py-1.5 rounded-lg shadow-lg -top-4 -left-4" style="background:white;transform:rotate(-3deg);">
                            <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:800;color:#0369A1;">Sejak 1 Agustus 1965</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ============================================================
         SAMBUTAN KEPALA SEKOLAH
    ============================================================ --}}
    @if ($principalGreeting?->title)
    <section class="py-20" style="background:white;">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="grid items-center gap-14 lg:grid-cols-12">

                {{-- Photo --}}
                <div class="flex justify-center lg:col-span-4 reveal-left">
                    <div class="relative">
                        <div class="absolute -inset-3 rounded-2xl" style="background:linear-gradient(135deg,#0EA5E9,#BAE6FD);opacity:0.15;transform:rotate(2deg);"></div>
                        <div class="relative overflow-hidden border-4 border-white shadow-2xl w-60 h-72 md:w-68 md:h-80 rounded-2xl">
                            @if ($principalGreeting?->image)
                                <img src="{{ asset('storage/' . $principalGreeting->image) }}"
                                     alt="{{ $principalGreeting->principal_name ?? 'Kepala Sekolah' }}"
                                     class="object-cover w-full h-full">
                            @else
                                <div class="flex items-center justify-center w-full h-full" style="background:#E0F2FE;">
                                    <i class="text-6xl fas fa-user-tie" style="color:#BAE6FD;"></i>
                                </div>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 p-4 pt-8" style="background:linear-gradient(to top, rgba(3,105,161,0.9), transparent);">
                                <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:800;color:white;margin:0;">{{ $principalGreeting?->principal_name ?? 'Kepala Sekolah' }}</p>
                                <p style="font-family:'Inter',sans-serif;font-size:11px;color:rgba(255,255,255,0.7);">Kepala SD Negeri 1 Sekuro</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="space-y-5 lg:col-span-8 reveal-right">
                    <div class="eyebrow">Sambutan Kepala Sekolah</div>
                    <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:#0C4A6E;line-height:1.3;">
                        {{ $principalGreeting?->title }}
                    </h2>
                    <div class="relative pl-5" style="border-left:3px solid #0EA5E9;">
                        <p style="font-family:'Inter',sans-serif;font-size:15px;color:#475569;line-height:1.9;">
                            {!! Str::limit(strip_tags($principalGreeting?->content ?? ''), 400) !!}
                        </p>
                    </div>
                    <a href="{{ route('about') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg font-bold text-sm transition-all hover:-translate-y-0.5"
                       style="background:#0EA5E9;color:white;font-family:'Plus Jakarta Sans',sans-serif;box-shadow:0 4px 14px rgba(14,165,233,0.3);">
                        Selengkapnya <i class="text-xs fas fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>
    @endif

    {{-- ============================================================
         TENAGA PENDIDIK
    ============================================================ --}}
    <section class="py-20" style="background:#F0F9FF;">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="text-center mb-14 reveal">
                <div class="justify-center eyebrow">Tim Pengajar</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:#0C4A6E;">Tenaga Pendidik Profesional</h2>
                <span class="title-underline"></span>
                <p class="max-w-lg mx-auto mt-4" style="font-family:'Inter',sans-serif;color:#64748B;font-size:15px;">Guru berdedikasi tinggi yang siap membimbing setiap siswa meraih potensi terbaiknya.</p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse($teachers as $teacher)
                    <div class="teacher-card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                        <div class="w-24 h-24 mx-auto mb-5 overflow-hidden transition-all duration-300 shadow-md rounded-2xl ring-4 ring-white group-hover:scale-105 group-hover:ring-sky-200">
                            @if($teacher->image)
                                <img src="{{ asset('storage/' . $teacher->image) }}" alt="{{ $teacher->name }}" class="object-cover w-full h-full">
                            @else
                                <div class="flex items-center justify-center w-full h-full" style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                                    <i class="text-3xl text-white fas fa-chalkboard-user opacity-80"></i>
                                </div>
                            @endif
                        </div>
                        <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:800;color:#0C4A6E;" class="mb-1">{{ $teacher->name ?? 'Guru' }}</h3>
                        <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:600;color:#0EA5E9;">{{ $teacher->subject ?? 'Pendidik' }}</p>
                    </div>
                @empty
                    <div class="py-10 text-center col-span-full" style="color:#94A3B8;">
                        <p>Profil guru sedang dipersiapkan</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('teachers') }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg font-bold text-sm transition-all hover:-translate-y-0.5 border-2"
                   style="font-family:'Plus Jakarta Sans',sans-serif;border-color:#0EA5E9;color:#0EA5E9;">
                    Lihat Semua Guru <i class="text-xs fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ============================================================
         BERITA TERKINI
    ============================================================ --}}
    <section class="py-20" style="background:white;">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="flex flex-col items-start justify-between gap-4 mb-12 md:flex-row md:items-end">
                <div class="reveal">
                    <div class="eyebrow">Informasi Terkini</div>
                    <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:#0C4A6E;">Berita & Pengumuman</h2>
                    <span class="title-underline" style="margin-left:0;margin-right:auto;"></span>
                </div>
                <a href="{{ route('news') }}" class="flex items-center gap-2 text-sm font-semibold transition-all hover:gap-3 reveal"
                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                    Lihat Semua <i class="text-xs fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($latestNews as $news)
                    <div class="flex flex-col h-full news-card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                        <div class="relative h-48 overflow-hidden">
                            @if ($news->featured_image)
                                <img src="{{ asset('storage/' . $news->featured_image) }}" alt="{{ $news->title }}"
                                     class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="flex items-center justify-center w-full h-full text-4xl font-black text-white"
                                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                                    {{ strtoupper(substr($news->title, 0, 1)) }}
                                </div>
                            @endif
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 text-xs font-bold rounded-full" style="background:rgba(14,165,233,0.9);color:white;font-family:'Plus Jakarta Sans',sans-serif;">
                                    {{ $news->published_at?->format('d M Y') ?? 'Terbaru' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col flex-1 p-5">
                            <h3 class="mb-3 line-clamp-2"
                                style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;color:#0C4A6E;line-height:1.5;">
                                {{ $news->title }}
                            </h3>
                            <p class="flex-1 mb-4 text-sm line-clamp-3" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.75;">
                                {{ $news->excerpt ?? Str::limit(strip_tags($news->content), 100) }}
                            </p>
                            <div class="pt-3 border-t border-slate-100">
                                <a href="{{ route('news.detail', $news->slug) }}"
                                   class="inline-flex items-center gap-2 text-sm font-bold transition-all hover:gap-3"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">
                                    Baca Selengkapnya <i class="text-xs fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center col-span-full" style="color:#94A3B8;">
                        <p>Belum ada berita terbaru</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============================================================
         PRESTASI
    ============================================================ --}}
    <section class="py-20" style="background:#F0F9FF;">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="text-center mb-14 reveal">
                <div class="justify-center eyebrow">Pencapaian Kami</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:#0C4A6E;">Prestasi SD Negeri 1 Sekuro</h2>
                <span class="title-underline"></span>
            </div>

            <div class="grid grid-cols-1 gap-5 mb-10 md:grid-cols-2 lg:grid-cols-3">
                @if ($prestasis->isEmpty())
                    <div class="py-12 text-center col-span-full" style="color:#94A3B8;">
                        <p>Belum ada prestasi yang dipublikasikan</p>
                    </div>
                @else
                    @foreach ($prestasis as $prestasi)
                        @php $award = getAwardIcon($prestasi->category); @endphp
                        <div class="flex flex-col h-full card group reveal delay-{{ ($loop->index % 3 + 1) * 100 }}">
                            <div class="flex items-center justify-center mb-4 py-7 rounded-xl" style="background:#E0F2FE;">
                                <div class="flex items-center justify-center w-16 h-16 transition-transform duration-300 rounded-xl group-hover:scale-110"
                                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);box-shadow:0 6px 20px rgba(14,165,233,0.3);">
                                    <i class="{{ $award['icon'] }} text-white text-2xl"></i>
                                </div>
                            </div>
                            <div class="flex flex-col flex-1">
                                <h3 class="mb-2 line-clamp-2" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;color:#0C4A6E;">{{ $prestasi->title }}</h3>
                                @if($prestasi->category)
                                    <span class="mb-3 text-xs font-bold tracking-wide uppercase" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">{{ $prestasi->category }}</span>
                                @endif
                                <p class="flex-1 mb-4 text-sm line-clamp-3" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.7;">{{ $prestasi->description }}</p>
                                @if($prestasi->achievement_date)
                                    <div class="flex items-center gap-2 mb-3 text-xs" style="color:#94A3B8;font-family:'Plus Jakarta Sans',sans-serif;">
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
                @endif
            </div>

            @if ($prestasis->isNotEmpty())
                <div class="text-center">
                    <a href="{{ route('prestasi.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg font-bold text-sm transition-all hover:-translate-y-0.5"
                       style="font-family:'Plus Jakarta Sans',sans-serif;background:#0EA5E9;color:white;box-shadow:0 4px 14px rgba(14,165,233,0.3);">
                        Lihat Semua Prestasi <i class="text-xs fas fa-arrow-right"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- ============================================================
         AGENDA
    ============================================================ --}}
    <section class="relative py-20 overflow-hidden" style="background:linear-gradient(135deg,#0369A1 0%,#075985 100%);">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute inset-0" style="background-image:radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);background-size:28px 28px;"></div>
            <div class="absolute top-0 right-0 rounded-full w-80 h-80" style="background:rgba(255,255,255,0.03);transform:translate(30%,-30%);"></div>
        </div>

        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="flex flex-col items-start justify-between gap-4 mb-12 md:flex-row md:items-end">
                <div class="reveal">
                    <div class="eyebrow" style="color:#BAE6FD;">
                        <span style="background:#BAE6FD;"></span>Jadwal Kegiatan
                    </div>
                    <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;color:white;">Agenda Sekolah</h2>
                </div>
                <a href="{{ route('agenda') }}" class="flex items-center gap-2 text-sm font-semibold transition-all hover:gap-3 reveal"
                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#BAE6FD;">
                    Lihat Semua <i class="text-xs fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="space-y-3">
                @forelse($agendas as $agenda)
                    @php $showTime = $agenda->formatted_time && $agenda->formatted_time !== '00:00'; @endphp
                    <div class="p-5 transition-all duration-300 rounded-xl hover:translate-x-1 reveal"
                         style="background:rgba(255,255,255,0.08);border-left:3px solid rgba(186,230,253,0.5);backdrop-filter:blur(4px);">
                        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row">
                            <div class="flex-1">
                                <h3 class="mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:white;">{{ $agenda->title }}</h3>
                                @if($agenda->description)
                                    <p class="mb-3 text-sm" style="color:rgba(255,255,255,0.55);font-family:'Inter',sans-serif;line-height:1.7;">
                                        {{ Str::limit($agenda->description, 110) }}
                                    </p>
                                @endif
                                <div class="flex flex-wrap gap-4 text-xs" style="color:rgba(255,255,255,0.5);font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;">
                                    <span class="flex items-center gap-1.5"><i class="fas fa-calendar" style="color:#BAE6FD;"></i>{{ $agenda->event_date->format('d M Y') }}</span>
                                    @if($showTime)
                                        <span class="flex items-center gap-1.5"><i class="fas fa-clock" style="color:#BAE6FD;"></i>{{ $agenda->formatted_time }} WIB</span>
                                    @endif
                                    @if($agenda->location)
                                        <span class="flex items-center gap-1.5"><i class="fas fa-map-marker-alt" style="color:#BAE6FD;"></i>{{ $agenda->location }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="shrink-0 text-xs font-bold px-3 py-1.5 rounded-full whitespace-nowrap"
                                  style="font-family:'Plus Jakarta Sans',sans-serif;{{ $agenda->status === 'upcoming' ? 'background:rgba(186,230,253,0.2);color:#BAE6FD;border:1px solid rgba(186,230,253,0.3);' : 'background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.35);' }}">
                                {{ $agenda->status === 'upcoming' ? 'Mendatang' : 'Selesai' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center rounded-xl" style="background:rgba(255,255,255,0.05);">
                        <p style="color:rgba(255,255,255,0.35);font-family:'Plus Jakarta Sans',sans-serif;">Tidak ada agenda aktif saat ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============================================================
         PPDB CTA
    ============================================================ --}}
    <section class="py-14" style="background:white;">
        <div class="px-6 mx-auto max-w-7xl">
            <div class="relative overflow-hidden rounded-2xl reveal" style="background:linear-gradient(135deg,#F0F9FF,#E0F2FE);border:1px solid rgba(14,165,233,0.15);">
                <div class="absolute top-0 right-0 w-48 h-48 rounded-full" style="background:rgba(14,165,233,0.06);transform:translate(20%,-20%);"></div>
                <div class="flex flex-col items-center justify-between gap-6 px-8 sm:flex-row py-7">
                    <div class="flex items-center gap-5">
                        <div class="flex items-center justify-center w-14 h-14 rounded-xl shrink-0" style="background:rgba(14,165,233,0.1);">
                            <i class="text-xl fas fa-graduation-cap" style="color:#0EA5E9;"></i>
                        </div>
                        <div>
                            <p style="font-family:'Plus Jakarta Sans',sans-serif;font-size:17px;font-weight:800;color:#0C4A6E;margin:0;">Penerimaan Peserta Didik Baru 2026/2027</p>
                            <p class="text-sm mt-0.5" style="font-family:'Inter',sans-serif;color:#64748B;">Daftarkan putra-putri Anda sekarang sebelum kuota penuh.</p>
                        </div>
                    </div>
                    <a href="{{ route('ppdb') }}"
                       class="shrink-0 inline-flex items-center gap-2 px-6 py-3 rounded-lg font-bold text-sm transition-all hover:-translate-y-0.5 whitespace-nowrap"
                       style="background:#0EA5E9;color:white;font-family:'Plus Jakarta Sans',sans-serif;box-shadow:0 4px 14px rgba(14,165,233,0.3);">
                        <i class="fas fa-graduation-cap"></i> Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>