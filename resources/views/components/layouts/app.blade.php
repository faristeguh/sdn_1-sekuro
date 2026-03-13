<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SD Negeri 1 Sekuro') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/PPLG.png') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .font-display,
        .nav-link,
        .btn-primary,
        .btn-secondary,
        .dropdown-item,
        .mobile-nav-link,
        .eyebrow,
        .badge-primary,
        .badge-light,
        .stat-number,
        .stat-label,
        .mobile-section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* TOP BAR */
        .topbar {
            background: #0369A1;
            color: rgba(255, 255, 255, 0.7);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 500;
            padding: 7px 0;
        }

        .topbar a:hover {
            color: white;
        }

        /* MAIN NAV */
        .main-nav {
            background: white;
            border-bottom: 1px solid rgba(14, 165, 233, 0.1);
            box-shadow: 0 1px 12px rgba(14, 165, 233, 0.08);
        }

        /* DROPDOWN */
        .has-dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            left: 50%;
            transform: translateX(-50%) translateY(-8px);
            min-width: 220px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 16px 48px rgba(14, 165, 233, 0.14);
            border: 1px solid rgba(14, 165, 233, 0.08);
            opacity: 0;
            visibility: hidden;
            transition: all 0.22s cubic-bezier(.4, 0, .2, 1);
            z-index: 200;
            padding: 6px;
        }

        .has-dropdown:hover .dropdown-menu,
        .has-dropdown:focus-within .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        .dropdown-menu::before {
            content: '';
            position: absolute;
            top: -6px;
            left: 50%;
            width: 12px;
            height: 12px;
            background: white;
            border-left: 1px solid rgba(14, 165, 233, 0.08);
            border-top: 1px solid rgba(14, 165, 233, 0.08);
            transform: translateX(-50%) rotate(45deg);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: #1E293B;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.15s;
            text-decoration: none;
        }

        .dropdown-item:hover {
            background: #F0F9FF;
            color: #0EA5E9;
            padding-left: 16px;
        }

        .dropdown-item i {
            width: 16px;
            color: #0EA5E9;
            font-size: 12px;
        }

        /* NAV LINK */
        .nav-link {
            display: flex;
            align-items: center;
            gap: 4px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #1E293B;
            padding: 6px 2px;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #0EA5E9;
            border-bottom-color: #0EA5E9;
        }

        .nav-link .chevron {
            font-size: 10px;
            transition: transform 0.2s;
        }

        .has-dropdown:hover .nav-link .chevron {
            transform: rotate(180deg);
        }

        /* MOBILE DRAWER */
        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #1E293B;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.15s;
        }

        .mobile-nav-link:hover {
            background: #F0F9FF;
            color: #0EA5E9;
        }

        .mobile-section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #0EA5E9;
            padding: 10px 12px 4px;
        }

        /* FOOTER */
        .site-footer {
            background: #0C4A6E;
            color: rgba(255, 255, 255, 0.65);
        }

        .site-footer h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #38BDF8;
            margin-bottom: 16px;
        }

        .footer-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.55);
            font-size: 13px;
            transition: color 0.2s;
            text-decoration: none;
        }

        .footer-link:hover {
            color: white;
        }

        .footer-link i {
            font-size: 10px;
            color: #38BDF8;
            opacity: 0.6;
            transition: opacity 0.2s;
        }

        .footer-link:hover i {
            opacity: 1;
        }

        /* TITLE UNDERLINE */
        .title-underline {
            display: block;
            width: 40px;
            height: 3px;
            background: #0EA5E9;
            border-radius: 2px;
            margin: 10px auto 0;
        }
    </style>
</head>

<body class="antialiased" style="background:#F0F9FF;">

    {{-- TOP BAR --}}
    <div class="hidden topbar md:block">
        <div class="flex items-center justify-between px-6 mx-auto max-w-7xl">
            <span class="flex items-center gap-2">
                <i class="fas fa-map-marker-alt" style="color:#38BDF8;"></i>
                Desa Sekuro RT.31 RW.07, Kec. Mlonggo, Kab. Jepara 59452
            </span>
            <div class="flex items-center gap-5">
                <span class="flex items-center gap-1.5">
                    <i class="fas fa-envelope" style="color:#38BDF8;"></i>
                    info@sdnegeri2sekuro.sch.id
                </span>
                <span class="flex items-center gap-1.5">
                    <i class="fas fa-globe" style="color:#38BDF8;"></i>
                    www.sdnegeri2sekuro.sch.id
                </span>
            </div>
        </div>
    </div>

    {{-- MAIN NAVIGATION --}}
    <nav class="sticky top-0 z-50 main-nav">
        <div class="flex items-center justify-between gap-6 px-6 mx-auto max-w-7xl" style="height:70px;">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <div class="flex items-center justify-center overflow-hidden w-11 h-11 rounded-xl"
                    style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                    <img src="{{ asset('storage/logo-sdn2sekuro.png') }}" alt="Logo" class="object-contain w-9 h-9">
                </div>
                <div>
                    <div
                        style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:800;color:#0C4A6E;line-height:1.2;">
                        SD Negeri 1 Sekuro
                    </div>
                    <div
                        style="font-family:'Plus Jakarta Sans',sans-serif;font-size:9px;font-weight:600;color:#0EA5E9;letter-spacing:0.12em;text-transform:uppercase;">
                        Kec. Mlonggo · Kab. Jepara
                    </div>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <ul class="items-center hidden gap-1 lg:flex">
                <li>
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="text-xs fas fa-home"></i> Beranda
                    </a>
                </li>
                <li class="has-dropdown">
                    <a href="#" class="nav-link">
                        <i class="text-xs fas fa-user-circle"></i> Profil
                        <i class="fas fa-chevron-down chevron"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('about') }}?section=sambutan" class="dropdown-item"><i
                                class="fas fa-user-tie"></i> Sambutan Kepala Sekolah</a>
                        <a href="{{ route('about') }}?section=visi-misi" class="dropdown-item"><i
                                class="fas fa-bullseye"></i> Visi & Misi</a>
                        <a href="{{ route('about') }}?section=tentang" class="dropdown-item"><i
                                class="fas fa-info-circle"></i> Tentang Kami</a>
                        <a href="{{ route('teachers') }}" class="dropdown-item"><i
                                class="fas fa-chalkboard-teacher"></i> Tenaga Pendidik</a>
                    </div>
                </li>
                <li class="has-dropdown">
                    <a href="#" class="nav-link">
                        <i class="text-xs fas fa-book-open"></i> Akademik
                        <i class="fas fa-chevron-down chevron"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('mata-pelajaran') }}" class="dropdown-item"><i class="fas fa-book"></i> Mata
                            Pelajaran</a>
                        <a href="{{ route('peraturan') }}" class="dropdown-item"><i class="fas fa-gavel"></i> Peraturan
                            Sekolah</a>
                        <a href="{{ route('news') }}" class="dropdown-item"><i class="fas fa-newspaper"></i> Berita</a>
                        <a href="{{ route('prestasi.index') }}" class="dropdown-item"><i class="fas fa-trophy"></i>
                            Prestasi</a>
                        <a href="{{ route('facilities') }}" class="dropdown-item"><i class="fas fa-building"></i>
                            Fasilitas</a>
                    </div>
                </li>
                <li class="has-dropdown">
                    <a href="#" class="nav-link">
                        <i class="text-xs fas fa-calendar-alt"></i> Kegiatan
                        <i class="fas fa-chevron-down chevron"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('agenda') }}" class="dropdown-item"><i class="fas fa-calendar-check"></i>
                            Agenda</a>
                        <a href="{{ route('gallery') }}" class="dropdown-item"><i class="fas fa-images"></i> Galeri</a>
                    </div>
                </li>
            </ul>

            {{-- CTA --}}
            <div class="items-center hidden gap-3 lg:flex shrink-0">
                <a href="{{ route('ppdb') }}"
                    class="flex items-center gap-2 font-bold text-sm px-5 py-2.5 rounded-lg transition-all hover:-translate-y-0.5"
                    style="background:#0EA5E9;color:white;font-family:'Plus Jakarta Sans',sans-serif;box-shadow:0 4px 14px rgba(14,165,233,0.3);">
                    <i class="fas fa-graduation-cap"></i> PPDB
                </a>
                <a href="#kontak"
                    class="flex items-center gap-2 font-bold text-sm px-5 py-2.5 rounded-lg border-2 transition-all hover:-translate-y-0.5"
                    style="border-color:#0EA5E9;color:#0EA5E9;font-family:'Plus Jakarta Sans',sans-serif;">
                    <i class="fas fa-envelope"></i> Kontak
                </a>
            </div>

            {{-- Burger --}}
            <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg flex flex-col gap-1.5">
                <span class="w-6 h-0.5 rounded transition-all" style="background:#1E293B;" id="bar1"></span>
                <span class="w-6 h-0.5 rounded transition-all" style="background:#1E293B;" id="bar2"></span>
                <span class="w-6 h-0.5 rounded transition-all" style="background:#1E293B;" id="bar3"></span>
            </button>
        </div>
    </nav>

    {{-- Mobile Overlay --}}
    <div id="mobileOverlay"
        class="fixed inset-0 z-40 transition-opacity duration-300 opacity-0 pointer-events-none lg:hidden bg-black/40 backdrop-blur-sm">
    </div>

    {{-- Mobile Drawer --}}
    <div id="mobileDrawer"
        class="fixed top-0 right-0 z-50 h-full overflow-y-auto transition-transform duration-300 transform translate-x-full bg-white shadow-2xl lg:hidden w-80">
        <div class="p-5">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-9 h-9 rounded-xl"
                        style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                        <span
                            style="font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:800;color:white;">SD</span>
                    </div>
                    <span
                        style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:#0C4A6E;font-size:13px;">SD
                        Negeri 2 Sekuro</span>
                </div>
                <button id="closeMobileMenu"
                    class="flex items-center justify-center w-8 h-8 text-xl rounded-lg text-slate-400 hover:bg-slate-100">×</button>
            </div>
            <nav class="space-y-0.5">
                <a href="{{ route('home') }}" class="mobile-nav-link"><i class="w-5 text-center fas fa-home"
                        style="color:#0EA5E9;"></i> Beranda</a>
                <div class="mobile-section-title">Profil</div>
                <a href="{{ route('about') }}?section=sambutan" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-user-tie" style="color:#0EA5E9;"></i> Sambutan Kepala
                    Sekolah</a>
                <a href="{{ route('about') }}?section=visi-misi" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-bullseye" style="color:#0EA5E9;"></i> Visi & Misi</a>
                <a href="{{ route('about') }}?section=tentang" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-info-circle" style="color:#0EA5E9;"></i> Tentang Kami</a>
                <a href="{{ route('teachers') }}" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-chalkboard-teacher" style="color:#0EA5E9;"></i> Tenaga
                    Pendidik</a>
                <div class="mobile-section-title">Akademik</div>
                <a href="{{ route('mata-pelajaran') }}" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-book" style="color:#0EA5E9;"></i> Mata Pelajaran</a>
                <a href="{{ route('peraturan') }}" class="mobile-nav-link"><i class="w-5 text-center fas fa-gavel"
                        style="color:#0EA5E9;"></i> Peraturan Sekolah</a>
                <a href="{{ route('news') }}" class="mobile-nav-link"><i class="w-5 text-center fas fa-newspaper"
                        style="color:#0EA5E9;"></i> Berita</a>
                <a href="{{ route('prestasi.index') }}" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-trophy" style="color:#0EA5E9;"></i> Prestasi</a>
                <a href="{{ route('facilities') }}" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-building" style="color:#0EA5E9;"></i> Fasilitas</a>
                <div class="mobile-section-title">Kegiatan</div>
                <a href="{{ route('agenda') }}" class="mobile-nav-link"><i
                        class="w-5 text-center fas fa-calendar-check" style="color:#0EA5E9;"></i> Agenda</a>
                <a href="{{ route('gallery') }}" class="mobile-nav-link"><i class="w-5 text-center fas fa-images"
                        style="color:#0EA5E9;"></i> Galeri</a>
                <div class="flex flex-col gap-3 pt-5 mt-4 border-t border-slate-100">
                    <a href="{{ route('ppdb') }}"
                        class="flex items-center justify-center gap-2 px-6 py-3 text-sm font-bold text-white rounded-lg"
                        style="background:#0EA5E9;font-family:'Plus Jakarta Sans',sans-serif;">
                        <i class="fas fa-graduation-cap"></i> PPDB
                    </a>
                    <a href="#kontak"
                        class="flex items-center justify-center gap-2 px-6 py-3 text-sm font-bold border-2 rounded-lg"
                        style="border-color:#0EA5E9;color:#0EA5E9;font-family:'Plus Jakarta Sans',sans-serif;">
                        <i class="fas fa-envelope"></i> Kontak
                    </a>
                </div>
            </nav>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <main>
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer id="kontak" class="site-footer">
        <div class="px-6 pb-10 mx-auto max-w-7xl pt-14">
            <div class="grid grid-cols-1 gap-10 pb-10 border-b sm:grid-cols-2 lg:grid-cols-4 border-white/10">

                {{-- Brand --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="flex items-center justify-center w-11 h-11 rounded-xl shrink-0"
                            style="background:rgba(56,189,248,0.15);">
                            <span
                                style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:#38BDF8;font-size:13px;">SD</span>
                        </div>
                        <div>
                            <div
                                style="font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:800;color:white;line-height:1.2;">
                                SD Negeri 1 Sekuro</div>
                            <div
                                style="font-family:'Plus Jakarta Sans',sans-serif;font-size:10px;font-weight:600;color:#38BDF8;letter-spacing:0.1em;text-transform:uppercase;">
                                Kab. Jepara</div>
                        </div>
                    </div>
                    <p class="mb-6 text-sm leading-relaxed" style="color:rgba(255,255,255,0.5);">
                        NPSN 20318313 · Akreditasi A · Berdiri sejak 1 Agustus 1965
                    </p>
                    <div class="flex gap-2">
                        <a href="#"
                            class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:-translate-y-0.5"
                            style="background:rgba(255,255,255,0.08);"><i class="text-xs fab fa-facebook-f"
                                style="color:rgba(255,255,255,0.6);"></i></a>
                        <a href="#"
                            class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:-translate-y-0.5"
                            style="background:rgba(255,255,255,0.08);"><i class="text-xs fab fa-instagram"
                                style="color:rgba(255,255,255,0.6);"></i></a>
                        <a href="#"
                            class="w-9 h-9 rounded-lg flex items-center justify-center transition-all hover:-translate-y-0.5"
                            style="background:rgba(255,255,255,0.08);"><i class="text-xs fab fa-youtube"
                                style="color:rgba(255,255,255,0.6);"></i></a>
                    </div>
                </div>

                {{-- Navigasi --}}
                <div>
                    <h4>Halaman</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('home') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Tentang Kami</a></li>
                        <li><a href="{{ route('teachers') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Tenaga Pendidik</a></li>
                        <li><a href="{{ route('mata-pelajaran') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Mata Pelajaran</a></li>
                        <li><a href="{{ route('peraturan') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Peraturan</a></li>
                        <li><a href="{{ route('prestasi.index') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Prestasi</a></li>
                        <li><a href="{{ route('facilities') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Fasilitas</a></li>
                        <li><a href="{{ route('gallery') }}" class="footer-link"><i
                                    class="fas fa-chevron-right"></i>Galeri</a></li>
                    </ul>
                </div>

                {{-- Kontak + Map --}}
                <div>
                    <h4>Kontak</h4>
                    <ul class="mb-4 space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                                style="background:rgba(56,189,248,0.12);">
                                <i class="text-xs fas fa-envelope" style="color:#38BDF8;"></i>
                            </div>
                            <div>
                                <p class="text-xs mb-0.5" style="color:rgba(255,255,255,0.35);">Email</p>
                                <a href="mailto:info@sdnegeri2sekuro.sch.id"
                                    class="font-medium transition-colors hover:text-white"
                                    style="color:rgba(255,255,255,0.7);font-size:12.5px;">info@sdnegeri2sekuro.sch.id</a>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                                style="background:rgba(56,189,248,0.12);">
                                <i class="text-xs fas fa-map-marker-alt" style="color:#38BDF8;"></i>
                            </div>
                            <div>
                                <p class="text-xs mb-0.5" style="color:rgba(255,255,255,0.35);">Alamat</p>
                                <span style="color:rgba(255,255,255,0.7);font-size:12.5px;line-height:1.6;">Desa Sekuro
                                    RT.31 RW.07,<br>Kec. Mlonggo, Kab. Jepara</span>
                            </div>
                        </li>
                    </ul>
                    <div class="overflow-hidden h-28 rounded-xl ring-1 ring-white/10">
                        <iframe class="w-full h-full"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d416.47089585177383!2d110.6972552!3d-6.5087009!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e71186582416887%3A0xd9db267090935fa7!2sSD%20Negeri%202%20Sekuro!5e1!3m2!1sen!2sus!4v1773349973529!5m2!1sen!2sus"
                            allowfullscreen loading="lazy" style="border:0;"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                {{-- Jam Operasional --}}
                <div>
                    <h4>Jam Operasional</h4>
                    <ul class="mb-6 space-y-1">
                        <li class="flex items-center justify-between py-2.5 border-b border-white/10">
                            <span class="text-xs" style="color:rgba(255,255,255,0.5);">Senin – Jumat</span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full"
                                style="background:rgba(56,189,248,0.12);color:#38BDF8;font-family:'Plus Jakarta Sans',sans-serif;">07:00
                                – 14:00</span>
                        </li>
                        <li class="flex items-center justify-between py-2.5 border-b border-white/10">
                            <span class="text-xs" style="color:rgba(255,255,255,0.5);">Sabtu</span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full"
                                style="background:rgba(56,189,248,0.12);color:#38BDF8;font-family:'Plus Jakarta Sans',sans-serif;">07:00
                                – 12:00</span>
                        </li>
                        <li class="flex items-center justify-between py-2.5">
                            <span class="text-xs" style="color:rgba(255,255,255,0.5);">Minggu</span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full"
                                style="background:rgba(255,255,255,0.06);color:rgba(255,255,255,0.35);font-family:'Plus Jakarta Sans',sans-serif;">Libur</span>
                        </li>
                    </ul>
                    <div class="p-4 rounded-xl"
                        style="background:rgba(56,189,248,0.08);border:1px solid rgba(56,189,248,0.15);">
                        <div class="flex items-center gap-2 mb-1.5">
                            <i class="text-xs fas fa-info-circle" style="color:#38BDF8;"></i>
                            <span class="text-xs font-bold"
                                style="color:#38BDF8;font-family:'Plus Jakarta Sans',sans-serif;">Info PPDB</span>
                        </div>
                        <p class="mb-2 text-xs leading-relaxed" style="color:rgba(255,255,255,0.45);">Pendaftaran
                            peserta didik baru dibuka setiap awal tahun ajaran.</p>
                        <a href="{{ route('ppdb') }}"
                            class="inline-flex items-center gap-1 text-xs font-bold transition-colors hover:opacity-80"
                            style="color:#38BDF8;font-family:'Plus Jakarta Sans',sans-serif;">
                            Lihat info PPDB <i class="text-xs fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="flex flex-col items-center justify-between gap-3 pt-6 md:flex-row">
                <p class="text-xs" style="color:rgba(255,255,255,0.3);">
                    © {{ date('Y') }} <span
                        style="color:rgba(255,255,255,0.5);font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;">SD
                        Negeri 2 Sekuro</span>. Semua hak dilindungi.
                </p>
                <div class="flex items-center gap-1 text-xs" style="color:rgba(255,255,255,0.3);">
                    <a href="{{ route('privacy') }}"
                        class="px-3 py-1 transition rounded-lg hover:text-white/60">Kebijakan Privasi</a>
                    <span style="color:rgba(255,255,255,0.15);">·</span>
                    <a href="{{ route('terms') }}" class="px-3 py-1 transition rounded-lg hover:text-white/60">Syarat
                        & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile Menu Script --}}
    <script>
        const btn = document.getElementById('mobileMenuBtn');
        const drawer = document.getElementById('mobileDrawer');
        const overlay = document.getElementById('mobileOverlay');
        const closeBtn = document.getElementById('closeMobileMenu');
        const bar1 = document.getElementById('bar1');
        const bar2 = document.getElementById('bar2');
        const bar3 = document.getElementById('bar3');

        function openMenu() {
            drawer.classList.remove('translate-x-full');
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            bar1.style.transform = 'translateY(8px) rotate(45deg)';
            bar2.style.opacity = '0';
            bar3.style.transform = 'translateY(-8px) rotate(-45deg)';
            document.body.style.overflow = 'hidden';
        }

        function closeMenu() {
            drawer.classList.add('translate-x-full');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            bar1.style.transform = '';
            bar2.style.opacity = '';
            bar3.style.transform = '';
            document.body.style.overflow = '';
        }
        btn.addEventListener('click', openMenu);
        closeBtn.addEventListener('click', closeMenu);
        overlay.addEventListener('click', closeMenu);
    </script>

    {{-- Scroll Reveal Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -40px 0px'
            });

            document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>

</html>
