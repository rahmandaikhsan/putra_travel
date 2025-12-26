@extends('admin.layouts.app')
@section('title', 'Tambah Supir')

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

        .input-group .form-control {
            border-left: none;
        }

        .input-group:focus-within .input-group-text {
            border-color: #667eea;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #653a8b 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
            display: none;
        }

        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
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
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.supir') }}" class="text-decoration-none text-secondary">
                        Daftar Supir
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Supir</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Header Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body gradient-header text-white p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3">
                                <i class="bi bi-person-plus-fill fs-2"></i>
                            </div>
                            <div>
                                <h3 class="mb-1 fw-bold">Tambah Supir Baru</h3>
                                <p class="mb-0 opacity-90">Lengkapi informasi supir di bawah ini dengan benar</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('admin.store.supir') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <!-- Nama Supir -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Nama Supir <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text" name="nama_supir"
                                            class="form-control @error('nama_supir') is-invalid @enderror"
                                            placeholder="Masukkan nama lengkap supir" value="{{ old('nama_supir') }}"
                                            required>
                                    </div>
                                    @error('nama_supir')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Nomor HP -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Nomor HP <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-telephone"></i>
                                        </span>
                                        <input type="text" name="no_hp"
                                            class="form-control @error('no_hp') is-invalid @enderror"
                                            placeholder="Contoh: 08123456789" value="{{ old('no_hp') }}" required>
                                    </div>
                                    <small class="text-muted">Format: 08xx-xxxx-xxxx</small>
                                    @error('no_hp')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Nomor SIM -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Nomor SIM <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-card-heading"></i>
                                        </span>
                                        <input type="text" name="no_sim"
                                            class="form-control @error('no_sim') is-invalid @enderror"
                                            placeholder="Masukkan nomor SIM" value="{{ old('no_sim') }}" required>
                                    </div>
                                    @error('no_sim')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>



                                <!-- Alamat -->
                                <div class="col-12 mb-4">
                                    <label class="form-label fw-semibold">
                                        Alamat Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group align-items-start">
                                        <span class="input-group-text">
                                            <i class="bi bi-geo-alt"></i>
                                        </span>
                                        <textarea name="alamat" rows="3"
                                            class="form-control @error('alamat') is-invalid @enderror"
                                            placeholder="Masukkan alamat lengkap supir"
                                            required>{{ old('alamat') }}</textarea>
                                    </div>
                                    @error('alamat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Foto Supir -->
                                <div class="col-12 mb-4">
                                    <label class="form-label fw-semibold">
                                        Foto Supir
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-camera"></i>
                                        </span>
                                        <input type="file" name="photo"
                                            class="form-control @error('photo') is-invalid @enderror" accept="image/*"
                                            onchange="previewImage(event)">
                                    </div>
                                    <small class="text-muted">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
                                    @error('photo')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror

                                    <!-- Image Preview -->
                                    <div class="mt-3">
                                        <img id="preview" class="preview-image border shadow-sm" alt="Preview Foto">
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Action Buttons -->
                            <div class="d-flex gap-3 flex-wrap">
                                <button type="submit" class="btn btn-primary px-4 py-2">
                                    <i class="bi bi-save me-2"></i>Simpan Data
                                </button>
                                <a href="{{ route('admin.supir') }}" class="btn btn-outline-secondary px-4 py-2">
                                    <i class="bi bi-x-circle me-2"></i>Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="alert alert-info d-flex align-items-start mt-4 border-0 shadow-sm">
                    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                    <div>
                        <strong>Informasi Penting</strong>
                        <p class="mb-0 mt-1">
                            Pastikan semua data sudah benar sebelum menyimpan. Nomor HP dan SIM akan digunakan untuk
                            identifikasi dan komunikasi dengan supir.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

@endsection