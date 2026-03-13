<div style="background:#EEEEEE;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="relative page-hero">
        <div class="relative z-10 px-6 mx-auto max-w-7xl">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>Tentang Kami</span>
            </div>
            <h1 style="font-family:'Nunito',sans-serif;font-size:clamp(1.8rem,4vw,2.8rem);font-weight:900;color:white;margin:0 0 8px;">Tentang Kami</h1>
            <p style="font-family:'Lora',serif;color:rgba(255,255,255,0.7);font-size:16px;">Mengenal lebih dekat {{ config('app.name') }}</p>
        </div>
    </div>

    {{-- Hero Image --}}
    @php $heroImagePath = $heroImage?->image ? asset('storage/' . $heroImage->image) : null; @endphp
    @if($heroImagePath)
        <div class="w-full overflow-hidden" style="height:320px;">
            <img src="{{ $heroImagePath }}" alt="{{ config('app.name') }}" class="object-cover w-full h-full">
        </div>
    @endif

    {{-- ===== SAMBUTAN ===== --}}
    @if($principalGreeting)
        <div id="sambutan" class="px-6 py-16 scroll-mt-28" style="background:white;">
            <div class="max-w-6xl mx-auto">
                <div class="grid items-center gap-12 lg:grid-cols-12">
                    <div class="flex justify-center order-1 lg:col-span-5 lg:order-2">
                        <div class="relative">
                            <div class="absolute border-2 border-dashed -inset-3 rounded-3xl opacity-30 rotate-2" style="border-color:#F59E0B;"></div>
                            <div class="relative w-64 overflow-hidden border-8 border-white shadow-2xl h-80 rounded-3xl">
                                @if($principalGreeting->image)
                                    <img src="{{ asset('storage/' . $principalGreeting->image) }}" alt="{{ $principalGreeting->principal_name }}" class="object-cover w-full h-full">
                                @else
                                    <div class="flex items-center justify-center w-full h-full" style="background:#D1D9F0;">
                                        <i class="text-6xl fas fa-user-tie" style="color:#1E3A8A;opacity:0.3;"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 p-4 pt-8" style="background:linear-gradient(to top, rgba(30,58,138,0.92), transparent);">
                                    @if($principalGreeting->principal_name)
                                        <p style="font-family:'Nunito',sans-serif;font-size:14px;font-weight:900;color:white;margin:0;">{{ $principalGreeting->principal_name }}</p>
                                    @endif
                                    <p style="font-family:'Lora',serif;font-size:11px;font-style:italic;color:rgba(255,255,255,0.7);">Kepala Sekolah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="order-2 space-y-5 lg:col-span-7 lg:order-1">
                        <div class="eyebrow">Sambutan</div>
                        <h2 style="font-family:'Nunito',sans-serif;font-size:clamp(1.5rem,3vw,2.2rem);font-weight:900;color:#1E3A8A;">{{ $principalGreeting->title ?? 'Sambutan Kepala Sekolah' }}</h2>
                        <div class="pl-5" style="border-left:4px solid #F59E0B;">
                            <div style="font-family:'Lora',serif;font-size:15px;color:#374151;line-height:1.9;">{!! $principalGreeting->content !!}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Tombol Pelajari Lebih Lanjut --}}
    @if(!$expanded && $principalGreeting)
        <div class="py-8 text-center" style="background:#EEEEEE;">
            <a href="{{ request()->fullUrlWithQuery(['expanded' => '1']) }}"
               class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-bold transition-all hover:-translate-y-0.5"
               style="background:#1E3A8A;color:white;font-family:'Nunito',sans-serif;box-shadow:0 6px 20px rgba(30,58,138,0.25);">
                <i class="fas fa-book"></i> Pelajari Lebih Lanjut <i class="text-xs fas fa-chevron-down"></i>
            </a>
        </div>
    @endif

    {{-- ===== EXPANDED CONTENT ===== --}}
    @if($expanded)
        <div class="py-4" style="background:#EEEEEE;">
            <div class="max-w-6xl px-6 mx-auto space-y-10">

                {{-- Profil Sekolah --}}
                @if($schoolProfile)
                    <div id="tentang" class="card scroll-mt-28">
                        <div class="eyebrow">Profil Sekolah</div>
                        <h2 style="font-family:'Nunito',sans-serif;font-size:1.8rem;font-weight:900;color:#1E3A8A;" class="mb-5">{{ $schoolProfile->title }}</h2>
                        <div class="prose max-w-none" style="font-family:'Lora',serif;color:#374151;line-height:1.85;">{!! $schoolProfile->content !!}</div>
                    </div>
                @endif

                {{-- Visi & Misi --}}
                @if($vision || $mission)
                    <div id="visi-misi" class="grid gap-6 md:grid-cols-2 scroll-mt-28">
                        @if($vision)
                            <div class="relative overflow-hidden rounded-2xl p-7" style="background:#1E3A8A;">
                                <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-10" style="background:#F59E0B;transform:translate(30%,-30%);"></div>
                                <div class="relative z-10">
                                    <div class="flex items-center justify-center w-10 h-10 mb-4 rounded-xl" style="background:rgba(245,158,11,0.2);">
                                        <i class="fas fa-eye" style="color:#F59E0B;"></i>
                                    </div>
                                    <h3 style="font-family:'Nunito',sans-serif;font-size:1.4rem;font-weight:900;color:white;" class="mb-4">{{ $vision->title }}</h3>
                                    <div style="font-family:'Lora',serif;color:rgba(255,255,255,0.8);line-height:1.8;">{!! $vision->content !!}</div>
                                </div>
                            </div>
                        @endif
                        @if($mission)
                            <div class="relative overflow-hidden rounded-2xl p-7" style="background:white;border:2px solid rgba(30,58,138,0.08);">
                                <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-5" style="background:#1E3A8A;transform:translate(30%,-30%);"></div>
                                <div class="relative z-10">
                                    <div class="flex items-center justify-center w-10 h-10 mb-4 rounded-xl" style="background:rgba(245,158,11,0.15);">
                                        <i class="fas fa-flag" style="color:#F59E0B;"></i>
                                    </div>
                                    <h3 style="font-family:'Nunito',sans-serif;font-size:1.4rem;font-weight:900;color:#1E3A8A;" class="mb-4">{{ $mission->title }}</h3>
                                    <div style="font-family:'Lora',serif;color:#374151;line-height:1.8;">{!! $mission->content !!}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Other Sections --}}
                @forelse($aboutSections as $section)
                    @if(!in_array($section->key, ['school_profile', 'vision', 'mission', 'hero_image', 'principal_greeting']))
                        <div class="card">
                            @if($section->key === 'school_info')
                                @php
                                    $info = json_decode($section->content, true) ?? [];
                                    $rows = [
                                        ['label' => 'NPSN',                'value' => $info['npsn'] ?? '-'],
                                        ['label' => 'Nama Sekolah',        'value' => $info['nama_sekolah'] ?? '-'],
                                        ['label' => 'Naungan',             'value' => $info['naungan'] ?? '-'],
                                        ['label' => 'Tanggal Berdiri',     'value' => $info['tanggal_berdiri'] ?? '-'],
                                        ['label' => 'No. SK Pendirian',    'value' => $info['sk_pendirian'] ?? '-'],
                                        ['label' => 'Tanggal Operasional', 'value' => $info['tanggal_operasional'] ?? '-'],
                                        ['label' => 'No. SK Operasional',  'value' => $info['sk_operasional'] ?? '-'],
                                        ['label' => 'Jenjang Pendidikan',  'value' => $info['jenjang'] ?? '-'],
                                        ['label' => 'Status Sekolah',      'value' => $info['status'] ?? '-'],
                                        ['label' => 'Akreditasi',          'value' => $info['akreditasi'] ?? '-'],
                                        ['label' => 'Tanggal Akreditasi',  'value' => $info['tanggal_akreditasi'] ?? '-'],
                                        ['label' => 'No. SK Akreditasi',   'value' => $info['sk_akreditasi'] ?? '-'],
                                        ['label' => 'Kepala Sekolah',      'value' => $info['kepala_sekolah'] ?? '-'],
                                        ['label' => 'Alamat',              'value' => $info['alamat'] ?? '-'],
                                    ];
                                @endphp
                                <div class="eyebrow">Data Sekolah</div>
                                <h2 style="font-family:'Nunito',sans-serif;font-size:1.6rem;font-weight:900;color:#1E3A8A;" class="mb-5">Informasi Lengkap {{ $info['nama_sekolah'] ?? config('app.name') }}</h2>
                                <div class="overflow-hidden border border-gray-100 rounded-xl">
                                    <table class="w-full text-sm">
                                        <tbody>
                                            @foreach($rows as $i => $row)
                                                <tr style="{{ $i % 2 === 0 ? 'background:white;' : 'background:#F8F8F8;' }}border-bottom:1px solid #F3F4F6;">
                                                    <td class="w-48 px-5 py-3 font-bold align-top" style="font-family:'Nunito',sans-serif;color:#1E3A8A;">{{ $row['label'] }}</td>
                                                    <td class="w-4 px-2 py-3 align-top" style="color:#D1D5DB;">:</td>
                                                    <td class="px-4 py-3 align-top" style="font-family:'Lora',serif;color:#374151;">{{ $row['value'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <h2 style="font-family:'Nunito',sans-serif;font-size:1.6rem;font-weight:900;color:#1E3A8A;" class="mb-5">{{ $section->title }}</h2>
                                @if($section->image)
                                    <div class="mb-5 overflow-hidden rounded-xl" style="height:300px;">
                                        <img src="{{ asset('storage/' . $section->image) }}" alt="{{ $section->title }}" class="object-cover w-full h-full">
                                    </div>
                                @endif
                                <div class="prose max-w-none" style="font-family:'Lora',serif;color:#374151;line-height:1.85;">{!! $section->content !!}</div>
                            @endif
                        </div>
                    @endif
                @empty
                @endforelse

                {{-- Collapse Button --}}
                <div class="pb-8 text-center">
                    <a href="{{ route('about') }}"
                       class="inline-flex items-center gap-2 px-7 py-3 rounded-xl font-bold transition-all hover:-translate-y-0.5 border-2"
                       style="font-family:'Nunito',sans-serif;border-color:#1E3A8A;color:#1E3A8A;">
                        <i class="text-xs fas fa-chevron-up"></i> Sembunyikan Detail
                    </a>
                </div>

            </div>
        </div>
    @endif

    @if(request()->has('section'))
        <script>
            window.addEventListener('load', function () {
                const section = @js(request('section'));
                const tryScroll = (attempts) => {
                    const el = document.getElementById(section);
                    if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
                    else if (attempts > 0) { setTimeout(() => tryScroll(attempts - 1), 200); }
                };
                setTimeout(() => tryScroll(10), 400);
            });
        </script>
    @endif
</div>