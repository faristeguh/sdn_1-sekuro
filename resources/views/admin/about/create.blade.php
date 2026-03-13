@extends('admin.layout')

@section('page_title', 'Add About Section')

@section('content')
<div class="max-w-2xl p-6 mx-auto bg-white rounded-lg shadow">
    <form action="{{ route('admin.about.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 text-sm font-medium">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div id="principalNameField" class="hidden">
            <label class="block mb-1 text-sm font-medium">Principal Name</label>
            <input type="text" name="principal_name" value="{{ old('principal_name') }}"
                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="Nama Kepala Sekolah">
            @error('principal_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Key (Unique identifier)</label>
            <select id="keySelect" name="key" required
                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">-- Pilih Tipe --</option>
                <option value="hero_image"          {{ old('key') === 'hero_image'          ? 'selected' : '' }}>Hero Image (Gambar di Homepage)</option>
                <option value="principal_greeting"  {{ old('key') === 'principal_greeting'  ? 'selected' : '' }}>Sambutan Kepala Sekolah</option>
                <option value="school_profile"      {{ old('key') === 'school_profile'      ? 'selected' : '' }}>Profil Sekolah</option>
                <option value="school_info"         {{ old('key') === 'school_info'         ? 'selected' : '' }}>Informasi Sekolah (NPSN, SK, dll)</option>
                <option value="vision"              {{ old('key') === 'vision'              ? 'selected' : '' }}>Visi</option>
                <option value="mission"             {{ old('key') === 'mission'             ? 'selected' : '' }}>Misi</option>
            </select>
            <p class="mt-1 text-xs text-gray-500">Pilih tipe konten yang ingin ditambahkan</p>
            @error('key') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- School Info Fields (only shown when key = school_info) --}}
        <div id="schoolInfoFields" class="hidden p-4 space-y-4 border border-blue-200 rounded-lg bg-blue-50">
            <p class="text-sm font-semibold text-blue-700">
                <i class="mr-1 fas fa-info-circle"></i> Data ini akan disimpan sebagai JSON di field Content
            </p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">NPSN</label>
                    <input type="text" id="si_npsn" value="20318796"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Nama Sekolah</label>
                    <input type="text" id="si_name" value="SD NEGERI 1 SEKURO"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Naungan</label>
                    <input type="text" id="si_naungan" value="Kementerian Pendidikan dan Kebudayaan"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Jenjang Pendidikan</label>
                    <input type="text" id="si_jenjang" value="SD"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Status Sekolah</label>
                    <input type="text" id="si_status" value="Negeri"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Kepala Sekolah</label>
                    <input type="text" id="si_kepala" value="Nikmah Faizun, S.Pd."
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Tanggal Berdiri</label>
                    <input type="text" id="si_berdiri" value="1 April 1985"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">No. SK Pendirian</label>
                    <input type="text" id="si_sk_pendirian" value="421.2/0020/v/76/85"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Tanggal Operasional</label>
                    <input type="text" id="si_operasional" value="10 Januari 2018"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">No. SK Operasional</label>
                    <input type="text" id="si_sk_operasional" value="Perbup Nomor 1 Tahun 2018"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Akreditasi</label>
                    <input type="text" id="si_akreditasi" value="A"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-1 text-xs font-medium text-gray-700">Tanggal Akreditasi</label>
                    <input type="text" id="si_tanggal_akreditasi" value="8 Desember 2021"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="col-span-2">
                    <label class="block mb-1 text-xs font-medium text-gray-700">No. SK Akreditasi</label>
                    <input type="text" id="si_sk_akreditasi" value="1347/BAN-SM/SK/2021"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="col-span-2">
                    <label class="block mb-1 text-xs font-medium text-gray-700">Alamat Lengkap</label>
                    <input type="text" id="si_alamat" value="Desa Sekuro RT. 08 RW. 02, Kec. Mlonggo, Kab. Jepara, Jawa Tengah"
                        class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Content</label>
            <textarea name="content" id="contentField" rows="6" required
                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('content') }}</textarea>
            @error('content') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div id="imageField">
            <label class="block mb-1 text-sm font-medium">Image (Optional)</label>
            <div class="p-6 text-center transition border-2 border-gray-300 border-dashed rounded-lg cursor-pointer hover:border-blue-500 hover:bg-blue-50" id="dropZone">
                <input type="file" id="image" name="image" accept="image/*" class="hidden">
                <div>
                    <i class="mb-2 text-3xl text-gray-400 fas fa-cloud-upload-alt"></i>
                    <p class="text-gray-600">Drag & drop atau <button type="button" class="font-medium text-blue-600 hover:text-blue-700" onclick="document.getElementById('image').click()">pilih file</button></p>
                    <p class="mt-2 text-xs text-gray-500">JPG, PNG (Max 5MB)</p>
                </div>
            </div>
            <div id="imagePreview" class="hidden mt-4">
                <img id="previewImg" src="" alt="Preview" class="object-cover h-40 max-w-sm rounded-lg">
                <p id="fileName" class="mt-2 text-xs text-gray-600"></p>
            </div>
            @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-4 border-t">
            @include('components.admin-submit-btn', ['label' => 'Save', 'loading' => 'Saving...'])
            <a href="{{ route('admin.about.index') }}" class="px-4 py-2 text-gray-800 bg-gray-200 rounded-lg">Cancel</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const keySelect          = document.getElementById('keySelect');
    const principalNameField = document.getElementById('principalNameField');
    const imageField         = document.getElementById('imageField');
    const schoolInfoFields   = document.getElementById('schoolInfoFields');
    const contentField       = document.getElementById('contentField');
    const noImageKeys        = ['school_profile', 'mission', 'vision', 'school_info'];

    function buildSchoolInfoJson() {
        const data = {
            npsn:                document.getElementById('si_npsn').value,
            nama_sekolah:        document.getElementById('si_name').value,
            naungan:             document.getElementById('si_naungan').value,
            jenjang:             document.getElementById('si_jenjang').value,
            status:              document.getElementById('si_status').value,
            kepala_sekolah:      document.getElementById('si_kepala').value,
            tanggal_berdiri:     document.getElementById('si_berdiri').value,
            sk_pendirian:        document.getElementById('si_sk_pendirian').value,
            tanggal_operasional: document.getElementById('si_operasional').value,
            sk_operasional:      document.getElementById('si_sk_operasional').value,
            akreditasi:          document.getElementById('si_akreditasi').value,
            tanggal_akreditasi:  document.getElementById('si_tanggal_akreditasi').value,
            sk_akreditasi:       document.getElementById('si_sk_akreditasi').value,
            alamat:              document.getElementById('si_alamat').value,
        };
        contentField.value = JSON.stringify(data, null, 2);
    }

    // Auto-sync school info fields to content textarea
    document.querySelectorAll('[id^="si_"]').forEach(function (input) {
        input.addEventListener('input', buildSchoolInfoJson);
    });

    function toggleFields() {
        const key = keySelect.value;

        principalNameField.classList.toggle('hidden', key !== 'principal_greeting');
        imageField.classList.toggle('hidden', noImageKeys.includes(key));
        schoolInfoFields.classList.toggle('hidden', key !== 'school_info');

        if (key === 'school_info') {
            buildSchoolInfoJson();
            contentField.setAttribute('readonly', true);
            contentField.classList.add('bg-gray-50', 'text-gray-500', 'text-xs');
        } else {
            contentField.removeAttribute('readonly');
            contentField.classList.remove('bg-gray-50', 'text-gray-500', 'text-xs');
        }
    }

    keySelect.addEventListener('change', toggleFields);
    toggleFields();

    // ── Image upload ──
    const dropZone    = document.getElementById('dropZone');
    const fileInput   = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg  = document.getElementById('previewImg');
    const fileName    = document.getElementById('fileName');
    const maxSize     = 5 * 1024 * 1024;

    function handleFile(file) {
        if (!file.type.startsWith('image/')) { alert('Please select an image file'); return; }
        if (file.size > maxSize) { alert('File size must be less than 5MB'); return; }
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            fileName.textContent = `File: ${file.name} (${(file.size/1024).toFixed(2)} KB)`;
            imagePreview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    fileInput.addEventListener('change', function (e) { if (e.target.files[0]) handleFile(e.target.files[0]); });
    dropZone.addEventListener('dragover', function (e) { e.preventDefault(); dropZone.classList.add('border-blue-500', 'bg-blue-50'); });
    dropZone.addEventListener('dragleave', function () { dropZone.classList.remove('border-blue-500', 'bg-blue-50'); });
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
        if (e.dataTransfer.files[0]) { fileInput.files = e.dataTransfer.files; handleFile(e.dataTransfer.files[0]); }
    });
});
</script>
@endsection