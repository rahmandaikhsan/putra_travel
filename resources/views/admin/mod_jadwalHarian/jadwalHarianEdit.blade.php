@extends('admin.layouts.app')
@section('title', 'Edit Jadwal Harian')

@section('content')
<style>
    .gradient-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .input-group-text {
        background-color: #f8f9fa;
        border-right: none;
    }
    .input-group .form-control, .input-group .form-select {
        border-left: none;
    }
    .input-group:focus-within .input-group-text {
        border-color: #667eea;
    }
    .btn-primary {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        color: white;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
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
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #6b7280;
    }
    .info-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border-left: 4px solid #3b82f6;
        border-radius: 12px;
        padding: 1rem;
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
            <li class="breadcrumb-item active" aria-current="page">Edit Jadwal</li>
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
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="mb-1 fw-bold">Edit Jadwal Harian</h3>
                            <p class="mb-0 opacity-90">Perbarui informasi jadwal harian</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Info Card -->
            <div class="info-card mb-4">
                <div class="d-flex align-items-start gap-3">
                    <svg width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24" class="flex-shrink-0 mt-1">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <div>
                        <h6 class="fw-bold mb-2 text-primary">Informasi Jadwal Saat Ini</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Rute:</small>
                                <span class="fw-semibold">{{ $jadwalHarian->jadwal->rute->kota_asal }} → {{ $jadwalHarian->jadwal->rute->kota_tujuan }}</span>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Tanggal:</small>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($jadwalHarian->tanggal)->format('d M Y') }}</span>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Status:</small>
                                @if($jadwalHarian->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($jadwalHarian->status === 'berangkat')
                                    <span class="badge bg-success">Berangkat</span>
                                @else
                                    <span class="badge bg-danger">Batal</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.jadwal.harian.update', $jadwalHarian->id_jadwal_harian) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Jadwal/Rute -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    Pilih Jadwal/Rute <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12 5 19 12 12 19"></polyline>
                                        </svg>
                                    </span>
                                    <select name="id_jadwal" 
                                            class="form-select @error('id_jadwal') is-invalid @enderror" 
                                            required>
                                        <option value="">-- Pilih Jadwal --</option>
                                        @foreach($jadwal as $j)
                                            <option value="{{ $j->id_jadwal }}" 
                                                {{ old('id_jadwal', $jadwalHarian->jadwal_id) == $j->id_jadwal ? 'selected' : '' }}>
                                                {{ $j->rute->kota_asal }} → {{ $j->rute->kota_tujuan }} ({{ $j->jam_berangkat }})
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
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M5 17h14v-5l-1.5-4.5h-11L5 12v5z"></path>
                                            <circle cx="7.5" cy="17" r="2.5"></circle>
                                            <circle cx="16.5" cy="17" r="2.5"></circle>
                                        </svg>
                                    </span>
                                    <select name="id_mobil" 
                                            class="form-select @error('id_mobil') is-invalid @enderror" 
                                            required>
                                        <option value="">-- Pilih Mobil --</option>
                                        @foreach($mobil as $m)
                                            <option value="{{ $m->id_mobil }}" 
                                                {{ old('id_mobil', $jadwalHarian->mobil_id) == $m->id_mobil ? 'selected' : '' }}>
                                                {{ $m->nama_mobil }} - {{ $m->no_plat }} ({{ $m->kursi_total }} Kursi)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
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
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                    </span>
                                    <input type="date" 
                                           name="tanggal" 
                                           class="form-control @error('tanggal') is-invalid @enderror" 
                                           value="{{ old('tanggal', $jadwalHarian->tanggal) }}"
                                           required>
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
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M12 6v6l4 2"></path>
                                        </svg>
                                    </span>
                                    <select name="status" 
                                            class="form-select @error('status') is-invalid @enderror" 
                                            required>
                                        <option value="pending" {{ old('status', $jadwalHarian->status) == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="berangkat" {{ old('status', $jadwalHarian->status) == 'berangkat' ? 'selected' : '' }}>
                                            Berangkat
                                        </option>
                                        <option value="batal" {{ old('status', $jadwalHarian->status) == 'batal' ? 'selected' : '' }}>
                                            Batal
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
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="me-2">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Perbarui Jadwal
                            </button>
                            <a href="{{ route('admin.jadwal.harian') }}" class="btn btn-outline-secondary px-4 py-2">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="me-2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Warning Alert -->
            <div class="alert alert-warning d-flex align-items-start mt-4 border-0 shadow-sm">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="me-3 flex-shrink-0">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <div>
                    <strong>Perhatian</strong>
                    <p class="mb-0 mt-1">
                        Pastikan data yang diubah sudah benar. Perubahan jadwal dapat mempengaruhi status mobil dan ketersediaan kursi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection