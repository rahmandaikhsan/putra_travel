@extends('admin.layouts.app')
@section('title', 'Data Penumpang')

@section('content')
    <div class="container-fluid px-4 py-4">

        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold mb-1">Data Penumpang</h3>
                        <p class="text-muted mb-0">Kelola data penumpang dari pemesanan online</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary btn-lg" onclick="window.location.reload()">
                            <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 bg-gradient-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 opacity-75">Total Penumpang</p>
                                <h4 class="mb-0 fw-bold">{{ $penumpang->total() }}</h4>
                            </div>
                            <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                <i class="bi bi-people fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Table Card -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-0 pt-4 pb-3 px-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0 fw-semibold">Daftar Penumpang</h5>
                    </div>
                    <div class="col-auto">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control border-0 bg-light" placeholder="Cari penumpang..."
                                id="searchInput">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-muted fw-semibold" style="width: 60px;">No</th>
                                <th class="py-3 text-muted fw-semibold">ID Penumpang</th>
                                <th class="py-3 text-muted fw-semibold">Kode Pemesanan</th>
                                <th class="py-3 text-muted fw-semibold">Tanggal Pemesanan</th>
                                <th class="py-3 text-muted fw-semibold">No Kursi</th>
                                <th class="py-3 text-muted fw-semibold">Nama Penumpang</th>
                                <th class="py-3 text-muted fw-semibold text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penumpang as $p)
                                <tr class="border-bottom">
                                    <td class="px-4 py-3">
                                        <span class="badge bg-light text-dark rounded-pill">{{ $loop->iteration }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="fw-semibold text-dark">{{ $p->id_penumpang }}</span>
                                    </td>
                                    <td class="py-3">
                                        @if($p->pemesanan?->kode_pemesanan)
                                            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                                {{ $p->pemesanan->kode_pemesanan }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        @if($p->pemesanan?->tanggal_pemesanan)
                                            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                                {{ $p->pemesanan->tanggal_pemesanan }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        @if($p->kursi?->nomor_kursi)
                                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                                <i class="bi bi-check-circle me-1"></i>{{ $p->kursi->nomor_kursi }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                                <i class="bi bi-dash-circle me-1"></i>Belum Pilih
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary-subtle text-primary me-2">
                                                {{ strtoupper(substr($p->nama_penumpang, 0, 1)) }}
                                            </div>
                                            <span class="fw-medium">{{ $p->nama_penumpang }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="btn-group shadow-sm" role="group">
                                            <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                                data-bs-target="#detailModal{{ $p->id_penumpang }}" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="{{ route('admin.penumpang.edit', $p->id_penumpang) }}"
                                                class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                            <p class="mb-0">Belum ada data penumpang</p>
                                            <small>Data akan muncul setelah ada pemesanan online</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($penumpang->hasPages())
                <div class="card-footer bg-transparent border-0 pt-3 pb-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Menampilkan {{ $penumpang->firstItem() }} - {{ $penumpang->lastItem() }} dari
                            {{ $penumpang->total() }} data
                        </div>
                        <div>
                            {{ $penumpang->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>

    <!-- MODAL SECTION - DIPINDAHKAN KE LUAR TABEL -->
    @foreach ($penumpang as $p)
        <div class="modal fade" id="detailModal{{ $p->id_penumpang }}" tabindex="-1"
            aria-labelledby="detailModalLabel{{ $p->id_penumpang }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" id="detailModalLabel{{ $p->id_penumpang }}">Detail Penumpang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 pb-4">
                        <div class="text-center mb-4">
                            <div class="avatar-circle-large bg-primary-subtle text-primary mx-auto mb-3">
                                {{ strtoupper(substr($p->nama_penumpang, 0, 1)) }}
                            </div>
                            <h5 class="fw-bold mb-1">{{ $p->nama_penumpang }}</h5>
                            <span class="badge bg-primary-subtle text-primary">{{ $p->id_penumpang }}</span>
                        </div>

                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0 py-3 border-top">
                                <div class="d-flex align-items-center">
                                    <div class="icon-sm bg-primary-subtle text-primary rounded me-3">
                                        <i class="bi bi-receipt"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Kode Pemesanan</small>
                                        <strong>{{ $p->pemesanan?->kode_pemesanan ?? '-' }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="list-group-item px-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-sm bg-success-subtle text-success rounded me-3">
                                        <i class="bi bi-calendar2-check"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">Nomor Kursi</small>
                                        <strong>{{ $p->kursi?->nomor_kursi ?? 'Belum dipilih' }}</strong>
                                    </div>
                                </div>
                            </div>

                            @if($p->pemesanan)
                                        <div class="list-group-item px-0 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-sm bg-info-subtle text-info rounded me-3">
                                                    <i class="bi bi-calendar-event"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <small class="text-muted d-block">Tanggal Pemesanan</small>
                                                    <strong>
                                                        {{ $p->pemesanan?->tanggal_pemesanan
                                ? \Carbon\Carbon::parse($p->pemesanan->tanggal_pemesanan)->format('d M Y, H:i')
                                : '-' }}
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                            @endif

                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                        <a href="{{ route('admin.penumpang.edit', $p->id_penumpang) }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i>Edit Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .avatar-circle-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 32px;
        }

        .icon-sm {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.001);
        }

        .btn-group .btn {
            border-radius: 0;
        }

        .btn-group .btn:first-child {
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
        }

        .btn-group .btn:last-child {
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }

        .card {
            transition: all 0.3s ease;
        }

        .input-group .form-control:focus {
            box-shadow: none;
            background-color: #fff;
        }

        .badge {
            font-weight: 500;
            font-size: 0.85rem;
        }

        /* Fix untuk modal */
        .modal {
            z-index: 1055 !important;
        }

        .modal-backdrop {
            z-index: 1050 !important;
        }

        .modal-content {
            pointer-events: auto;
        }
    </style>

    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Simple search functionality
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keyup', function () {
                    const filter = this.value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');

                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(filter) ? '' : 'none';
                    });
                });
            }

            // Pastikan modal berfungsi dengan baik
            var modalElements = document.querySelectorAll('.modal');
            modalElements.forEach(function (modalEl) {
                modalEl.addEventListener('show.bs.modal', function () {
                    // Tambahkan class untuk memastikan modal muncul
                    document.body.classList.add('modal-open');
                });

                modalEl.addEventListener('hidden.bs.modal', function () {
                    // Cleanup backdrop jika ada yang tertinggal
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(backdrop => backdrop.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                });
            });
        });
    </script>
@endsection