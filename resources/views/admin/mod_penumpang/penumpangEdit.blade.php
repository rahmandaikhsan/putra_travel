@extends('admin.layouts.app')
@section('title', 'Edit Penumpang')

@section('content')
    <div class="container-fluid px-4 py-4">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.beranda') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.penumpang') }}" class="text-decoration-none">Data Penumpang</a></li>
                <li class="breadcrumb-item active">Edit Penumpang</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-box">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Edit Data Penumpang</h3>
                        <p class="text-muted mb-0">Perbarui informasi penumpang yang sudah terdaftar</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Form Column -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-transparent border-0 pt-4 pb-3 px-4">
                        <h5 class="mb-0 fw-semibold">Informasi Penumpang</h5>
                    </div>
                    <div class="card-body p-4">

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
                                    <div class="flex-grow-1">
                                        <strong>Terdapat kesalahan!</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.penumpang.update', $penumpang->id_penumpang) }}" method="POST" id="formPenumpang">
                            @csrf
                            @method('PUT')

                            <!-- ID Penumpang (Read Only) -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    ID Penumpang
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-hash text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control bg-light" 
                                           value="{{ $penumpang->id_penumpang }}"
                                           readonly>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>ID tidak dapat diubah
                                </div>
                            </div>

                            <!-- Kode Pemesanan (Read Only) -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Kode Pemesanan
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-receipt text-muted"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control bg-light" 
                                           value="{{ $penumpang->pemesanan?->kode_pemesanan ?? '-' }}"
                                           readonly>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>Kode pemesanan tidak dapat diubah
                                </div>
                            </div>

                            <!-- Nama Penumpang (Editable) -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Nama Penumpang <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-person text-primary"></i>
                                    </span>
                                    <input type="text" 
                                           name="nama_penumpang" 
                                           class="form-control border-start-0 @error('nama_penumpang') is-invalid @enderror" 
                                           placeholder="Masukkan nama lengkap penumpang"
                                           value="{{ old('nama_penumpang', $penumpang->nama_penumpang) }}"
                                           required>
                                </div>
                                @error('nama_penumpang')
                                    <div class="form-text text-danger">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>Nama sesuai identitas resmi
                                </div>
                            </div>

                            <!-- Kursi (Editable) -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Nomor Kursi <span class="text-muted">(Opsional)</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-calendar2-check text-primary"></i>
                                    </span>
                                    <select name="kursi_id" 
                                            class="form-select border-start-0 @error('kursi_id') is-invalid @enderror">
                                        <option value="">-- Tidak Memilih Kursi --</option>
                                        @foreach ($kursi as $k)
                                            <option value="{{ $k->id_kursi }}" 
                                                {{ old('kursi_id', $penumpang->kursi_id) == $k->id_kursi ? 'selected' : '' }}>
                                                {{ $k->nomor_kursi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('kursi_id')
                                    <div class="form-text text-danger">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Kursi saat ini: 
                                    @if($penumpang->kursi)
                                        <span class="badge bg-success-subtle text-success">{{ $penumpang->kursi->nomor_kursi }}</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning">Belum dipilih</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2 mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="bi bi-check-circle me-2"></i>Update Data
                                </button>
                                <a href="{{ route('admin.penumpang') }}" class="btn btn-light btn-lg px-4">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

            <!-- Info Column -->
            <div class="col-lg-4">
                <!-- Current Data Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-2">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>
                            <h6 class="mb-0 fw-semibold">Data Saat Ini</h6>
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">ID Penumpang</small>
                            <strong class="d-block">{{ $penumpang->id_penumpang }}</strong>
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Kode Pemesanan</small>
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $penumpang->pemesanan?->kode_pemesanan ?? '-' }}
                            </span>
                        </div>

                        <div class="mb-3 pb-3 border-bottom">
                            <small class="text-muted d-block mb-1">Nama Penumpang</small>
                            <strong class="d-block">{{ $penumpang->nama_penumpang }}</strong>
                        </div>

                        <div class="mb-0">
                            <small class="text-muted d-block mb-1">Status Kursi</small>
                            @if($penumpang->kursi)
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-check-circle me-1"></i>{{ $penumpang->kursi->nomor_kursi }}
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning px-3 py-2">
                                    <i class="bi bi-dash-circle me-1"></i>Belum Pilih Kursi
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tips Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-2">
                                <i class="bi bi-lightbulb-fill"></i>
                            </div>
                            <h6 class="mb-0 fw-semibold">Perhatian</h6>
                        </div>
                        <ul class="list-unstyled mb-0 small text-muted">
                            <li class="mb-2">
                                <i class="bi bi-exclamation-circle-fill text-warning me-2"></i>
                                ID dan Kode Pemesanan tidak dapat diubah
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Anda dapat mengubah nama penumpang
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Anda dapat mengganti atau memilih kursi
                            </li>
                            <li class="mb-0">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                Pastikan kursi belum digunakan
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-gradient-success text-white">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 opacity-75 small">Kursi Tersedia</p>
                                <h3 class="mb-0 fw-bold">{{ $kursi->count() }}</h3>
                            </div>
                            <div class="bg-white bg-opacity-25 rounded-3 p-3">
                                <i class="bi bi-check-circle fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
        .icon-box {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            box-shadow: 0 10px 25px rgba(240, 147, 251, 0.3);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .input-group-text {
            border: 1px solid #dee2e6;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #f093fb;
            box-shadow: 0 0 0 0.2rem rgba(240, 147, 251, 0.15);
        }

        .input-group .input-group-text {
            transition: all 0.3s ease;
        }

        .input-group:focus-within .input-group-text {
            background-color: #f093fb;
            border-color: #f093fb;
            color: white;
        }

        .breadcrumb-item a {
            color: #f093fb;
        }

        .breadcrumb-item a:hover {
            color: #f5576c;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(240, 147, 251, 0.4);
        }

        .card {
            transition: all 0.3s ease;
        }

        .form-label {
            color: #2c3e50;
            margin-bottom: 0.75rem;
        }

        .alert {
            border-left: 4px solid #dc3545;
        }

        .bg-light {
            background-color: #f8f9fa !important;
        }

        .form-control:read-only {
            cursor: not-allowed;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation feedback
            const form = document.getElementById('formPenumpang');

            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memperbarui...';
                submitBtn.disabled = true;
            });

            // Auto capitalize first letter of each word in nama_penumpang
            const namaInput = document.querySelector('input[name="nama_penumpang"]');
            if (namaInput) {
                namaInput.addEventListener('blur', function() {
                    this.value = this.value.split(' ')
                        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                        .join(' ');
                });
            }

            // Highlight changes
            const originalNama = "{{ $penumpang->nama_penumpang }}";
            const originalKursi = "{{ $penumpang->kursi_id ?? '' }}";

            form.addEventListener('input', function(e) {
                if (e.target.name === 'nama_penumpang') {
                    if (e.target.value !== originalNama) {
                        e.target.classList.add('border-warning');
                    } else {
                        e.target.classList.remove('border-warning');
                    }
                }

                if (e.target.name === 'kursi_id') {
                    if (e.target.value !== originalKursi) {
                        e.target.classList.add('border-warning');
                    } else {
                        e.target.classList.remove('border-warning');
                    }
                }
            });
        });
    </script>
@endsection