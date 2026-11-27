@extends('dashboard.layouts.app')

@section('title', 'Tambah Calon Legislatif Baru')

@section('content')
<div class="container-fluid form-page-modern">
    {{-- Breadcrumb Navigation --}}
    <nav class="breadcrumb-modern mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pemilu-raya.dashboard') }}">Pemilu Raya</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pemilu.legislatif.index') }}">Legislatif</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Caleg</li>
        </ol>
    </nav>

    {{-- Modern Page Header --}}
    <header class="form-header-modern mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <span class="form-header-eyebrow">PEMILIHAN LEGISLATIF DPRD KOTA BANDUNG</span>
                <h1 class="form-header-title">Tambah Calon Legislatif Baru</h1>
                <p class="form-header-subtitle">Daftarkan kandidat calon anggota legislatif DPRD Kota Bandung lengkap dengan nomor urut, partai politik, Dapil, dan perolehan suara sah.</p>
            </div>
            <div>
                <a href="{{ route('admin.pemilu.legislatif.index') }}" class="btn-back-modern">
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

    <form action="{{ route('admin.pemilu.legislatif.store') }}" method="POST" enctype="multipart/form-data" id="form-caleg">
        @csrf

        {{-- SECTION 1: PROFIL KANDIDAT CALEG --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge purple">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div>
                        <h2 class="section-title">1. Profil Kandidat Anggota Legislatif</h2>
                        <p class="section-subtitle">Nomor urut caleg, nama lengkap, daerah pemilihan (Dapil), dan jumlah suara sah yang diperoleh.</p>
                    </div>
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small d-none d-sm-inline-block">
                    <i class="fas fa-asterisk text-danger me-1"></i> Data Wajib Caleg
                </span>
            </div>
            <div class="modern-section-body">
                <div class="row g-3">
                    {{-- Nomor Urut --}}
                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label for="no_urut" class="form-label-modern">
                                <span>Nomor Urut <span class="required-mark">*</span></span>
                                <span class="optional-hint">Nomor pada surat suara</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-hashtag input-icon-prefix"></i>
                                <input type="number" 
                                       class="form-control-modern @error('no_urut') is-invalid @enderror" 
                                       id="no_urut" 
                                       name="no_urut" 
                                       value="{{ old('no_urut') }}" 
                                       placeholder="Contoh: 1" 
                                       required>
                            </div>
                            @error('no_urut') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label for="nama_lengkap" class="form-label-modern">
                                <span>Nama Lengkap Kandidat <span class="required-mark">*</span></span>
                                <span class="optional-hint">Sesuai DCT KPU</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user input-icon-prefix"></i>
                                <input type="text" 
                                       class="form-control-modern @error('nama_lengkap') is-invalid @enderror" 
                                       id="nama_lengkap" 
                                       name="nama_lengkap" 
                                       value="{{ old('nama_lengkap') }}" 
                                       placeholder="Nama lengkap kandidat beserta gelar" 
                                       required 
                                       autocomplete="off">
                            </div>
                            @error('nama_lengkap') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label for="jenis_kelamin" class="form-label-modern">
                                <span>Jenis Kelamin <span class="required-mark">*</span></span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-venus-mars input-icon-prefix"></i>
                                <select class="form-select-modern @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            @error('jenis_kelamin') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Daerah Pemilihan (Dapil) --}}
                    <div class="col-md-5">
                        <div class="form-group-modern mb-2">
                            <label for="dapil" class="form-label-modern">
                                <span>Daerah Pemilihan (Dapil) <span class="required-mark">*</span></span>
                                <span class="optional-hint">Contoh: Kota Bandung 1</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-map-location-dot input-icon-prefix"></i>
                                <input type="text" 
                                       class="form-control-modern @error('dapil') is-invalid @enderror" 
                                       id="dapil" 
                                       name="dapil" 
                                       value="{{ old('dapil') }}" 
                                       placeholder="Pilih cepat di bawah atau ketik..." 
                                       required 
                                       autocomplete="off">
                            </div>
                            @error('dapil') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Quick Chips for Dapil --}}
                        <div class="quick-chips-wrapper">
                            <span class="quick-chips-label"><i class="fas fa-bolt me-1"></i>Pilih Dapil:</span>
                            @for($i = 1; $i <= 7; $i++)
                                <button type="button" class="quick-chip" data-target="#dapil" data-value="Kota Bandung {{ $i }}">Dapil {{ $i }}</button>
                            @endfor
                        </div>
                    </div>

                    {{-- Tempat Lahir --}}
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label for="tempat_lahir" class="form-label-modern">
                                <span>Tempat Lahir</span>
                                <span class="optional-hint">(opsional)</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-map-pin input-icon-prefix"></i>
                                <input type="text" 
                                       class="form-control-modern @error('tempat_lahir') is-invalid @enderror" 
                                       id="tempat_lahir" 
                                       name="tempat_lahir" 
                                       value="{{ old('tempat_lahir') }}" 
                                       placeholder="Kota kelahiran kandidat" 
                                       autocomplete="off">
                            </div>
                            @error('tempat_lahir') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Total Suara Sah --}}
                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label for="suara_sah" class="form-label-modern">
                                <span>Total Suara Sah <span class="required-mark">*</span></span>
                                <span class="optional-hint">Hasil rekapitulasi</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-calculator input-icon-prefix"></i>
                                <input type="number" 
                                       class="form-control-modern fw-bold text-dark @error('suara_sah') is-invalid @enderror" 
                                       id="suara_sah" 
                                       name="suara_sah" 
                                       value="{{ old('suara_sah', 0) }}" 
                                       min="0" 
                                       required>
                            </div>
                            @error('suara_sah') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 2: PARTAI POLITIK PENGUSUNG & LOGO --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge blue">
                        <i class="fas fa-flag"></i>
                    </div>
                    <div>
                        <h2 class="section-title">2. Partai Politik Pengusung &amp; Lambang</h2>
                        <p class="section-subtitle">Nama partai politik peserta pemilu dan berkas logo resmi partai.</p>
                    </div>
                </div>
            </div>
            <div class="modern-section-body">
                <div class="row g-3">
                    {{-- Nama Partai --}}
                    <div class="col-lg-6">
                        <div class="form-group-modern mb-2">
                            <label for="nama_partai" class="form-label-modern">
                                <span>Nama Partai Politik <span class="required-mark">*</span></span>
                                <span class="optional-hint">Partai caleg</span>
                            </label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-flag input-icon-prefix"></i>
                                <input type="text" 
                                       class="form-control-modern @error('nama_partai') is-invalid @enderror" 
                                       id="nama_partai" 
                                       name="nama_partai" 
                                       value="{{ old('nama_partai') }}" 
                                       placeholder="Pilih cepat di bawah atau ketik..." 
                                       required 
                                       autocomplete="off">
                            </div>
                            @error('nama_partai') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Quick Chips for Popular Parties --}}
                        <div class="quick-chips-wrapper">
                            <span class="quick-chips-label"><i class="fas fa-bolt me-1"></i>Pilih Partai:</span>
                            @foreach(['PKS', 'Partai Gerindra', 'PDI Perjuangan', 'Partai Golkar', 'Partai NasDem', 'PKB', 'Partai Demokrat', 'PSI', 'PAN'] as $partai)
                                <button type="button" class="quick-chip" data-target="#nama_partai" data-value="{{ $partai }}">{{ $partai }}</button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Upload Logo Partai with Live Preview --}}
                    <div class="col-lg-6">
                        <div class="form-group-modern mb-0">
                            <label class="form-label-modern">
                                <span>Logo Partai Politik</span>
                                <span class="optional-hint">Format JPG/PNG/WEBP (Maks. 2MB)</span>
                            </label>
                            <div class="image-upload-card">
                                <div class="image-upload-content">
                                    <div class="image-preview-thumbnail" id="partai-preview-box">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    <div class="image-upload-details">
                                        <label for="logo_partai" class="upload-btn-label">
                                            <i class="fas fa-cloud-arrow-up"></i> Pilih File Logo
                                        </label>
                                        <input type="file" 
                                               class="d-none @error('logo_partai') is-invalid @enderror" 
                                               id="logo_partai" 
                                               name="logo_partai" 
                                               accept=".jpg,.jpeg,.png,.webp">
                                        <p class="upload-helper" id="partai-file-text">Opsional. Jika partai ini sudah memiliki logo di kandidat lain, logo otomatis terpakai ulang.</p>
                                    </div>
                                </div>
                            </div>
                            @error('logo_partai') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 3: REKAM JEJAK & RIWAYAT KANDIDAT --}}
        <div class="modern-section-card">
            <div class="modern-section-header">
                <div class="section-header-left">
                    <div class="section-icon-badge green">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <h2 class="section-title">3. Rekam Jejak Pendidikan &amp; Karir</h2>
                        <p class="section-subtitle">Riwayat jenjang pendidikan formal serta pengalaman pekerjaan atau organisasi kandidat.</p>
                    </div>
                </div>
            </div>
            <div class="modern-section-body">
                <div class="row g-3">
                    {{-- Riwayat Pendidikan --}}
                    <div class="col-md-6">
                        <div class="form-group-modern mb-0">
                            <label for="riwayat_pendidikan" class="form-label-modern">
                                <span>Riwayat Pendidikan</span>
                                <span class="optional-hint">(opsional)</span>
                            </label>
                            <textarea class="form-control-modern @error('riwayat_pendidikan') is-invalid @enderror" 
                                      id="riwayat_pendidikan" 
                                      name="riwayat_pendidikan" 
                                      rows="4" 
                                      placeholder="Tuliskan riwayat jenjang pendidikan dan universitas/sekolah...">{{ old('riwayat_pendidikan') }}</textarea>
                            @error('riwayat_pendidikan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Riwayat Pekerjaan --}}
                    <div class="col-md-6">
                        <div class="form-group-modern mb-0">
                            <label for="riwayat_pekerjaan" class="form-label-modern">
                                <span>Riwayat Pekerjaan / Karir</span>
                                <span class="optional-hint">(opsional)</span>
                            </label>
                            <textarea class="form-control-modern @error('riwayat_pekerjaan') is-invalid @enderror" 
                                      id="riwayat_pekerjaan" 
                                      name="riwayat_pekerjaan" 
                                      rows="4" 
                                      placeholder="Uraikan pengalaman jabatan, profesi, atau keterlibatan organisasi...">{{ old('riwayat_pekerjaan') }}</textarea>
                            @error('riwayat_pekerjaan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ELEVATED ACTION BAR --}}
        <div class="form-actions-card">
            <div class="form-actions-info">
                <i class="fas fa-circle-info"></i>
                <span>Pastikan nomor urut, nama lengkap, jenis kelamin, dapil, dan suara sah sudah terisi dengan benar.</span>
            </div>
            <div class="form-actions-buttons">
                <a href="{{ route('admin.pemilu.legislatif.index') }}" class="btn-form-reset">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-form-submit">
                    <i class="fas fa-save"></i> Simpan Data Caleg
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
        // Quick Chips Auto-fill
        const quickChips = document.querySelectorAll('.quick-chip');
        quickChips.forEach(chip => {
            chip.addEventListener('click', function(e) {
                e.preventDefault();
                const targetSelector = this.getAttribute('data-target');
                const val = this.getAttribute('data-value');
                const targetInput = document.querySelector(targetSelector);
                if (targetInput) {
                    targetInput.value = val;
                    targetInput.dispatchEvent(new Event('input', { bubbles: true }));

                    const parent = this.closest('.quick-chips-wrapper');
                    if (parent) {
                        parent.querySelectorAll('.quick-chip').forEach(c => c.classList.remove('active'));
                        this.classList.add('active');
                    }
                }
            });
        });

        // Live image preview for Logo Partai
        const logoInput = document.getElementById('logo_partai');
        const logoBox = document.getElementById('partai-preview-box');
        const logoTxt = document.getElementById('partai-file-text');

        if (logoInput && logoBox) {
            logoInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        logoBox.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:100%; height:100%; object-fit:cover;">`;
                        if (logoTxt) {
                            logoTxt.textContent = `Logo terpilih: ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                            logoTxt.classList.add('text-success', 'fw-semibold');
                        }
                    };

                    reader.readAsDataURL(file);
                } else {
                    logoBox.innerHTML = '<i class="fas fa-image"></i>';
                    if (logoTxt) {
                        logoTxt.textContent = 'Opsional. Jika partai ini sudah memiliki logo di kandidat lain, logo otomatis terpakai ulang.';
                        logoTxt.classList.remove('text-success', 'fw-semibold');
                    }
                }
            });
        }
    });
</script>
@endpush