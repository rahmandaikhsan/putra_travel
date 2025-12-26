@extends('admin.layouts.app')
@section('title', 'Tambah Mobil')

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
                <li class="breadcrumb-item active" aria-current="page">Tambah Mobil</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-12">

                <!-- Header Card -->
                <div class="card shadow-lg mb-4">
                    <div class="card-body bg-primary text-white rounded-top">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-opacity-25 p-3 rounded">
                                <i class="fas fa-car-side fa-2x"></i>
                            </div>
                            <div>
                                <h3 class="mb-0 fw-bold">Tambah Mobil Baru</h3>
                                <p class="mb-0 text-light">Lengkapi informasi mobil di bawah ini</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="card shadow-lg">
                    <div class="card-body p-4">

                        <form action="{{ route('admin.store.mobil') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- Pilih Supir --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Supir <span class="text-danger">*</span></label>
                                <select name="id_supir" class="form-select" required>
                                    <option value="">-- Pilih Supir --</option>
                                    @foreach($supirs as $supir)
                                        <option value="{{ $supir->id_supir }}">{{ $supir->nama_supir }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Nama Mobil --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Mobil <span class="text-danger">*</span></label>
                                <input type="text" name="nama_mobil" class="form-control" placeholder="Contoh: Toyota Hiace"
                                    required>
                            </div>

                            {{-- Nomor Plat --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nomor Plat <span class="text-danger">*</span></label>
                                <input type="text" name="no_plat" class="form-control" placeholder="Contoh: BA 1234 CD"
                                    required>
                            </div>

                            {{-- Total Kursi --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Total Kursi <span class="text-danger">*</span></label>
                                <input type="number" name="kursi_total" class="form-control" placeholder="Contoh: 12"
                                    required>
                            </div>





                            {{-- Status --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status Mobil</label>
                                <select name="status" class="form-select">
                                    <option value="tersedia">Tersedia</option>
                                    <option value="sedang_berangkat">Sedang Berangkat</option>
                                    <option value="tidak_aktif">Tidak Aktif</option>
                                </select>
                            </div>

                            <hr class="my-4">

                            {{-- Tombol --}}
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i> Simpan Data
                                </button>

                                <a href="{{ route('admin.mobil') }}" class="btn btn-outline-secondary px-4">
                                    Batal
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

                <!-- Info Card -->
                <div class="alert alert-info d-flex align-items-start mt-4">
                    <i class="fas fa-info-circle fa-lg me-3 mt-1"></i>
                    <div>
                        <strong>Informasi</strong><br>
                        Pastikan data mobil yang kamu input sudah benar sebelum menyimpan.
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection