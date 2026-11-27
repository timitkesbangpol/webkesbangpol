@extends('dashboard.layouts.app')

@section('title', 'Tambah Mitra Lembaga')

@section('content')
<div class="container-fluid form-page-modern">
    {{-- Breadcrumb Navigation --}}
    <nav class="breadcrumb-modern mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('mitras.index') }}">Mitra Lembaga</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Mitra</li>
        </ol>
    </nav>

    {{-- Modern Page Header --}}
    <header class="form-header-modern mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <span class="form-header-eyebrow">KEMITRAAN &amp; LEMBAGA STRATEGIS</span>
                <h1 class="form-header-title">Tambah Mitra Lembaga Baru</h1>
                <p class="form-header-subtitle">Daftarkan mitra kerja baru Bakesbangpol lengkap dengan kategori, logo, pimpinan, dan deskripsi tugas kelembagaan.</p>
            </div>
            <div>
                <a href="{{ route('mitras.index') }}" class="btn-back-modern">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </header>

    {{-- Validation Error Alerts --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 14px;">
            <div class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="fas fa-triangle-exclamation fs-5"></i> Terdapat kesalahan pada pengisian form:
            </div>
            <ul class="mb-0 ps-4 small mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('mitras.store') }}" method="POST" enctype="multipart/form-data" id="form-tambah-mitra">
        @csrf

        {{-- SECTION 1: IDENTITAS & KATEGORI LEMBAGA --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge red">
                        <i class="fas fa-building-columns"></i>
                    </div>
                    <div>
                        <h2 class="section-title">1. Identitas &amp; Kategori Lembaga</h2>
                        <p class="section-subtitle">Pilih rumpun kemitraan dan cantumkan nama resmi serta lambang/logo lembaga.</p>
                    </div>
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small d-none d-sm-inline-block">
                    <i class="fas fa-asterisk text-danger me-1"></i> Wajib: Kategori &amp; Nama
                </span>
            </div>
            <div class="modern-section-body">
                <div class="row g-3">
                    {{-- Kategori Mitra --}}
                    <div class="col-lg-6">
                        <div class="form-group-modern mb-2">
                            <label for="kategori_mitra" class="form-label-modern">
                                <span>Kategori Mitra <span class="required-mark">*</span></span>
                                <span class="optional-hint">Pilih salah satu</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-network-wired input-icon-prefix"></i>
                                <select name="kategori_mitra" id="kategori_mitra" class="form-select-modern @error('kategori_mitra') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('kategori_mitra') ? '' : 'selected' }}>Pilih Kategori Kemitraan</option>
                                    <option value="FORKOPIMDA" {{ old('kategori_mitra') == 'FORKOPIMDA' ? 'selected' : '' }}>FORKOPIMDA (Forum Komunikasi Pimpinan Daerah)</option>
                                    <option value="KPU" {{ old('kategori_mitra') == 'KPU' ? 'selected' : '' }}>KPU (Komisi Pemilihan Umum)</option>
                                    <option value="BAWASLU" {{ old('kategori_mitra') == 'BAWASLU' ? 'selected' : '' }}>BAWASLU (Badan Pengawas Pemilu)</option>
                                    <option value="BNN" {{ old('kategori_mitra') == 'BNN' ? 'selected' : '' }}>BNN (Badan Narkotika Nasional)</option>
                                    <option value="PARPOL" {{ old('kategori_mitra') == 'PARPOL' ? 'selected' : '' }}>PARPOL (Partai Politik)</option>
                                    <option value="FKDM" {{ old('kategori_mitra') == 'FKDM' ? 'selected' : '' }}>FKDM (Forum Kewaspadaan Dini Masyarakat)</option>
                                    <option value="FKUB" {{ old('kategori_mitra') == 'FKUB' ? 'selected' : '' }}>FKUB (Forum Kerukunan Umat Beragama)</option>
                                    <option value="FPK" {{ old('kategori_mitra') == 'FPK' ? 'selected' : '' }}>FPK (Forum Pembauran Kebangsaan)</option>
                                </select>
                            </div>
                            @error('kategori_mitra')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Quick category chips --}}
                        <div class="quick-chips-wrapper mt-2">
                            <span class="quick-chips-label"><i class="fas fa-bolt me-1"></i>Pilih Cepat:</span>
                            @foreach(['FORKOPIMDA', 'KPU', 'BAWASLU', 'BNN', 'PARPOL', 'FKDM', 'FKUB', 'FPK'] as $kat)
                                <button type="button" class="quick-chip {{ old('kategori_mitra') == $kat ? 'active' : '' }}" data-target="#kategori_mitra" data-value="{{ $kat }}">{{ $kat }}</button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Nama Lembaga --}}
                    <div class="col-lg-6">
                        <div class="form-group-modern">
                            <label for="nama_lembaga" class="form-label-modern">
                                <span>Nama Lembaga / Instansi <span class="required-mark">*</span></span>
                                <span class="optional-hint">Min. 5 karakter</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-landmark input-icon-prefix"></i>
                                <input type="text" 
                                       class="form-control-modern @error('nama_lembaga') is-invalid @enderror" 
                                       id="nama_lembaga" 
                                       name="nama_lembaga" 
                                       value="{{ old('nama_lembaga') }}" 
                                       placeholder="Contoh: Komisi Pemilihan Umum Kota Bandung" 
                                       required 
                                       autocomplete="off">
                            </div>
                            @error('nama_lembaga')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Logo Lembaga Upload with Live Preview --}}
                    <div class="col-12 mt-2">
                        <div class="form-group-modern mb-0">
                            <label class="form-label-modern">
                                <span>Logo / Lambang Lembaga</span>
                                <span class="optional-hint">Format: JPG, PNG, WEBP (Maks. 5MB)</span>
                            </label>
                            <div class="image-upload-card">
                                <div class="image-upload-content">
                                    <div class="image-preview-thumbnail" id="logo-preview-box">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    <div class="image-upload-details">
                                        <label for="logo_lembaga" class="upload-btn-label">
                                            <i class="fas fa-cloud-arrow-up"></i> Pilih File Logo
                                        </label>
                                        <input type="file" 
                                               class="d-none @error('logo_lembaga') is-invalid @enderror" 
                                               id="logo_lembaga" 
                                               name="logo_lembaga" 
                                               accept=".jpg,.jpeg,.png,.webp">
                                        <p class="upload-helper" id="logo-filename-text">Belum ada logo dipilih. Klik tombol di atas untuk memilih berkas gambar.</p>
                                    </div>
                                </div>
                            </div>
                            @error('logo_lembaga')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 2: PIMPINAN & KONTAK LEMBAGA --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge green">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div>
                        <h2 class="section-title">2. Pimpinan &amp; Kontak Resmi</h2>
                        <p class="section-subtitle">Nama pimpinan/ketua lembaga, foto profil pejabat, serta nomor kontak koordinasi.</p>
                    </div>
                </div>
            </div>
            <div class="modern-section-body">
                <div class="row g-3">
                    {{-- Nama Ketua --}}
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="ketua" class="form-label-modern">
                                <span>Nama Ketua / Pimpinan</span>
                                <span class="optional-hint">(opsional)</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user input-icon-prefix"></i>
                                <input type="text" 
                                       class="form-control-modern @error('ketua') is-invalid @enderror" 
                                       id="ketua" 
                                       name="ketua" 
                                       value="{{ old('ketua') }}" 
                                       placeholder="Nama lengkap beserta gelar (jika ada)" 
                                       autocomplete="off">
                            </div>
                            @error('ketua')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Kontak --}}
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="kontak" class="form-label-modern">
                                <span>Kontak Telepon / Email</span>
                                <span class="optional-hint">(opsional)</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-phone input-icon-prefix"></i>
                                <input type="text" 
                                       class="form-control-modern @error('kontak') is-invalid @enderror" 
                                       id="kontak" 
                                       name="kontak" 
                                       value="{{ old('kontak') }}" 
                                       placeholder="Contoh: (022) 1234567 / info@lembaga.go.id" 
                                       autocomplete="off">
                            </div>
                            @error('kontak')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Foto Ketua Upload with Circular Avatar Preview --}}
                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label-modern">
                                <span>Foto Pimpinan / Ketua</span>
                                <span class="optional-hint">Format: JPG, PNG, WEBP (Maks. 5MB)</span>
                            </label>
                            <div class="image-upload-card">
                                <div class="image-upload-content">
                                    <div class="image-preview-thumbnail avatar" id="foto-preview-box">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="image-upload-details">
                                        <label for="foto_ketua" class="upload-btn-label">
                                            <i class="fas fa-camera"></i> Pilih Foto Pimpinan
                                        </label>
                                        <input type="file" 
                                               class="d-none @error('foto_ketua') is-invalid @enderror" 
                                               id="foto_ketua" 
                                               name="foto_ketua" 
                                               accept=".jpg,.jpeg,.png,.webp">
                                        <p class="upload-helper" id="foto-filename-text">Belum ada foto dipilih. Disarankan foto portrait resmi atau formal.</p>
                                    </div>
                                </div>
                            </div>
                            @error('foto_ketua')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 3: ALAMAT & DESKRIPSI LEMBAGA --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge blue">
                        <i class="fas fa-map-location-dot"></i>
                    </div>
                    <div>
                        <h2 class="section-title">3. Alamat Domisili &amp; Profil Tugas</h2>
                        <p class="section-subtitle">Rincian lokasi kantor sekretariat dan uraian tugas atau profil kemitraan lembaga.</p>
                    </div>
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small d-none d-sm-inline-block">
                    <i class="fas fa-asterisk text-danger me-1"></i> Wajib diisi: Alamat &amp; Deskripsi
                </span>
            </div>
            <div class="modern-section-body">
                <div class="row g-4">
                    {{-- Alamat --}}
                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label for="editor1" class="form-label-modern">
                                <span>Alamat Lengkap Kantor / Sekretariat <span class="required-mark">*</span></span>
                                <span class="optional-hint">Min. 10 karakter</span>
                            </label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                      name="alamat" 
                                      id="editor1" 
                                      rows="5" 
                                      placeholder="Masukkan alamat lengkap kantor lembaga...">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label for="editor2" class="form-label-modern">
                                <span>Deskripsi &amp; Profil Kemitraan Lembaga <span class="required-mark">*</span></span>
                                <span class="optional-hint">Min. 10 karakter</span>
                            </label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      name="deskripsi" 
                                      id="editor2" 
                                      rows="6" 
                                      placeholder="Tuliskan uraian profil singkat lembaga, bidang kerja sama, serta peran strategisnya...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ELEVATED ACTION BAR --}}
        <div class="form-actions-card">
            <div class="form-actions-info">
                <i class="fas fa-circle-check"></i>
                <span>Pastikan data kategori, nama lembaga, alamat, dan deskripsi sudah terisi sebelum menyimpan.</span>
            </div>
            <div class="form-actions-buttons">
                <button type="reset" class="btn-form-reset" id="btn-reset-mitra">
                    <i class="fas fa-rotate-left"></i> Reset Form
                </button>
                <button type="submit" class="btn-form-submit">
                    <i class="fas fa-save"></i> Simpan Data Mitra
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-crud.css') }}?v=4.2">
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Quick Chips for Kategori
        const quickChips = document.querySelectorAll('.quick-chip');
        quickChips.forEach(chip => {
            chip.addEventListener('click', function(e) {
                e.preventDefault();
                const targetSelector = this.getAttribute('data-target');
                const val = this.getAttribute('data-value');
                const targetInput = document.querySelector(targetSelector);
                if (targetInput) {
                    targetInput.value = val;
                    targetInput.dispatchEvent(new Event('change', { bubbles: true }));

                    const parent = this.closest('.quick-chips-wrapper');
                    if (parent) {
                        parent.querySelectorAll('.quick-chip').forEach(c => c.classList.remove('active'));
                        this.classList.add('active');
                    }
                }
            });
        });

        // Sync dropdown selection with quick chips
        const kategoriSelect = document.getElementById('kategori_mitra');
        if (kategoriSelect) {
            kategoriSelect.addEventListener('change', function() {
                const val = this.value;
                document.querySelectorAll('.quick-chip').forEach(c => {
                    if (c.getAttribute('data-value') === val) {
                        c.classList.add('active');
                    } else {
                        c.classList.remove('active');
                    }
                });
            });
        }

        // Live Image Preview Function
        function setupLivePreview(inputId, previewBoxId, textId, defaultIcon) {
            const input = document.getElementById(inputId);
            const box = document.getElementById(previewBoxId);
            const txt = document.getElementById(textId);

            if (input && box) {
                input.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            box.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:100%; height:100%; object-fit:cover;">`;
                            if (txt) {
                                txt.textContent = `File terpilih: ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                                txt.classList.add('text-success', 'fw-semibold');
                            }
                        };

                        reader.readAsDataURL(file);
                    } else {
                        box.innerHTML = `<i class="${defaultIcon}"></i>`;
                        if (txt) {
                            txt.textContent = 'Belum ada file dipilih.';
                            txt.classList.remove('text-success', 'fw-semibold');
                        }
                    }
                });
            }
        }

        setupLivePreview('logo_lembaga', 'logo-preview-box', 'logo-filename-text', 'fas fa-image');
        setupLivePreview('foto_ketua', 'foto-preview-box', 'foto-filename-text', 'fas fa-user');

        // Reset Handler
        const btnReset = document.getElementById('btn-reset-mitra');
        if (btnReset) {
            btnReset.addEventListener('click', function() {
                setTimeout(() => {
                    document.querySelectorAll('.quick-chip').forEach(c => c.classList.remove('active'));
                    const logoBox = document.getElementById('logo-preview-box');
                    if (logoBox) logoBox.innerHTML = '<i class="fas fa-image"></i>';
                    const fotoBox = document.getElementById('foto-preview-box');
                    if (fotoBox) fotoBox.innerHTML = '<i class="fas fa-user"></i>';
                    const logoTxt = document.getElementById('logo-filename-text');
                    if (logoTxt) {
                        logoTxt.textContent = 'Belum ada logo dipilih.';
                        logoTxt.classList.remove('text-success', 'fw-semibold');
                    }
                    const fotoTxt = document.getElementById('foto-filename-text');
                    if (fotoTxt) {
                        fotoTxt.textContent = 'Belum ada foto dipilih.';
                        fotoTxt.classList.remove('text-success', 'fw-semibold');
                    }
                }, 50);
            });
        }
    });
</script>
@endpush
