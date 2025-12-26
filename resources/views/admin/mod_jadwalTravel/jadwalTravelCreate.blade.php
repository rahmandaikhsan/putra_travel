@extends('admin.layouts.app')

@section('title', 'Tambah Jadwal Travel')

@section('content')
    <style>
        .gradient-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }

        .input-group .form-control,
        .input-group .form-select {
            border-left: none;
        }

        .input-group:focus-within .input-group-text {
            border-color: #667eea;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            color: #6b7280;
        }

        .btn-outline-secondary:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        .card {
            border-radius: 12px;
            overflow: hidden;
        }
    </style>

    <div class="container-fluid px-4 py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0 mb-2">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.beranda') }}" class="text-decoration-none d-flex align-items-center gap-1"
                        style="color: #6c757d; font-size: 0.9rem;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.jadwal.travel') }}" class="text-decoration-none"
                        style="color: #6c757d; font-size: 0.9rem;">
                        Jadwal Travel
                    </a>
                </li>
                <li class="breadcrumb-item active fw-semibold" aria-current="page" style="font-size: 0.9rem;">
                    Tambah Jadwal Travel
                </li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 class="fw-bold mb-2 d-flex align-items-center gap-2" style="color: #1e293b;">
                    <div class="rounded-3 p-2 d-flex align-items-center justify-content-center"
                        style="background: linear-gradient(135deg, #667eea, #764ba2); width: 48px; height: 48px;">
                        <svg width="24" height="24" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <span>Tambah Jadwal Travel</span>
                </h2>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Tambah jadwal travel perjalanan mobil baru</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <!-- Form Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <!-- Card Header -->
                    <div class="card-header bg-white border-0 p-4" style="border-radius: 12px 12px 0 0;">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 p-2 d-flex align-items-center justify-content-center me-3"
                                style="background: linear-gradient(135deg, #667eea, #764ba2); width: 48px; height: 48px;">
                                <svg width="24" height="24" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold" style="color: #1e293b;">Form Tambah Jadwal Travel</h5>
                                <p class="text-muted mb-0" style="font-size: 0.875rem;">Lengkapi form berikut untuk
                                    menambahkan jadwal travel baru</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Body with Form -->
                    <div class="card-body p-4">
                        <form action="{{ route('admin.jadwal.travel.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <!-- Rute -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Pilih Rute
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                                <polyline points="12 5 19 12 12 19"></polyline>
                                            </svg>
                                        </span>
                                        <select name="rute_id" class="form-select @error('rute_id') is-invalid @enderror"
                                            required>
                                            <option value="">-- Pilih Rute --</option>
                                            @foreach($rutes as $rute)
                                                <option value="{{ $rute->id_rute }}" {{ old('rute_id') == $rute->id_rute ? 'selected' : '' }}>
                                                    {{ $rute->kota_asal }} → {{ $rute->kota_tujuan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('rute_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Jam Berangkat -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Jam Berangkat
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <path d="M12 6v6l4 2"></path>
                                            </svg>
                                        </span>
                                        <input type="time" name="jam_berangkat"
                                            class="form-control @error('jam_berangkat') is-invalid @enderror"
                                            value="{{ old('jam_berangkat', '16:00') }}" required>
                                    </div>
                                    @error('jam_berangkat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Kursi Total -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Jumlah Kursi
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg>
                                        </span>
                                        <input type="number" name="kursi_total"
                                            class="form-control @error('kursi_total') is-invalid @enderror"
                                            value="{{ old('kursi_total') }}" placeholder="Masukkan jumlah kursi" min="1"
                                            required>
                                    </div>
                                    @error('kursi_total')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Harga -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Harga
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                            </svg>
                                        </span>
                                        <input type="number" name="harga"
                                            class="form-control @error('harga') is-invalid @enderror"
                                            value="{{ old('harga') }}" placeholder="Masukkan harga" min="0" required>
                                    </div>
                                    @error('harga')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Status
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <path d="M12 8v4l3 3"></path>
                                            </svg>
                                        </span>
                                        <select name="status" class="form-select @error('status') is-invalid @enderror"
                                            required>
                                            <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>
                                                Tersedia</option>
                                            <option value="Tidak Tersedia" {{ old('status') == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                                        </select>
                                    </div>
                                    @error('status')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-3">
                                <a href="{{ route('admin.jadwal.travel') }}"
                                    class="btn btn-outline-secondary px-4 py-2 d-flex align-items-center gap-2"
                                    style="border-radius: 8px;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                    <span>Batal</span>
                                </a>
                                <button type="submit" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2"
                                    style="border-radius: 8px;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                        <polyline points="7 3 7 8 15 8"></polyline>
                                    </svg>
                                    <span>Simpan Jadwal</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="alert alert-info border-0 shadow-sm d-flex align-items-start">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        class="me-3 flex-shrink-0">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <div>
                        <strong class="d-block mb-1">Informasi Penting</strong>
                        <p class="mb-0" style="font-size: 0.9rem;">
                            Pastikan data yang dimasukkan sudah benar. Jadwal travel yang sudah dibuat akan langsung aktif
                            dan dapat dilihat oleh pengguna.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection