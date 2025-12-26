@extends('admin.layouts.app')
@section('title', 'Edit Mobil')

@section('content')

<div class="container py-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0 mb-3">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.beranda') }}" class="text-decoration-none">
                    <i class="fas fa-home"></i> Beranda
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.mobil') }}" class="text-decoration-none">Daftar Mobil</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Edit Mobil</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-12">

            <!-- Header Card -->
            <div class="card shadow-lg mb-4">
                <div class="card-body bg-warning text-white rounded-top">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-opacity-25 p-3 rounded">
                            <i class="fas fa-car-side fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">Edit Mobil</h3>
                            <p class="mb-0 text-light">Perbarui informasi mobil di bawah ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card shadow-lg">
                <div class="card-body p-4">

                    <form action="{{ route('admin.Mobil.update', $mobil->id_mobil) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Pilih Supir --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Supir <span class="text-danger">*</span></label>
                            <select name="id_supir" class="form-select" required>
                                <option value="">-- Pilih Supir --</option>
                                @foreach($supirs as $supir)
                                    <option value="{{ $supir->id_supir }}"
                                        {{ $mobil->id_supir == $supir->id_supir ? 'selected' : '' }}>
                                        {{ $supir->nama_supir }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nama Mobil --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Mobil <span class="text-danger">*</span></label>
                            <input type="text" name="nama_mobil" class="form-control"
                                   value="{{ $mobil->nama_mobil }}" required>
                        </div>

                        {{-- Nomor Plat --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Plat <span class="text-danger">*</span></label>
                            <input type="text" name="no_plat" class="form-control"
                                   value="{{ $mobil->no_plat }}" required>
                        </div>

                        {{-- Total Kursi --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Total Kursi <span class="text-danger">*</span></label>
                            <input type="number" name="kursi_total" class="form-control"
                                   value="{{ $mobil->kursi_total }}" required>
                        </div>

                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Mobil</label>
                            <select name="status" class="form-select">
                                <option value="tersedia" {{ $mobil->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="sedang_berangkat" {{ $mobil->status == 'sedang_berangkat' ? 'selected' : '' }}>Sedang Berangkat</option>
                                <option value="tidak_aktif" {{ $mobil->status == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>

                        <hr class="my-4">

                        {{-- Tombol --}}
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-warning px-4 text-white">
                                <i class="fas fa-save me-2"></i> Update Data
                            </button>

                            <a href="{{ route('admin.mobil') }}" class="btn btn-outline-secondary px-4">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
