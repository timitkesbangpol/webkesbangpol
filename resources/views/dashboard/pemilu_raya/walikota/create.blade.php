@extends('dashboard.layouts.app')

@section('title', 'Tambah Paslon Walikota Baru')

@section('content')
<div class="container-fluid form-page-modern">
    {{-- Breadcrumb Navigation --}}
    <nav class="breadcrumb-modern mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pemilu-raya.dashboard') }}">Pemilu Raya</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pemilu.walikota.index') }}">Pilwalkot</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Paslon</li>
        </ol>
    </nav>

    {{-- Modern Page Header --}}
    <header class="form-header-modern mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <span class="form-header-eyebrow">PILKADA &amp; PILWALKOT KOTA BANDUNG</span>
                <h1 class="form-header-title">Tambah Paslon Walikota &amp; Wakil Walikota</h1>
                <p class="form-header-subtitle">Daftarkan pasangan calon walikota dan wakil walikota Kota Bandung lengkap dengan nomor urut, partai pengusung, profil kandidat, dan visi misi.</p>
            </div>
            <div>
                <a href="{{ route('admin.pemilu.walikota.index') }}" class="btn-back-modern">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </header>

    {{-- Validation Error Alerts --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 14px;">
            <div class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="fas fa-triangle-exclamation fs-5"></i> Terdapat kesalahan pada formulir:
            </div>
            <ul class="mb-0 ps-4 small mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.pemilu.walikota.store') }}" method="POST" enctype="multipart/form-data" id="form-walikota">
        @csrf

        {{-- SECTION 1: DATA UMUM PASLON --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge amber">
                        <i class="fas fa-city"></i>
                    </div>
                    <div>
                        <h2 class="section-title">1. Informasi Umum Pasangan Calon</h2>
                        <p class="section-subtitle">Nomor urut penetapan KPU Kota Bandung, tahun periode pemilu, dan koalisi partai politik pengusung.</p>
                    </div>
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small d-none d-sm-inline-block">
                    <i class="fas fa-asterisk text-danger me-1"></i> Data Wajib
                </span>
            </div>
            <div class="modern-section-body">
                <div class="row g-3">
                    {{-- Nomor Urut --}}
                    <div class="col-md-4">
                        <div class="form-group-modern mb-0">
                            <label for="no_urut" class="form-label-modern">
                                <span>Nomor Urut Paslon <span class="required-mark">*</span></span>
                                <span class="optional-hint">Angka 1, 2, dsb.</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-hashtag input-icon-prefix"></i>
                                <input type="number" 
                                       name="no_urut" 
                                       id="no_urut" 
                                       class="form-control-modern @error('no_urut') is-invalid @enderror" 
                                       value="{{ old('no_urut') }}" 
                                       placeholder="Contoh: 1" 
                                       required>
                            </div>
                            @error('no_urut')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Tahun Pemilu --}}
                    <div class="col-md-4">
                        <div class="form-group-modern mb-0">
                            <label for="tahun_pemilu" class="form-label-modern">
                                <span>Tahun Pemilu <span class="required-mark">*</span></span>
                                <span class="optional-hint">Tahun pelaksanaan</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-calendar input-icon-prefix"></i>
                                <input type="number" 
                                       name="tahun_pemilu" 
                                       id="tahun_pemilu" 
                                       class="form-control-modern @error('tahun_pemilu') is-invalid @enderror" 
                                       value="{{ old('tahun_pemilu', date('Y')) }}" 
                                       placeholder="Contoh: 2024" 
                                       required>
                            </div>
                            @error('tahun_pemilu')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Partai / Gabungan Partai Pengusung --}}
                    <div class="col-md-4">
                        <div class="form-group-modern mb-0">
                            <label for="partai_pengusung" class="form-label-modern">
                                <span>Partai / Koalisi Pengusung <span class="required-mark">*</span></span>
                                <span class="optional-hint">Partai pendukung</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-flag input-icon-prefix"></i>
                                <input type="text" 
                                       name="partai_pengusung" 
                                       id="partai_pengusung" 
                                       class="form-control-modern @error('partai_pengusung') is-invalid @enderror" 
                                       value="{{ old('partai_pengusung') }}" 
                                       placeholder="Contoh: PKS, Gerindra, NasDem, dll." 
                                       required 
                                       autocomplete="off">
                            </div>
                            @error('partai_pengusung')
                                <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 2: BIODATA CALON WALIKOTA & WAKIL WALIKOTA --}}
        <div class="row g-4 mb-4">
            {{-- KOLOM KIRI: CALON WALIKOTA --}}
            <div class="col-lg-6">
                <div class="candidate-card-modern">
                    <div class="candidate-card-header">
                        <span class="candidate-role-badge walikota">
                            <i class="fas fa-city"></i> Calon Walikota
                        </span>
                        <span class="text-muted small fw-semibold">Kandidat Utama</span>
                    </div>

                    {{-- Foto Calon Walikota with Live Avatar Preview --}}
                    <div class="form-group-modern mb-3">
                        <label class="form-label-modern">
                            <span>Foto Calon Walikota</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <div class="image-upload-card">
                            <div class="image-upload-content">
                                <div class="image-preview-thumbnail avatar" id="walikota-preview-box">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div class="image-upload-details">
                                    <label for="capres_foto" class="upload-btn-label">
                                        <i class="fas fa-camera"></i> Pilih Foto Calon Walikota
                                    </label>
                                    <input type="file" 
                                           class="d-none @error('capres_foto') is-invalid @enderror" 
                                           id="capres_foto" 
                                           name="capres_foto" 
                                           accept=".jpg,.jpeg,.png,.webp">
                                    <p class="upload-helper" id="walikota-file-text">Format JPG/PNG/WEBP resmi portrait.</p>
                                </div>
                            </div>
                        </div>
                        @error('capres_foto')
                            <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Calon Walikota --}}
                    <div class="form-group-modern">
                        <label for="capres_nama" class="form-label-modern">
                            <span>Nama Lengkap Calon Walikota <span class="required-mark">*</span></span>
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-user input-icon-prefix"></i>
                            <input type="text" 
                                   name="capres_nama" 
                                   id="capres_nama" 
                                   class="form-control-modern @error('capres_nama') is-invalid @enderror" 
                                   value="{{ old('capres_nama') }}" 
                                   placeholder="Nama lengkap beserta gelar" 
                                   required 
                                   autocomplete="off">
                        </div>
                        @error('capres_nama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tempat & Tanggal Lahir --}}
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <div class="form-group-modern mb-0">
                                <label for="capres_tempat_lahir" class="form-label-modern">
                                    <span>Tempat Lahir <span class="required-mark">*</span></span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-map-marker-alt input-icon-prefix"></i>
                                    <input type="text" 
                                           name="capres_tempat_lahir" 
                                           id="capres_tempat_lahir" 
                                           class="form-control-modern @error('capres_tempat_lahir') is-invalid @enderror" 
                                           value="{{ old('capres_tempat_lahir') }}" 
                                           placeholder="Kota kelahiran" 
                                           required>
                                </div>
                                @error('capres_tempat_lahir') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-modern mb-0">
                                <label for="capres_tanggal_lahir" class="form-label-modern">
                                    <span>Tanggal Lahir <span class="required-mark">*</span></span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-calendar-day input-icon-prefix"></i>
                                    <input type="date" 
                                           name="capres_tanggal_lahir" 
                                           id="capres_tanggal_lahir" 
                                           class="form-control-modern @error('capres_tanggal_lahir') is-invalid @enderror" 
                                           value="{{ old('capres_tanggal_lahir') }}" 
                                           required>
                                </div>
                                @error('capres_tanggal_lahir') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="form-group-modern">
                        <label for="capres_jenis_kelamin" class="form-label-modern">
                            <span>Jenis Kelamin <span class="required-mark">*</span></span>
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-venus-mars input-icon-prefix"></i>
                            <select name="capres_jenis_kelamin" id="capres_jenis_kelamin" class="form-select-modern @error('capres_jenis_kelamin') is-invalid @enderror" required>
                                <option value="Laki-laki" {{ old('capres_jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('capres_jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('capres_jenis_kelamin') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Riwayat Pendidikan --}}
                    <div class="form-group-modern">
                        <label for="capres_riwayat_pendidikan" class="form-label-modern">
                            <span>Riwayat Pendidikan</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <textarea name="capres_riwayat_pendidikan" 
                                  id="capres_riwayat_pendidikan" 
                                  class="form-control-modern" 
                                  rows="3" 
                                  placeholder="Jenjang pendidikan dan almamater...">{{ old('capres_riwayat_pendidikan') }}</textarea>
                    </div>

                    {{-- Riwayat Pekerjaan --}}
                    <div class="form-group-modern mb-0">
                        <label for="capres_riwayat_pekerjaan" class="form-label-modern">
                            <span>Riwayat Pekerjaan / Karir</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <textarea name="capres_riwayat_pekerjaan" 
                                  id="capres_riwayat_pekerjaan" 
                                  class="form-control-modern" 
                                  rows="3" 
                                  placeholder="Jabatan atau rekam jejak karir sebelumnya...">{{ old('capres_riwayat_pekerjaan') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: CALON WAKIL WALIKOTA --}}
            <div class="col-lg-6">
                <div class="candidate-card-modern">
                    <div class="candidate-card-header">
                        <span class="candidate-role-badge wakilwalikota">
                            <i class="fas fa-user-shield"></i> Calon Wakil Walikota
                        </span>
                        <span class="text-muted small fw-semibold">Pendamping</span>
                    </div>

                    {{-- Foto Wakil Walikota with Live Avatar Preview --}}
                    <div class="form-group-modern mb-3">
                        <label class="form-label-modern">
                            <span>Foto Calon Wakil Walikota</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <div class="image-upload-card">
                            <div class="image-upload-content">
                                <div class="image-preview-thumbnail avatar" id="wakilwalikota-preview-box">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div class="image-upload-details">
                                    <label for="cawapres_foto" class="upload-btn-label">
                                        <i class="fas fa-camera"></i> Pilih Foto Wakil Walikota
                                    </label>
                                    <input type="file" 
                                           class="d-none @error('cawapres_foto') is-invalid @enderror" 
                                           id="cawapres_foto" 
                                           name="cawapres_foto" 
                                           accept=".jpg,.jpeg,.png,.webp">
                                    <p class="upload-helper" id="wakilwalikota-file-text">Format JPG/PNG/WEBP resmi portrait.</p>
                                </div>
                            </div>
                        </div>
                        @error('cawapres_foto')
                            <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Calon Wakil Walikota --}}
                    <div class="form-group-modern">
                        <label for="cawapres_nama" class="form-label-modern">
                            <span>Nama Lengkap Calon Wakil Walikota</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-user input-icon-prefix"></i>
                            <input type="text" 
                                   name="cawapres_nama" 
                                   id="cawapres_nama" 
                                   class="form-control-modern @error('cawapres_nama') is-invalid @enderror" 
                                   value="{{ old('cawapres_nama') }}" 
                                   placeholder="Nama lengkap beserta gelar" 
                                   autocomplete="off">
                        </div>
                        @error('cawapres_nama') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Tempat & Tanggal Lahir --}}
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <div class="form-group-modern mb-0">
                                <label for="cawapres_tempat_lahir" class="form-label-modern">
                                    <span>Tempat Lahir</span>
                                    <span class="optional-hint">(opsional)</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-map-marker-alt input-icon-prefix"></i>
                                    <input type="text" 
                                           name="cawapres_tempat_lahir" 
                                           id="cawapres_tempat_lahir" 
                                           class="form-control-modern @error('cawapres_tempat_lahir') is-invalid @enderror" 
                                           value="{{ old('cawapres_tempat_lahir') }}" 
                                           placeholder="Kota kelahiran">
                                </div>
                                @error('cawapres_tempat_lahir') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group-modern mb-0">
                                <label for="cawapres_tanggal_lahir" class="form-label-modern">
                                    <span>Tanggal Lahir</span>
                                    <span class="optional-hint">(opsional)</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-calendar-day input-icon-prefix"></i>
                                    <input type="date" 
                                           name="cawapres_tanggal_lahir" 
                                           id="cawapres_tanggal_lahir" 
                                           class="form-control-modern @error('cawapres_tanggal_lahir') is-invalid @enderror" 
                                           value="{{ old('cawapres_tanggal_lahir') }}">
                                </div>
                                @error('cawapres_tanggal_lahir') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="form-group-modern">
                        <label for="cawapres_jenis_kelamin" class="form-label-modern">
                            <span>Jenis Kelamin</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-venus-mars input-icon-prefix"></i>
                            <select name="cawapres_jenis_kelamin" id="cawapres_jenis_kelamin" class="form-select-modern @error('cawapres_jenis_kelamin') is-invalid @enderror">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('cawapres_jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('cawapres_jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('cawapres_jenis_kelamin') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    {{-- Riwayat Pendidikan --}}
                    <div class="form-group-modern">
                        <label for="cawapres_riwayat_pendidikan" class="form-label-modern">
                            <span>Riwayat Pendidikan</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <textarea name="cawapres_riwayat_pendidikan" 
                                  id="cawapres_riwayat_pendidikan" 
                                  class="form-control-modern" 
                                  rows="3" 
                                  placeholder="Jenjang pendidikan dan almamater...">{{ old('cawapres_riwayat_pendidikan') }}</textarea>
                    </div>

                    {{-- Riwayat Pekerjaan --}}
                    <div class="form-group-modern mb-0">
                        <label for="cawapres_riwayat_pekerjaan" class="form-label-modern">
                            <span>Riwayat Pekerjaan / Karir</span>
                            <span class="optional-hint">(opsional)</span>
                        </label>
                        <textarea name="cawapres_riwayat_pekerjaan" 
                                  id="cawapres_riwayat_pekerjaan" 
                                  class="form-control-modern" 
                                  rows="3" 
                                  placeholder="Jabatan atau rekam jejak karir sebelumnya...">{{ old('cawapres_riwayat_pekerjaan') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 3: VISI, MISI & TOTAL PEROLEHAN SUARA --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge green">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div>
                        <h2 class="section-title">3. Visi, Misi &amp; Perolehan Suara</h2>
                        <p class="section-subtitle">Visi pembangunan Kota Bandung, misi program kerja, serta perolehan suara paslon.</p>
                    </div>
                </div>
            </div>
            <div class="modern-section-body">
                <div class="row g-4">
                    {{-- Kolom Visi & Misi --}}
                    <div class="col-lg-8">
                        <div class="form-group-modern mb-3">
                            <label for="visi" class="form-label-modern">
                                <span>Visi Pembangunan Kota Bandung</span>
                                <span class="optional-hint">(opsional)</span>
                            </label>
                            <textarea name="visi" 
                                      id="visi" 
                                      class="form-control-modern @error('visi') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Tuliskan rumusan visi pasangan calon walikota...">{{ old('visi') }}</textarea>
                            @error('visi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group-modern mb-0">
                            <label for="misi" class="form-label-modern">
                                <span>Misi &amp; Program Prioritas Kota</span>
                                <span class="optional-hint">(opsional)</span>
                            </label>
                            <textarea name="misi" 
                                      id="misi" 
                                      class="form-control-modern @error('misi') is-invalid @enderror" 
                                      rows="6" 
                                      placeholder="Uraikan program kerja prioritas untuk masyarakat Kota Bandung...">{{ old('misi') }}</textarea>
                            @error('misi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Kolom Suara --}}
                    <div class="col-lg-4">
                        <div class="p-3 bg-light rounded-4 border h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fas fa-check-to-slot text-warning fs-5"></i>
                                    <h4 class="h6 fw-bold mb-0 text-dark">Total Perolehan Suara</h4>
                                </div>
                                <p class="text-muted small mb-3">Masukkan total suara sah di seluruh TPS Kota Bandung. Format ribuan diterapkan otomatis.</p>
                                
                                <div class="form-group-modern mb-0">
                                    <label for="total_suara" class="form-label-modern">
                                        <span>Jumlah Suara Sah</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-calculator input-icon-prefix"></i>
                                        <input type="text" 
                                               name="total_suara" 
                                               id="total_suara" 
                                               class="form-control-modern number-format fs-5 fw-bold text-dark @error('total_suara') is-invalid @enderror" 
                                               value="{{ old('total_suara', 0) }}" 
                                               placeholder="0">
                                    </div>
                                    @error('total_suara') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top text-muted small">
                                <i class="fas fa-shield-halved text-success me-1"></i> Data hasil suara dapat diperbarui berkala saat rekapitulasi KPU.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ELEVATED ACTION BAR --}}
        <div class="form-actions-card">
            <div class="form-actions-info">
                <i class="fas fa-circle-info"></i>
                <span>Pastikan nomor urut, tahun pemilu, dan nama Calon Walikota sudah terisi sebelum menyimpan.</span>
            </div>
            <div class="form-actions-buttons">
                <a href="{{ route('admin.pemilu.walikota.index') }}" class="btn-form-reset">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-form-submit">
                    <i class="fas fa-save"></i> Simpan Data Paslon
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
        // Number format handler
        function formatNumber(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value) {
                input.value = new Intl.NumberFormat('id-ID').format(value);
            } else {
                input.value = '';
            }
        }
        
        document.querySelectorAll('.number-format').forEach(input => {
            input.addEventListener('keyup', function() {
                formatNumber(this);
            });
            formatNumber(input);
        });

        // Live image previews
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
                                txt.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                                txt.classList.add('text-success', 'fw-semibold');
                            }
                        };

                        reader.readAsDataURL(file);
                    } else {
                        box.innerHTML = `<i class="${defaultIcon}"></i>`;
                        if (txt) {
                            txt.textContent = 'Format JPG/PNG/WEBP resmi portrait.';
                            txt.classList.remove('text-success', 'fw-semibold');
                        }
                    }
                });
            }
        }

        setupLivePreview('capres_foto', 'walikota-preview-box', 'walikota-file-text', 'fas fa-user-tie');
        setupLivePreview('cawapres_foto', 'wakilwalikota-preview-box', 'wakilwalikota-file-text', 'fas fa-user-tie');
    });
</script>
@endpush
