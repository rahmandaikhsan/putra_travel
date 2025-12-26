@extends('admin.layouts.app')
@section('title', 'Daftar Rute')

@section('content')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --hover-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .gradient-card {
            background: var(--primary-gradient);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .gradient-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.1) 100%);
            pointer-events: none;
        }

        .card {
            border: none;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border-radius: 1rem;
        }

        .table-card {
            border-radius: 1rem;
            overflow: hidden;
        }

        .table thead th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            background-color: #f8fafc;
            color: #64748b;
            padding: 1rem 1.5rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .table tbody td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        .btn-modern {
            padding: 0.5rem 1.25rem;
            border-radius: 9999px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-modern {
            background: var(--primary-gradient);
            border: none;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
        }

        .btn-primary-modern:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 8px -1px rgba(79, 70, 229, 0.4);
            color: white;
        }

        .btn-action-group .btn {
            border-radius: 0.5rem;
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            color: #94a3b8;
            font-size: 1.1rem;
            line-height: 1;
        }

        .avatar-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
        }

        .empty-state-icon {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.beranda') }}" class="text-decoration-none text-muted">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Daftar Rute</li>
            </ol>
        </nav>

        <!-- Header Section -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Daftar Rute</h2>
                <p class="text-muted mb-0">Kelola informasi rute perjalanan travel.</p>
            </div>
            <a href="{{ route('admin.rute.travel.create') }}" class="btn btn-modern btn-primary-modern">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Rute Baru</span>
            </a>
        </div>

        <!-- Stats Card -->
        <div class="row mb-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card gradient-card text-white h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-white-50 mb-1 fw-medium">Total Rute Aktif</p>
                                <h1 class="display-5 fw-bold mb-0">{{ $rutes->count() }}</h1>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-circle p-3 shadow-sm backdrop-blur">
                                <i class="bi bi-map fs-2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- content Table -->
        <div class="card table-card bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead>
                            <tr>
                                <th class="ps-4" style="width: 5%;">No</th>
                                <th style="width: 15%;">Kode Rute</th>
                                <th style="width: 40%;">Kota Asal</th>
                                <th style="width: 40%;">Kota Tujuan</th>
                                <th style="width: 15%;">Harga</th>
                                <th class="text-center pe-4" style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rutes as $rute)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                    <td>{{ $rute->kode_rute }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-placeholder">
                                                <i class="bi bi-geo-alt-fill"></i>
                                            </div>
                                            <span class="fw-medium text-dark">{{ $rute->kota_asal }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-placeholder" style="background: #ecfdf5; color: #10b981;">
                                                <i class="bi bi-geo-fill"></i>
                                            </div>
                                            <span class="fw-medium text-dark">{{ $rute->kota_tujuan }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $rute->harga }}</td>
                                    <td class="text-center pe-4">
                                        <div class="btn-action-group d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.rute.travel.edit', $rute->id_rute) }}"
                                                class="btn btn-light text-primary border-0" data-bs-toggle="tooltip"
                                                title="Edit Rute">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('admin.rute.travel.delete', $rute->id_rute) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light text-danger border-0"
                                                    data-bs-toggle="tooltip" title="Hapus Rute">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class="bi bi-map empty-state-icon"></i>
                                            <h5 class="fw-bold text-dark mb-2">Belum Ada Rute</h5>
                                            <p class="text-muted mb-4">Silakan tambahkan rute perjalanan baru untuk memulai.</p>
                                            <a href="{{ route('admin.rute.travel.create') }}"
                                                class="btn btn-modern btn-primary-modern">
                                                <i class="bi bi-plus-lg"></i>
                                                <span>Buat Rute Sekarang</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Optional: Initialize Tooltips if using Bootstrap 5 -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endsection