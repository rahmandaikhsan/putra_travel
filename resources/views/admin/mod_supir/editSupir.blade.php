@extends('admin.layouts.app')
@section('title', 'Edit Supir')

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
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }

        .current-photo {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .current-photo:hover {
            transform: scale(1.05);
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
            display: none;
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

        .photo-wrapper {
            position: relative;
            display: inline-block;
        }

        .photo-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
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
                <li class="breadcrumb-item active" aria-current="page">Edit Supir</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Header Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body gradient-header text-white p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3">
                                <i class="bi bi-pencil-square fs-2"></i>
                            </div>
                            <div>
                                <h3 class="mb-1 fw-bold">Edit Data Supir</h3>
                                <p class="mb-0 opacity-90">Perbarui informasi supir:
                                    <strong>{{ $supir->nama_supir }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('admin.supir.update', $supir->id_supir) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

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
                                            placeholder="Masukkan nama lengkap supir"
                                            value="{{ old('nama_supir', $supir->nama_supir) }}" required>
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
                                            placeholder="Contoh: 08123456789" value="{{ old('no_hp', $supir->no_hp) }}"
                                            required>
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
                                            placeholder="Masukkan nomor SIM" value="{{ old('no_sim', $supir->no_sim) }}"
                                            required>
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
                                            required>{{ old('alamat', $supir->alamat) }}</textarea>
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

                                    <!-- Current Photo -->
                                    @if($supir->photo)
                                        <div class="mb-3">
                                            <p class="text-muted small mb-2">Foto Saat Ini:</p>
                                            <div class="photo-wrapper">
                                                <img src="{{ asset('storage/' . $supir->photo) }}"
                                                    class="current-photo border shadow-sm" alt="Foto {{ $supir->nama_supir }}"
                                                    data-bs-toggle="modal" data-bs-target="#photoModal">
                                                <div class="photo-badge">
                                                    <i class="bi bi-check"></i>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Upload New Photo -->
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-camera"></i>
                                        </span>
                                        <input type="file" name="photo"
                                            class="form-control @error('photo') is-invalid @enderror" accept="image/*"
                                            onchange="previewImage(event)">
                                    </div>
                                    <small class="text-muted">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG,
                                        JPEG (Maks. 2MB)</small>
                                    @error('photo')
                                        <small class="text-danger d-block">{{ $message }}</small>
                                    @enderror

                                    <!-- New Image Preview -->
                                    <div class="mt-3">
                                        <img id="preview" class="preview-image border shadow-sm" alt="Preview Foto Baru">
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Action Buttons -->
                            <div class="d-flex gap-3 flex-wrap">
                                <button type="submit" class="btn btn-primary px-4 py-2">
                                    <i class="bi bi-save me-2"></i>Perbarui Data
                                </button>
                                <a href="{{ route('admin.supir') }}" class="btn btn-outline-secondary px-4 py-2">
                                    <i class="bi bi-x-circle me-2"></i>Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="alert alert-warning d-flex align-items-start mt-4 border-0 shadow-sm">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                    <div>
                        <strong>Perhatian</strong>
                        <p class="mb-0 mt-1">
                            Pastikan data yang diubah sudah benar. Perubahan akan langsung tersimpan ke sistem.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Photo Modal -->
    @if($supir->photo)
        <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">Foto {{ $supir->nama_supir }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center p-0">
                        <img src="{{ asset('storage/' . $supir->photo) }}" alt="{{ $supir->nama_supir }}" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    @endif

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