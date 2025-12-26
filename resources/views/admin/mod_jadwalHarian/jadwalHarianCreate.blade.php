@extends('admin.layouts.app')
@section('title', 'Tambah Jadwal Harian')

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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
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
    </style>

    <div class="container-fluid py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-white px-3 py-2 rounded shadow-sm">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.beranda') }}" class="text-decoration-none text-secondary">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.jadwal.harian') }}" class="text-decoration-none text-secondary">
                        Jadwal Harian
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Jadwal</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Header Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body gradient-header text-white p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3">
                                <svg width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                    <line x1="12" y1="14" x2="12" y2="18"></line>
                                    <line x1="10" y1="16" x2="14" y2="16"></line>
                                </svg>
                            </div>
                            <div>
                                <h3 class="mb-1 fw-bold">Tambah Jadwal Harian</h3>
                                <p class="mb-0 opacity-90">Lengkapi informasi jadwal harian di bawah ini</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('admin.jadwal.harian.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <!-- Jadwal/Rute -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Pilih Jadwal/Rute <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                                <polyline points="12 5 19 12 12 19"></polyline>
                                            </svg>
                                        </span>
                                        <select name="id_jadwal"
                                            class="form-select @error('id_jadwal') is-invalid @enderror" required>
                                            <option value="">-- Pilih Jadwal --</option>
                                            @foreach($jadwals as $jadwal)
                                                <option value="{{ $jadwal->id_jadwal }}" {{ old('id_jadwal') == $jadwal->id_jadwal ? 'selected' : '' }}>
                                                    {{ $jadwal->rute->kota_asal }} → {{ $jadwal->rute->kota_tujuan }}
                                                    ({{ $jadwal->jam_berangkat }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('id_jadwal')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Mobil -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Pilih Mobil <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M5 17h14v-5l-1.5-4.5h-11L5 12v5z"></path>
                                                <circle cx="7.5" cy="17" r="2.5"></circle>
                                                <circle cx="16.5" cy="17" r="2.5"></circle>
                                            </svg>
                                        </span>
                                        <select name="id_mobil" class="form-select @error('id_mobil') is-invalid @enderror"
                                            required>
                                            <option value="">-- Pilih Mobil --</option>
                                            @foreach($mobils as $mobil)
                                                <option value="{{ $mobil->id_mobil }}" {{ old('id_mobil') == $mobil->id_mobil ? 'selected' : '' }}>
                                                    {{ $mobil->nama_mobil }} - {{ $mobil->no_plat }} ({{ $mobil->kursi_total }}
                                                    Kursi)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <small class="text-muted">Hanya menampilkan mobil yang tersedia</small>
                                    @error('id_mobil')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Tanggal -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Tanggal Keberangkatan <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                        </span>
                                        <input type="date" name="tanggal"
                                            class="form-control @error('tanggal') is-invalid @enderror"
                                            value="{{ old('tanggal', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                                    </div>
                                    @error('tanggal')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <path d="M12 6v6l4 2"></path>
                                            </svg>
                                        </span>
                                        <select name="status" class="form-select @error('status') is-invalid @enderror"
                                            required>
                                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="berangkat" {{ old('status') == 'berangkat' ? 'selected' : '' }}>
                                                Berangkat</option>
                                            <option value="batal" {{ old('status') == 'batal' ? 'selected' : '' }}>Batal
                                            </option>
                                        </select>
                                    </div>
                                    @error('status')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Action Buttons -->
                            <div class="d-flex gap-3 flex-wrap">
                                <button type="submit" class="btn btn-primary px-4 py-2">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" class="me-2">
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                        <polyline points="7 3 7 8 15 8"></polyline>
                                    </svg>
                                    Simpan Jadwal
                                </button>
                                <a href="{{ route('admin.jadwal.harian') }}" class="btn btn-outline-secondary px-4 py-2">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" class="me-2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="alert alert-info d-flex align-items-start mt-4 border-0 shadow-sm">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        class="me-3 flex-shrink-0">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <div>
                        <strong>Informasi Penting</strong>
                        <p class="mb-0 mt-1">
                            Pastikan jadwal dan mobil yang dipilih sudah sesuai. Mobil yang tersedia akan otomatis berubah
                            status saat jadwal dibuat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection