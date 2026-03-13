<div style="background:#F0F9FF;min-height:100vh;">

    {{-- PAGE HERO --}}
    <div class="page-hero">
        <div class="relative z-10 max-w-4xl px-6 mx-auto">
            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span>PPDB</span>
            </div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.8rem,4vw,2.6rem);font-weight:800;color:white;margin:0 0 8px;">Penerimaan Peserta Didik Baru</h1>
            <p style="font-family:'Inter',sans-serif;color:rgba(255,255,255,0.7);font-size:15px;">
                Tahun Ajaran 2026/2027 · <span style="color:#BAE6FD;font-weight:600;">SD Negeri 2 Sekuro</span>
            </p>
        </div>
    </div>

    <div class="max-w-4xl px-6 mx-auto space-y-12 py-14">

        {{-- Alur Pendaftaran --}}
        <div>
            <div class="mb-10 text-center reveal">
                <div class="justify-center eyebrow">Cara Mendaftar</div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.6rem;font-weight:800;color:#0C4A6E;">Alur Pendaftaran</h2>
                <span class="title-underline"></span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 reveal">
                @php
                    $alur = [
                        ['01', 'fa-file-alt',     'Ambil Formulir',   'Ambil formulir pendaftaran di kantor sekolah atau unduh di website'],
                        ['02', 'fa-edit',          'Isi Formulir',     'Lengkapi data calon siswa dengan benar dan lengkap'],
                        ['03', 'fa-folder-open',   'Kumpulkan Berkas', 'Serahkan formulir beserta berkas persyaratan ke sekolah'],
                        ['04', 'fa-bell',          'Pengumuman',       'Tunggu hasil seleksi dan informasi daftar ulang'],
                    ];
                @endphp
                @foreach($alur as $i => $item)
                    <div class="card p-5 text-center reveal delay-{{ ($i + 1) * 100 }}">
                        <div class="flex items-center justify-center w-12 h-12 mx-auto mb-3 rounded-xl"
                             style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                            <i class="fas {{ $item[1] }} text-white text-sm"></i>
                        </div>
                        <span class="block mb-1 text-xs font-black" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">{{ $item[0] }}</span>
                        <p class="font-bold text-sm mb-1.5" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">{{ $item[2] }}</p>
                        <p class="text-xs" style="font-family:'Inter',sans-serif;color:#64748B;line-height:1.65;">{{ $item[3] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Info Kontak --}}
            <div class="flex flex-col items-start gap-5 p-5 mt-5 card sm:flex-row sm:items-center reveal"
                 style="border-left:3px solid #0EA5E9;">
                <div class="flex items-center justify-center w-12 h-12 rounded-xl shrink-0"
                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                    <i class="text-lg text-white fas fa-info-circle"></i>
                </div>
                <div class="flex-1">
                    <p class="text-xs font-bold uppercase tracking-widest mb-0.5"
                       style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">Informasi Pendaftaran</p>
                    <p class="font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                        Hubungi langsung sekolah untuk informasi lebih lanjut
                    </p>
                    <p class="text-sm mt-0.5" style="font-family:'Inter',sans-serif;color:#64748B;">
                        Desa Sekuro RT.31 RW.07, Kec. Mlonggo, Kab. Jepara ·
                        <a href="mailto:info@sdnegeri2sekuro.sch.id" style="color:#0EA5E9;">info@sdnegeri2sekuro.sch.id</a>
                    </p>
                </div>
            </div>
        </div>

        {{-- Persyaratan --}}
        <div class="overflow-hidden rounded-2xl reveal" style="border:1px solid rgba(14,165,233,0.1);">
            <div class="flex items-center gap-3 px-5 py-4"
                 style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                <i class="text-white fas fa-clipboard-list"></i>
                <div>
                    <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;color:white;">Persyaratan Pendaftaran</h3>
                    <p style="font-family:'Inter',sans-serif;font-size:12px;color:rgba(255,255,255,0.65);">Dokumen yang perlu disiapkan</p>
                </div>
            </div>
            @php
                $syarat = [
                    ['fa-heartbeat',    'Sehat jasmani dan rohani'],
                    ['fa-image',        'Pas foto berwarna ukuran 3×4 (3 lembar)'],
                    ['fa-baby',         'Fotokopi Akta Kelahiran (3 lembar)'],
                    ['fa-users',        'Fotokopi Kartu Keluarga (3 lembar)'],
                    ['fa-map-marker',   'Fotokopi KTP orang tua/wali (2 lembar)'],
                    ['fa-scroll',       'Fotokopi Ijazah TK/RA (jika ada)'],
                    ['fa-folder',       'Semua berkas fisik diserahkan saat pendaftaran'],
                ];
            @endphp
            <div class="px-5 py-1 bg-white">
                @foreach($syarat as $s)
                    <div class="flex items-start gap-4 py-3 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                             style="background:#E0F2FE;">
                            <i class="fas {{ $s[0] }} text-xs" style="color:#0EA5E9;"></i>
                        </div>
                        <span class="text-sm" style="font-family:'Inter',sans-serif;color:#475569;line-height:1.75;">{{ $s[1] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kontak Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 reveal">
            <div class="flex items-center gap-4 p-5 card">
                <div class="flex items-center justify-center w-12 h-12 rounded-xl shrink-0"
                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                    <i class="text-white fas fa-envelope"></i>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest mb-0.5"
                       style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">Email Sekolah</p>
                    <a href="mailto:info@sdnegeri2sekuro.sch.id"
                       class="text-sm font-bold transition-colors hover:text-sky-600"
                       style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                        info@sdnegeri2sekuro.sch.id
                    </a>
                    <p class="text-xs mt-0.5" style="font-family:'Inter',sans-serif;color:#94A3B8;">Informasi & pertanyaan umum</p>
                </div>
            </div>
            <div class="flex items-center gap-4 p-5 card">
                <div class="flex items-center justify-center w-12 h-12 rounded-xl shrink-0"
                     style="background:linear-gradient(135deg,#0369A1,#0EA5E9);">
                    <i class="text-white fas fa-globe"></i>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest mb-0.5"
                       style="font-family:'Plus Jakarta Sans',sans-serif;color:#0EA5E9;">Website Resmi</p>
                    <a href="https://www.sdnegeri2sekuro.sch.id" target="_blank"
                       class="text-sm font-bold transition-colors hover:text-sky-600"
                       style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                        www.sdnegeri2sekuro.sch.id
                    </a>
                    <p class="text-xs mt-0.5" style="font-family:'Inter',sans-serif;color:#94A3B8;">Informasi resmi sekolah</p>
                </div>
            </div>
        </div>

        {{-- Divider --}}
        <div class="flex items-center gap-4 reveal">
            <div class="flex-1 border-t border-slate-200"></div>
            <span class="px-4 py-1.5 text-xs font-bold rounded-full uppercase tracking-widest"
                  style="font-family:'Plus Jakarta Sans',sans-serif;background:#E0F2FE;color:#0369A1;">
                Formulir Pendaftaran Online
            </span>
            <div class="flex-1 border-t border-slate-200"></div>
        </div>

        {{-- Form --}}
        <div class="overflow-hidden rounded-2xl reveal" style="background:white;border:1px solid rgba(14,165,233,0.1);">
            <div class="px-6 py-4 border-b border-slate-100" style="background:#F0F9FF;">
                <h3 class="font-bold" style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                    <i class="mr-2 fas fa-edit" style="color:#0EA5E9;"></i>Isi Data Calon Siswa
                </h3>
                <p class="mt-0.5 text-xs" style="font-family:'Inter',sans-serif;color:#94A3B8;">Lengkapi semua kolom bertanda * dengan benar</p>
            </div>
            <div class="p-6">
                <form wire:submit="submit" class="space-y-5">
                    <div class="grid gap-5 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                                Nama Siswa <span style="color:#EF4444;">*</span>
                            </label>
                            <input type="text" wire:model="student_name"
                                   class="w-full px-4 py-3 text-sm transition-all outline-none rounded-xl"
                                   style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;"
                                   onfocus="this.style.borderColor='#0EA5E9';"
                                   onblur="this.style.borderColor='rgba(14,165,233,0.2)';"
                                   placeholder="Nama lengkap calon siswa">
                            @error('student_name')
                                <span class="block mt-1 text-xs" style="color:#EF4444;font-family:'Plus Jakarta Sans',sans-serif;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                                Email <span style="color:#EF4444;">*</span>
                            </label>
                            <input type="email" wire:model="email"
                                   class="w-full px-4 py-3 text-sm transition-all outline-none rounded-xl"
                                   style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;"
                                   onfocus="this.style.borderColor='#0EA5E9';"
                                   onblur="this.style.borderColor='rgba(14,165,233,0.2)';"
                                   placeholder="email@contoh.com">
                            @error('email')
                                <span class="block mt-1 text-xs" style="color:#EF4444;font-family:'Plus Jakarta Sans',sans-serif;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                                Nomor Telepon <span style="color:#EF4444;">*</span>
                            </label>
                            <input type="tel" wire:model="phone"
                                   class="w-full px-4 py-3 text-sm transition-all outline-none rounded-xl"
                                   style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;"
                                   onfocus="this.style.borderColor='#0EA5E9';"
                                   onblur="this.style.borderColor='rgba(14,165,233,0.2)';"
                                   placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <span class="block mt-1 text-xs" style="color:#EF4444;font-family:'Plus Jakarta Sans',sans-serif;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">
                                Tanggal Lahir <span style="color:#EF4444;">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" id="birth_date_picker" wire:model="birth_date"
                                       placeholder="Pilih tanggal lahir" readonly
                                       class="w-full px-4 py-3 text-sm transition-all outline-none cursor-pointer rounded-xl"
                                       style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;"
                                       onfocus="this.style.borderColor='#0EA5E9';"
                                       onblur="this.style.borderColor='rgba(14,165,233,0.2)';">
                                <i class="absolute -translate-y-1/2 pointer-events-none fas fa-calendar-alt right-3 top-1/2"
                                   style="color:#94A3B8;"></i>
                            </div>
                            @error('birth_date')
                                <span class="block mt-1 text-xs" style="color:#EF4444;font-family:'Plus Jakarta Sans',sans-serif;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">Sekolah Asal</label>
                            <input type="text" wire:model="current_school"
                                   class="w-full px-4 py-3 text-sm transition-all outline-none rounded-xl"
                                   style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;"
                                   onfocus="this.style.borderColor='#0EA5E9';"
                                   onblur="this.style.borderColor='rgba(14,165,233,0.2)';"
                                   placeholder="TK/RA asal (opsional)">
                        </div>

                        <div>
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">Nama Wali / Orang Tua</label>
                            <input type="text" wire:model="guardian_name"
                                   class="w-full px-4 py-3 text-sm transition-all outline-none rounded-xl"
                                   style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;"
                                   onfocus="this.style.borderColor='#0EA5E9';"
                                   onblur="this.style.borderColor='rgba(14,165,233,0.2)';"
                                   placeholder="Nama ayah/ibu/wali">
                        </div>

                        <div>
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">Nomor Telepon Wali</label>
                            <input type="tel" wire:model="guardian_phone"
                                   class="w-full px-4 py-3 text-sm transition-all outline-none rounded-xl"
                                   style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;"
                                   onfocus="this.style.borderColor='#0EA5E9';"
                                   onblur="this.style.borderColor='rgba(14,165,233,0.2)';"
                                   placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block mb-1.5 text-sm font-bold"
                                   style="font-family:'Plus Jakarta Sans',sans-serif;color:#0C4A6E;">Alamat Lengkap</label>
                            <textarea wire:model="address" rows="3"
                                      class="w-full px-4 py-3 text-sm transition-all outline-none rounded-xl"
                                      style="border:1.5px solid rgba(14,165,233,0.2);font-family:'Plus Jakarta Sans',sans-serif;color:#334155;resize:none;"
                                      onfocus="this.style.borderColor='#0EA5E9';"
                                      onblur="this.style.borderColor='rgba(14,165,233,0.2)';"
                                      placeholder="Jalan, RT/RW, Desa, Kecamatan, Kabupaten"></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <p class="text-xs" style="font-family:'Inter',sans-serif;color:#94A3B8;">
                            <span style="color:#EF4444;">*</span> Kolom wajib diisi
                        </p>
                        <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg font-bold text-sm transition-all hover:-translate-y-0.5"
                                style="background:#0EA5E9;color:white;font-family:'Plus Jakarta Sans',sans-serif;box-shadow:0 4px 12px rgba(14,165,233,0.3);">
                            <i wire:loading.remove wire:target="submit" class="text-xs fas fa-paper-plane"></i>
                            <span wire:loading.remove wire:target="submit">Kirim Pendaftaran</span>
                            <span wire:loading wire:target="submit">Mengirim...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- Toast --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             style="position:fixed;top:80px;left:50%;transform:translateX(-50%);z-index:9999;width:max-content;max-width:90vw;">
            <div class="flex items-center gap-3 px-5 py-4 shadow-xl rounded-xl"
                 style="background:#0EA5E9;color:white;font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        document.addEventListener('livewire:navigated', initFlatpickr);
        document.addEventListener('DOMContentLoaded', initFlatpickr);
        document.addEventListener('livewire:update', () => {
            setTimeout(() => {
                const el = document.getElementById('birth_date_picker');
                if (!el) return;
                if (el._flatpickr) el._flatpickr.destroy();
                initFlatpickr();
            }, 50);
        });
        function initFlatpickr() {
            const el = document.getElementById('birth_date_picker');
            if (!el || el._flatpickr) return;
            flatpickr(el, {
                locale: flatpickr.l10ns.id,
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd F Y',
                maxDate: 'today',
                onChange: function(selectedDates, dateStr) {
                    @this.set('birth_date', dateStr);
                }
            });
        }
    </script>
</div>