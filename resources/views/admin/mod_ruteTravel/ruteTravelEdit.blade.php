@extends('admin.layouts.app')
@section('title', 'Edit Rute')

@section('content')
    <div class="container-fluid py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.beranda') }}" class="text-secondary text-decoration-none">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.rute.travel') }}" class="text-secondary text-decoration-none">Daftar Rute</a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Edit Rute</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-4 px-4 border-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary">
                                <i class="bi bi-pencil-square fs-4"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Edit Data Rute</h5>
                                <p class="text-muted small mb-0">Silahkan update data rute berikut.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('admin.rute.travel.update', $rute->id_rute) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                <!-- Kode Rute -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small">KODE RUTE</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                            <i class="bi bi-upc-scan"></i>
                                        </span>
                                        <input type="text" name="kode_rute"
                                            class="form-control border-start-0 ps-0 py-2 shadow-none @error('kode_rute') is-invalid @enderror"
                                            value="{{ old('kode_rute', $rute->kode_rute) }}" placeholder="Contoh: 001">
                                    </div>
                                    @error('kode_rute')
                                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Harga -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small">HARGA TIKET</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3">Rp</span>
                                        <input type="number" name="harga"
                                            class="form-control border-start-0 ps-0 py-2 shadow-none @error('harga') is-invalid @enderror"
                                            value="{{ old('harga', $rute->harga) }}" placeholder="0">
                                    </div>
                                    @error('harga')
                                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Kota Asal -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small">KOTA ASAL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                            <i class="bi bi-geo-alt"></i>
                                        </span>
                                        <input type="text" name="kota_asal"
                                            class="form-control border-start-0 ps-0 py-2 shadow-none @error('kota_asal') is-invalid @enderror"
                                            value="{{ old('kota_asal', $rute->kota_asal) }}" placeholder="Nama kota asal">
                                    </div>
                                    @error('kota_asal')
                                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Kota Tujuan -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small">KOTA TUJUAN</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3">
                                            <i class="bi bi-geo-fill"></i>
                                        </span>
                                        <input type="text" name="kota_tujuan"
                                            class="form-control border-start-0 ps-0 py-2 shadow-none @error('kota_tujuan') is-invalid @enderror"
                                            value="{{ old('kota_tujuan', $rute->kota_tujuan) }}"
                                            placeholder="Nama kota tujuan">
                                    </div>
                                    @error('kota_tujuan')
                                        <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.rute.travel') }}"
                                    class="btn btn-light border px-4 py-2 fw-medium text-secondary">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-medium">
                                    <i class="bi bi-check2-circle me-1"></i> Update Rute
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }

        .input-group {
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .input-group:focus-within {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .input-group .form-control {
            border: none;
        }

        .input-group-text {
            border: none;
            background-color: #f8fafc;
        }
    </style>
@endsection