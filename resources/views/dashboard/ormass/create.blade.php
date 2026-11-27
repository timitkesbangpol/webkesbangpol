@extends('dashboard.layouts.app')
@section('title', 'Tambah Organisasi Masyarakat')

@section('content')
<div class="container-fluid ormas-form-page">
    {{-- Breadcrumb Navigation --}}
    <nav class="ormas-breadcrumb-nav mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i> Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('ormass.index') }}">Organisasi Masyarakat</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Organisasi</li>
        </ol>
    </nav>

    {{-- Modern Page Header --}}
    <header class="ormas-form-header mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <span class="ormas-page-eyebrow">ORGANISASI MASYARAKAT</span>
                <h1 class="ormas-page-title">Tambah Organisasi Baru</h1>
                <p class="ormas-page-subtitle">Daftarkan organisasi baru melalui formulir terstruktur interaktif atau unggah berkas data massal via Excel.</p>
            </div>
            <div>
                <a href="{{ route('ormass.index') }}" class="btn-back-outline">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </header>

    {{-- Session Alerts --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-circle-exclamation fs-5"></i>
                <div><strong>Gagal Menyimpan:</strong> {{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 12px;">
            <div class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="fas fa-triangle-exclamation fs-5"></i> Terdapat kesalahan pada pengisian data:
            </div>
            <ul class="mb-0 ps-4 small mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Mode Selector (Replaces rigid toggle switch) --}}
    <section class="mode-selector-wrapper mb-4" aria-label="Pilihan Metode Input">
        <input type="checkbox" id="input-toggle" class="d-none" {{ $errors->has('file') ? 'checked' : '' }}>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="mode-card {{ !$errors->has('file') ? 'active' : '' }}" id="mode-manual-card" role="button" tabindex="0">
                    <div class="mode-icon-box">
                        <i class="fas fa-pen-to-square"></i>
                    </div>
                    <div class="mode-content">
                        <div class="d-flex align-items-center justify-content-between mb-1 flex-wrap gap-1">
                            <span class="mode-title">Input Formulir Manual</span>
                            <span class="mode-badge badge-active" id="badge-manual-status">
                                <i class="fas fa-circle-check me-1"></i> Mode Aktif
                            </span>
                        </div>
                        <p class="mode-desc">Input langsung profil organisasi, susunan 3 pengurus inti (Ketua, Sekretaris, Bendahara), dan dokumen legalitas.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mode-card {{ $errors->has('file') ? 'active' : '' }}" id="mode-excel-card" role="button" tabindex="0">
                    <div class="mode-icon-box excel-icon">
                        <i class="fas fa-file-excel"></i>
                    </div>
                    <div class="mode-content">
                        <div class="d-flex align-items-center justify-content-between mb-1 flex-wrap gap-1">
                            <span class="mode-title">Unggah Berkas Excel</span>
                            <span class="mode-badge badge-excel" id="badge-excel-status">
                                <i class="fas fa-cloud-arrow-up me-1"></i> Impor Massal
                            </span>
                        </div>
                        <p class="mode-desc">Unggah data organisasi dalam jumlah banyak menggunakan spreadsheet (.xlsx / .xls) sesuai template resmi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================= --}}
    {{-- 1. MANUAL INPUT FORM CONTAINER --}}
    {{-- ================================================================= --}}
    <div id="manual-input-form" class="tab-fade-in" style="{{ $errors->has('file') ? 'display: none;' : 'display: block;' }}">
        <form action="{{ route('ormass.inputmanualstore') }}" method="POST" id="form-manual-ormas">
            @csrf

            {{-- SECTION 1: IDENTITAS ORGANISASI --}}
            <div class="modern-section-card">
                <div class="modern-section-header">
                    <div class="section-header-left">
                        <div class="section-icon-badge red">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <div>
                            <h2 class="section-title">1. Identitas &amp; Profil Organisasi</h2>
                            <p class="section-subtitle">Informasi pokok seputar nama resmi lembaga, bidang fokus kegiatan, dan sekretariat.</p>
                        </div>
                    </div>
                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small d-none d-sm-inline-block">
                        <i class="fas fa-asterisk text-danger me-1"></i> Wajib diisi: Nama
                    </span>
                </div>
                <div class="modern-section-body">
                    <div class="row g-3">
                        {{-- Nama Organisasi --}}
                        <div class="col-lg-7">
                            <div class="form-group-modern">
                                <label for="nama_organisasi" class="form-label-modern">
                                    <span>Nama Organisasi <span class="required-mark">*</span></span>
                                    <span class="optional-hint">Harus sesuai nama resmi</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-building input-icon-prefix"></i>
                                    <input type="text" 
                                           class="form-control-modern @error('nama_organisasi') is-invalid @enderror" 
                                           id="nama_organisasi" 
                                           name="nama_organisasi" 
                                           placeholder="Contoh: Forum Pemuda Pelopor Kota Bandung" 
                                           value="{{ old('nama_organisasi') }}" 
                                           required 
                                           autocomplete="off">
                                </div>
                                @error('nama_organisasi')
                                    <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Bidang Organisasi --}}
                        <div class="col-lg-5">
                            <div class="form-group-modern">
                                <label for="bidang" class="form-label-modern">
                                    <span>Bidang Gerak / Fokus</span>
                                    <span class="optional-hint">(opsional)</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-layer-group input-icon-prefix"></i>
                                    <input type="text" 
                                           class="form-control-modern @error('bidang') is-invalid @enderror" 
                                           id="bidang" 
                                           name="bidang" 
                                           placeholder="Pilih cepat di bawah atau ketik..." 
                                           value="{{ old('bidang') }}" 
                                           autocomplete="off">
                                </div>
                                @error('bidang')
                                    <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Quick Chips for Bidang --}}
                        <div class="col-12 mt-0">
                            <div class="quick-chips-wrapper">
                                <span class="quick-chips-label"><i class="fas fa-tags me-1"></i>Pilihan Cepat Bidang:</span>
                                <button type="button" class="quick-chip" data-target="#bidang" data-value="Keagamaan">Keagamaan</button>
                                <button type="button" class="quick-chip" data-target="#bidang" data-value="Sosial Kemasyarakatan">Sosial Kemasyarakatan</button>
                                <button type="button" class="quick-chip" data-target="#bidang" data-value="Kepemudaan &amp; Olahraga">Kepemudaan &amp; Olahraga</button>
                                <button type="button" class="quick-chip" data-target="#bidang" data-value="Pendidikan &amp; Kebudayaan">Pendidikan &amp; Kebudayaan</button>
                                <button type="button" class="quick-chip" data-target="#bidang" data-value="Lingkungan Hidup">Lingkungan Hidup</button>
                                <button type="button" class="quick-chip" data-target="#bidang" data-value="Hukum, HAM &amp; Advokasi">Hukum &amp; HAM</button>
                                <button type="button" class="quick-chip" data-target="#bidang" data-value="Ekonomi &amp; Kewirausahaan">Ekonomi / UMKM</button>
                            </div>
                        </div>

                        {{-- Alamat Sekretariat --}}
                        <div class="col-12">
                            <div class="form-group-modern mb-1">
                                <label for="editor" class="form-label-modern">
                                    <span>Alamat Lengkap Sekretariat</span>
                                    <span class="optional-hint">(opsional)</span>
                                </label>
                                @php
                                    $alamatValue = old('alamat');
                                    if ($alamatValue) {
                                        $alamatValue = preg_replace('/<\/?(?:table|tbody|thead|tfoot|tr|th|td)\b[^>]*>/i', '', $alamatValue);
                                    }
                                @endphp
                                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                          name="alamat" 
                                          id="editor" 
                                          rows="3" 
                                          placeholder="Tuliskan jalan, nomor, RT/RW, kelurahan, kecamatan, kota..." 
                                          autocomplete="off">{!! $alamatValue !!}</textarea>
                                @error('alamat')
                                    <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Sumber Data --}}
                        <div class="col-md-7 mt-3">
                            <div class="form-group-modern mb-0">
                                <label for="sumber_data" class="form-label-modern">
                                    <span>Sumber Data Pendaftaran</span>
                                    <span class="optional-hint">(opsional)</span>
                                </label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-database input-icon-prefix"></i>
                                    <input type="text" 
                                           class="form-control-modern @error('sumber_data') is-invalid @enderror" 
                                           id="sumber_data" 
                                           name="sumber_data" 
                                           placeholder="Contoh: verifikasi faktual, LSM, yayasan..." 
                                           value="{{ old('sumber_data') }}" 
                                           autocomplete="off">
                                </div>
                                @error('sumber_data')
                                    <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="quick-chips-wrapper mt-2">
                                <span class="quick-chips-label"><i class="fas fa-bolt me-1"></i>Saran:</span>
                                <button type="button" class="quick-chip" data-target="#sumber_data" data-value="Verifikasi Faktual">Verifikasi Faktual</button>
                                <button type="button" class="quick-chip" data-target="#sumber_data" data-value="Ormas">Ormas</button>
                                <button type="button" class="quick-chip" data-target="#sumber_data" data-value="LSM">LSM</button>
                                <button type="button" class="quick-chip" data-target="#sumber_data" data-value="Yayasan">Yayasan</button>
                                <button type="button" class="quick-chip" data-target="#sumber_data" data-value="Pendaftaran Mandiri">Pendaftaran Mandiri</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTION 2: STRUKTUR INTI PENGURUS --}}
            <div class="modern-section-card">
                <div class="modern-section-header">
                    <div class="section-header-left">
                        <div class="section-icon-badge green">
                            <i class="fas fa-users-gear"></i>
                        </div>
                        <div>
                            <h2 class="section-title">2. Struktur Inti Pengurus</h2>
                            <p class="section-subtitle">Data pimpinan organisasi (Ketua, Sekretaris, dan Bendahara) beserta nomor kontak aktif.</p>
                        </div>
                    </div>
                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small d-none d-sm-inline-block">
                        <i class="fas fa-address-book me-1"></i> 3 Jabatan Pokok
                    </span>
                </div>
                <div class="modern-section-body">
                    <div class="row g-3 g-xl-4">
                        {{-- KETUA CARD --}}
                        <div class="col-lg-4">
                            <div class="pengurus-card">
                                <div class="pengurus-card-header">
                                    <span class="role-tag ketua">
                                        <i class="fas fa-crown"></i> Ketua Umum
                                    </span>
                                    <span class="role-order-badge">Pengurus 01</span>
                                </div>
                                <input type="hidden" name="pengurus[0][jabatan]" value="Ketua">
                                
                                <div class="form-group-modern">
                                    <label for="ketua_nama" class="form-label-modern">
                                        <span>Nama Ketua</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-user input-icon-prefix"></i>
                                        <input type="text" 
                                               class="form-control-modern @error('pengurus.0.nama') is-invalid @enderror" 
                                               id="ketua_nama" 
                                               name="pengurus[0][nama]" 
                                               placeholder="Nama lengkap ketua" 
                                               value="{{ old('pengurus.0.nama') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('pengurus.0.nama')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group-modern mb-0">
                                    <label for="ketua_no_telepon" class="form-label-modern">
                                        <span>No. Telepon / WhatsApp</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fab fa-whatsapp input-icon-prefix"></i>
                                        <input type="tel" 
                                               class="form-control-modern @error('pengurus.0.no_telepon') is-invalid @enderror" 
                                               id="ketua_no_telepon" 
                                               name="pengurus[0][no_telepon]" 
                                               placeholder="Contoh: 08123456789" 
                                               value="{{ old('pengurus.0.no_telepon') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('pengurus.0.no_telepon')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- SEKRETARIS CARD --}}
                        <div class="col-lg-4">
                            <div class="pengurus-card">
                                <div class="pengurus-card-header">
                                    <span class="role-tag sekretaris">
                                        <i class="fas fa-file-signature"></i> Sekretaris
                                    </span>
                                    <span class="role-order-badge">Pengurus 02</span>
                                </div>
                                <input type="hidden" name="pengurus[1][jabatan]" value="Sekretaris">

                                <div class="form-group-modern">
                                    <label for="sekretaris_nama" class="form-label-modern">
                                        <span>Nama Sekretaris</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-user input-icon-prefix"></i>
                                        <input type="text" 
                                               class="form-control-modern @error('pengurus.1.nama') is-invalid @enderror" 
                                               id="sekretaris_nama" 
                                               name="pengurus[1][nama]" 
                                               placeholder="Nama lengkap sekretaris" 
                                               value="{{ old('pengurus.1.nama') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('pengurus.1.nama')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group-modern mb-0">
                                    <label for="sekretaris_no_telepon" class="form-label-modern">
                                        <span>No. Telepon / WhatsApp</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fab fa-whatsapp input-icon-prefix"></i>
                                        <input type="tel" 
                                               class="form-control-modern @error('pengurus.1.no_telepon') is-invalid @enderror" 
                                               id="sekretaris_no_telepon" 
                                               name="pengurus[1][no_telepon]" 
                                               placeholder="Contoh: 08123456789" 
                                               value="{{ old('pengurus.1.no_telepon') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('pengurus.1.no_telepon')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- BENDAHARA CARD --}}
                        <div class="col-lg-4">
                            <div class="pengurus-card">
                                <div class="pengurus-card-header">
                                    <span class="role-tag bendahara">
                                        <i class="fas fa-wallet"></i> Bendahara
                                    </span>
                                    <span class="role-order-badge">Pengurus 03</span>
                                </div>
                                <input type="hidden" name="pengurus[2][jabatan]" value="Bendahara">

                                <div class="form-group-modern">
                                    <label for="bendahara_nama" class="form-label-modern">
                                        <span>Nama Bendahara</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-user input-icon-prefix"></i>
                                        <input type="text" 
                                               class="form-control-modern @error('pengurus.2.nama') is-invalid @enderror" 
                                               id="bendahara_nama" 
                                               name="pengurus[2][nama]" 
                                               placeholder="Nama lengkap bendahara" 
                                               value="{{ old('pengurus.2.nama') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('pengurus.2.nama')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group-modern mb-0">
                                    <label for="bendahara_no_telepon" class="form-label-modern">
                                        <span>No. Telepon / WhatsApp</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fab fa-whatsapp input-icon-prefix"></i>
                                        <input type="tel" 
                                               class="form-control-modern @error('pengurus.2.no_telepon') is-invalid @enderror" 
                                               id="bendahara_no_telepon" 
                                               name="pengurus[2][no_telepon]" 
                                               placeholder="Contoh: 08123456789" 
                                               value="{{ old('pengurus.2.no_telepon') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('pengurus.2.no_telepon')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTION 3: DATA DOKUMEN & LEGALITAS --}}
            <div class="modern-section-card">
                <div class="modern-section-header">
                    <div class="section-header-left">
                        <div class="section-icon-badge blue">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div>
                            <h2 class="section-title">3. Dokumen Legalitas &amp; Perizinan</h2>
                            <p class="section-subtitle">Nomor pengesahan akta notaris, AHU/SKT kementerian, dan Nomor Pokok Wajib Pajak (NPWP).</p>
                        </div>
                    </div>
                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small d-none d-sm-inline-block">
                        <i class="fas fa-shield-halved me-1"></i> Legalitas Hukum
                    </span>
                </div>
                <div class="modern-section-body">
                    <div class="row g-3">
                        {{-- Akta Notaris --}}
                        <div class="col-md-4">
                            <div class="legal-card">
                                <div class="legal-card-title">
                                    <i class="fas fa-stamp"></i> Akta Notaris
                                </div>
                                <div class="form-group-modern mb-0">
                                    <label for="akta_notaris" class="form-label-modern">
                                        <span>Nomor / Tanggal Akta</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-file-contract input-icon-prefix"></i>
                                        <input type="text" 
                                               class="form-control-modern @error('dokumen.akta_notaris') is-invalid @enderror" 
                                               id="akta_notaris" 
                                               name="dokumen[akta_notaris]" 
                                               placeholder="Contoh: No. 12 Tgl 10-01-2022" 
                                               value="{{ old('dokumen.akta_notaris') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('dokumen.akta_notaris')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- AHU / SKT --}}
                        <div class="col-md-4">
                            <div class="legal-card">
                                <div class="legal-card-title">
                                    <i class="fas fa-file-circle-check"></i> Pengesahan AHU / SKT
                                </div>
                                <div class="form-group-modern mb-0">
                                    <label for="ahu_skt" class="form-label-modern">
                                        <span>Nomor AHU / SKT</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-award input-icon-prefix"></i>
                                        <input type="text" 
                                               class="form-control-modern @error('dokumen.ahu_skt') is-invalid @enderror" 
                                               id="ahu_skt" 
                                               name="dokumen[ahu_skt]" 
                                               placeholder="Contoh: AHU-00123.AH.01.07.2023" 
                                               value="{{ old('dokumen.ahu_skt') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('dokumen.ahu_skt')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- NPWP --}}
                        <div class="col-md-4">
                            <div class="legal-card">
                                <div class="legal-card-title">
                                    <i class="fas fa-id-card"></i> NPWP Organisasi
                                </div>
                                <div class="form-group-modern mb-0">
                                    <label for="npwp" class="form-label-modern">
                                        <span>Nomor Pokok Wajib Pajak</span>
                                        <span class="optional-hint">(opsional)</span>
                                    </label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-credit-card input-icon-prefix"></i>
                                        <input type="text" 
                                               class="form-control-modern @error('dokumen.npwp') is-invalid @enderror" 
                                               id="npwp" 
                                               name="dokumen[npwp]" 
                                               placeholder="Contoh: 01.234.567.8-901.000" 
                                               value="{{ old('dokumen.npwp') }}" 
                                               autocomplete="off">
                                    </div>
                                    @error('dokumen.npwp')
                                        <div class="text-danger small mt-1"><i class="fas fa-circle-exclamation me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ELEVATED FORM ACTION BAR --}}
            <div class="form-actions-card">
                <div class="form-actions-info">
                    <i class="fas fa-circle-info"></i>
                    <span>Pastikan data nama organisasi telah diisi dengan benar sebelum menyimpan formulir.</span>
                </div>
                <div class="form-actions-buttons">
                    <button type="reset" class="btn-form-reset" id="btn-reset-manual">
                        <i class="fas fa-rotate-left"></i> Reset Form
                    </button>
                    <button type="submit" class="btn-form-submit">
                        <i class="fas fa-check-circle"></i> Simpan Data Organisasi
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- ================================================================= --}}
    {{-- 2. EXCEL UPLOAD FORM CONTAINER --}}
    {{-- ================================================================= --}}
    <div id="excel-upload-form" class="tab-fade-in" style="{{ $errors->has('file') ? 'display: block;' : 'display: none;' }}">
        <form action="{{ route('ormass.store') }}" method="POST" enctype="multipart/form-data" id="form-excel-upload">
            @csrf

            <div class="modern-section-card">
                <div class="modern-section-header">
                    <div class="section-header-left">
                        <div class="section-icon-badge green">
                            <i class="fas fa-file-excel"></i>
                        </div>
                        <div>
                            <h2 class="section-title">Upload Data Organisasi via Excel</h2>
                            <p class="section-subtitle">Pilih atau drag file spreadsheet .xlsx/.xls untuk memproses data organisasi secara massal. Organisasi baru akan ditambahkan, dan organisasi yang sudah ada akan otomatis diperbarui sesuai file Excel terbaru.</p>
                        </div>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#excelTemplateModal">
                            <i class="fas fa-circle-info me-1"></i> Panduan &amp; Template
                        </button>
                    </div>
                </div>
                <div class="modern-section-body">
                    {{-- Modern Drag & Drop Zone --}}
                    <div class="modern-dropzone-box" id="dropzone-area">
                        <input type="file" 
                               name="file" 
                               id="file" 
                               class="d-none" 
                               accept=".xlsx,.xls" 
                               required 
                               autocomplete="off">
                        
                        <div class="dropzone-icon-pulse">
                            <i class="fas fa-cloud-arrow-up"></i>
                        </div>
                        <h3 class="dropzone-title">Tarik &amp; Letakkan File Excel di Sini</h3>
                        <p class="dropzone-sub">atau klik area ini untuk memilih file dari komputer Anda</p>
                        <span class="dropzone-badge">
                            <i class="fas fa-file-circle-check me-1"></i> Format Didukung: .xlsx, .xls
                        </span>
                    </div>

                    {{-- Selected File Display Card --}}
                    <div id="file-card-preview" class="selected-file-card">
                        <div class="selected-file-info">
                            <div class="selected-file-icon">
                                <i class="fas fa-file-excel"></i>
                            </div>
                            <div>
                                <h4 class="selected-file-name" id="display-filename">File.xlsx</h4>
                                <p class="selected-file-size" id="display-filesize">0 KB</p>
                            </div>
                        </div>
                        <button type="button" class="btn-remove-file" id="btn-cancel-file" title="Hapus file terpilih">
                            <i class="fas fa-trash-can"></i>
                        </button>
                    </div>

                    {{-- Helper Callout for Pengurus Format --}}
                    <div class="format-guide-callout mt-4">
                        <i class="fas fa-lightbulb"></i>
                        <div>
                            <strong>Tips Format Data Pengurus dalam 1 Sel Excel:</strong><br>
                            Sistem secara otomatis mengenali jabatan pengurus bila dituliskan dalam 1 sel dengan format:<br>
                            <code>K: Nama Ketua</code> &bull; <code>S: Nama Sekretaris</code> &bull; <code>B: Nama Bendahara</code>
                        </div>
                    </div>

                    {{-- Direct Download Cards Section --}}
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                            <h3 class="h6 fw-bold mb-0 text-dark">
                                <i class="fas fa-download text-primary me-2"></i> Unduh Berkas Template Resmi
                            </h3>
                            <span class="text-muted small">Pilih salah satu format template yang sesuai data Anda:</span>
                        </div>

                        <div class="row g-3">
                            {{-- Template 1 --}}
                            <div class="col-md-4">
                                <div class="template-item-card">
                                    <div>
                                        <div class="template-card-header">
                                            <h4 class="template-card-title">Template 1: Standar Ormas</h4>
                                            <span class="template-badge blue">Verifikasi Standar</span>
                                        </div>
                                        <p class="template-card-columns">
                                            No, Tanggal, Nama Organisasi, Alamat, Pengurus, Akta Notaris, AHU/SKT, Bidang, Telepon
                                        </p>
                                    </div>
                                    <a href="{{ asset('document/template-import/Template_1_Standar_Ormas.xlsx') }}" class="btn-template-download">
                                        <i class="fas fa-download"></i> Unduh Template 1
                                    </a>
                                </div>
                            </div>

                            {{-- Template 2 --}}
                            <div class="col-md-4">
                                <div class="template-item-card">
                                    <div>
                                        <div class="template-card-header">
                                            <h4 class="template-card-title">Template 2: Ormas / LSM</h4>
                                            <span class="template-badge green">Format Lengkap</span>
                                        </div>
                                        <p class="template-card-columns">
                                            No Urut, Nama Organisasi, Alamat, Pengurus, Akta, AHU/SKT, Bidang, HP/WA, Pengurus Lama
                                        </p>
                                    </div>
                                    <a href="{{ asset('document/template-import/Template_2_Lengkap_Ormas.xlsx') }}" class="btn-template-download">
                                        <i class="fas fa-download"></i> Unduh Template 2
                                    </a>
                                </div>
                            </div>

                            {{-- Template 3 --}}
                            <div class="col-md-4">
                                <div class="template-item-card">
                                    <div>
                                        <div class="template-card-header">
                                            <h4 class="template-card-title">Template 3: Per Tahun</h4>
                                            <span class="template-badge amber">Rekapitulasi</span>
                                        </div>
                                        <p class="template-card-columns">
                                            Format rekapitulasi tahunan dengan header judul periode tahun pada baris atas.
                                        </p>
                                    </div>
                                    <a href="{{ asset('document/template-import/Template_3_Rekapitulasi_Ormas.xlsx') }}" class="btn-template-download">
                                        <i class="fas fa-download"></i> Unduh Template 3
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ELEVATED ACTION BAR FOR EXCEL --}}
            <div class="form-actions-card">
                <div class="form-actions-info">
                    <i class="fas fa-shield-halved"></i>
                    <span>Data organisasi yang diunggah akan divalidasi dan diimport ke database secara otomatis.</span>
                </div>
                <div class="form-actions-buttons">
                    <button type="reset" class="btn-form-reset" id="btn-reset-excel">
                        <i class="fas fa-rotate-left"></i> Reset
                    </button>
                    <button type="submit" class="btn-form-submit">
                        <i class="fas fa-cloud-arrow-up"></i> Mulai Impor Berkas Excel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- MODAL PANDUAN LENGKAP TEMPLATE EXCEL --}}
<div class="modal fade" id="excelTemplateModal" tabindex="-1" aria-labelledby="excelTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.15);">
            <div class="modal-header text-white" style="background: var(--ormas-brand-gradient); padding: 1.25rem 1.5rem;">
                <h5 class="modal-title fw-bold" id="excelTemplateModalLabel">
                    <i class="fas fa-file-excel me-2"></i> Pilihan &amp; Panduan Template Excel Ormas
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary mb-3">
                    Sistem Kesbangpol mendukung <strong>3 format template Excel</strong> untuk mengunggah atau memperbarui data Ormas. Kolom yang kosong akan menyesuaikan secara fleksibel.
                </p>

                <div class="format-guide-callout mb-4">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Format Penulisan Pengurus:</strong><br>
                        Tuliskan pengurus dalam 1 sel dengan tanda awalan:<br>
                        <code>K: Nama Ketua</code><br>
                        <code>S: Nama Sekretaris</code><br>
                        <code>B: Nama Bendahara</code>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="card border-primary-subtle shadow-sm p-3 rounded-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <h6 class="fw-bold text-primary mb-0"><i class="fas fa-table me-2"></i>Template 1: Format Standar Ormas</h6>
                                <a href="{{ asset('document/template-import/Template_1_Standar_Ormas.xlsx') }}" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="fas fa-download me-1"></i> Unduh File
                                </a>
                            </div>
                            <p class="text-muted small mb-0">Kolom: No &bull; Hari/Tgl &bull; Nama Organisasi &bull; Alamat &bull; Nama Pengurus &bull; No. Tgl Akta Notaris &bull; No. AHU/SKT/Tgl &bull; Bidang &bull; No Telepon</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-success-subtle shadow-sm p-3 rounded-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <h6 class="fw-bold text-success mb-0"><i class="fas fa-list-check me-2"></i>Template 2: Format Lengkap Ormas / LSM</h6>
                                <a href="{{ asset('document/template-import/Template_2_Lengkap_Ormas.xlsx') }}" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="fas fa-download me-1"></i> Unduh File
                                </a>
                            </div>
                            <p class="text-muted small mb-0">Kolom: NO &bull; NO URUT &bull; NAMA ORGANISASI &bull; ALAMAT &bull; PENGURUS &bull; NO. TGL AKTA NOTARIS &bull; NO. AHU/SKT &bull; BIDANG &bull; HP/WA &bull; PENGURUS LAMA &bull; ALAMAT BARU</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-warning-subtle shadow-sm p-3 rounded-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <h6 class="fw-bold text-warning-emphasis mb-0"><i class="fas fa-calendar-days me-2"></i>Template 3: Rekapitulasi Tahunan</h6>
                                <a href="{{ asset('document/template-import/Template_3_Rekapitulasi_Ormas.xlsx') }}" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="fas fa-download me-1"></i> Unduh File
                                </a>
                            </div>
                            <p class="text-muted small mb-0">Kolom: NO &bull; NO URUT &bull; NAMA ORGANISASI &bull; ALAMAT &bull; PENGURUS &bull; NO. TGL AKTA NOTARIS &bull; NO. AHU/SKT &bull; BIDANG &bull; HP/WA (Memiliki baris header judul tahun)</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-crud.css') }}?v=4.2">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard-ormasform.css') }}?v=4.2">
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modeManualCard = document.getElementById('mode-manual-card');
        const modeExcelCard = document.getElementById('mode-excel-card');
        const manualInputForm = document.getElementById('manual-input-form');
        const excelUploadForm = document.getElementById('excel-upload-form');
        const inputToggle = document.getElementById('input-toggle');

        function setMode(mode) {
            if (mode === 'manual') {
                modeManualCard.classList.add('active');
                modeExcelCard.classList.remove('active');
                manualInputForm.style.display = 'block';
                excelUploadForm.style.display = 'none';
                if (inputToggle) inputToggle.checked = false;
            } else {
                modeExcelCard.classList.add('active');
                modeManualCard.classList.remove('active');
                manualInputForm.style.display = 'none';
                excelUploadForm.style.display = 'block';
                if (inputToggle) inputToggle.checked = true;
            }
        }

        if (modeManualCard && modeExcelCard) {
            modeManualCard.addEventListener('click', () => setMode('manual'));
            modeExcelCard.addEventListener('click', () => setMode('excel'));

            // Keyboard accessibility
            [modeManualCard, modeExcelCard].forEach(card => {
                card.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        card.click();
                    }
                });
            });
        }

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
                    targetInput.focus();

                    // Active state among siblings
                    const parent = this.closest('.quick-chips-wrapper');
                    if (parent) {
                        parent.querySelectorAll('.quick-chip').forEach(c => c.classList.remove('active'));
                        this.classList.add('active');
                    }
                }
            });
        });

        // Dropzone & File Input Handling
        const dropzone = document.getElementById('dropzone-area');
        const fileInput = document.getElementById('file');
        const fileCardPreview = document.getElementById('file-card-preview');
        const displayFilename = document.getElementById('display-filename');
        const displayFilesize = document.getElementById('display-filesize');
        const btnCancelFile = document.getElementById('btn-cancel-file');

        function formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function updateFilePreview(file) {
            if (file) {
                displayFilename.textContent = file.name;
                displayFilesize.textContent = formatBytes(file.size);
                fileCardPreview.style.display = 'flex';
            } else {
                fileCardPreview.style.display = 'none';
            }
        }

        if (dropzone && fileInput) {
            dropzone.addEventListener('click', () => fileInput.click());

            fileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    updateFilePreview(this.files[0]);
                } else {
                    updateFilePreview(null);
                }
            });

            // Drag and drop events
            ['dragenter', 'dragover'].forEach(name => {
                dropzone.addEventListener(name, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('highlight');
                }, false);
            });

            ['dragleave', 'drop'].forEach(name => {
                dropzone.addEventListener(name, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('highlight');
                }, false);
            });

            dropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt.files && dt.files.length) {
                    fileInput.files = dt.files;
                    fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        }

        if (btnCancelFile && fileInput) {
            btnCancelFile.addEventListener('click', function(e) {
                e.preventDefault();
                fileInput.value = '';
                updateFilePreview(null);
            });
        }

        // Reset Buttons
        const btnResetManual = document.getElementById('btn-reset-manual');
        if (btnResetManual) {
            btnResetManual.addEventListener('click', function() {
                setTimeout(() => {
                    document.querySelectorAll('.quick-chip').forEach(c => c.classList.remove('active'));
                }, 50);
            });
        }

        const btnResetExcel = document.getElementById('btn-reset-excel');
        if (btnResetExcel && fileInput) {
            btnResetExcel.addEventListener('click', function() {
                fileInput.value = '';
                updateFilePreview(null);
            });
        }
    });
</script>
@endpush
