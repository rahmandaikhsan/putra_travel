@extends('admin.layouts.app')
@section('title', 'Data Pemesanan')
@section('content')

    <div class="container-fluid px-4 py-4">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0 mb-2">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.beranda') }}" class="text-decoration-none d-flex align-items-center gap-1"
                        style="color: #6c757d; font-size: 0.9rem;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li class="breadcrumb-item active fw-semibold" aria-current="page" style="font-size: 0.9rem;">
                    Data Pemesanan
                </li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 class="fw-bold mb-2 d-flex align-items-center gap-2" style="color: #1e293b;">
                    <div class="rounded-3 p-2 d-flex align-items-center justify-content-center"
                        style="background: linear-gradient(135deg, #667eea, #764ba2); width: 48px; height: 48px;">
                        <svg width="24" height="24" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M6 2L3 6v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V6l-3-4H6zM3.8 6h16.4M16 10a4 4 0 1 1-8 0">
                            </path>
                        </svg>
                    </div>
                    <span>Data Pemesanan</span>
                </h2>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">
                    @if($bulan && $tahun)
                        Laporan Bulan {{ $bulanList[$bulan] }} {{ $tahun }}
                    @else
                        Lihat semua pemesanan dari pengguna
                    @endif
                </p>
            </div>

            <!-- Tombol Cetak -->
            <div class="d-flex gap-2">
                <a href="{{ route('admin.pemesanan.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                    class="btn btn-danger shadow-sm d-flex align-items-center gap-2"
                    style="border-radius: 12px; padding: 12px 24px; border: none;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span class="fw-semibold">Cetak Laporan</span>
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
            <div class="card-body">
                <h6 class="fw-semibold mb-3" style="color: #1e293b;">Filter Laporan</h6>
                <form action="{{ route('admin.pemesanan') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label text-muted" style="font-size: 0.875rem;">Bulan</label>
                        <select name="bulan" class="form-select" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                            @foreach($bulanList as $key => $value)
                                <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted" style="font-size: 0.875rem;">Tahun</label>
                        <select name="tahun" class="form-select" style="border-radius: 10px; border: 1px solid #e2e8f0;">
                            @foreach($tahunList as $year)
                                <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary" style="border-radius: 10px; padding: 10px 24px;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M21 21l-6-6m2-5a7 7 0 1 1-14 0 7 7 0 0 1 14 0z"></path>
                            </svg>
                            Filter Data
                        </button>
                        <a href="{{ route('admin.pemesanan') }}" class="btn btn-outline-secondary"
                            style="border-radius: 10px; padding: 10px 24px;">
                            Reset Filter
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #3b82f6;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Total Pemesanan</p>
                                <h4 class="mb-0 fw-bold">{{ $totalPemesanan }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(59, 130, 246, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M6 2L3 6v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V6l-3-4H6zM3.8 6h16.4M16 10a4 4 0 1 1-8 0">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #f59e0b;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Pending</p>
                                <h4 class="mb-0 fw-bold">{{ $totalPending }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(245, 158, 11, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#f59e0b" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #10b981;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Completed</p>
                                <h4 class="mb-0 fw-bold">{{ $totalCompleted }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(16, 185, 129, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#10b981" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #ef4444;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Canceled</p>
                                <h4 class="mb-0 fw-bold">{{ $totalCanceled }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(239, 68, 68, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#ef4444" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table Card -->
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">

            <!-- Card Header -->
            <div class="card-header bg-white border-0 p-4" style="border-radius: 16px 16px 0 0;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="mb-1 fw-bold" style="color: #1e293b;">Tabel Data Pemesanan</h5>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">
                            @if($bulan && $tahun)
                                Menampilkan data pemesanan bulan {{ $bulanList[$bulan] }} {{ $tahun }}
                            @else
                                Menampilkan semua data pemesanan dari pengguna
                            @endif
                        </p>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-0"
                            style="border-radius: 10px; padding: 12px 16px; border: none; background: #d1fae5; color: #065f46;">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>{{ session('success') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card Body with Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    No</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Kode Pemesanan</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Kode Booking</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Nama Pemesan</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Kontak</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Tanggal Pemesanan</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Status</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Total Harga</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pemesanan as $p)
                                <tr class="border-bottom" data-status="{{ $p->status_pemesanan }}"
                                    style="transition: all 0.2s ease;">
                                    <!-- No -->
                                    <td class="px-4 py-3">
                                        <span class="badge"
                                            style="background-color: #f1f5f9; color: #475569; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                            {{ $loop->iteration + (($pemesanan->currentPage() - 1) * $pemesanan->perPage()) }}
                                        </span>
                                    </td>

                                    <!-- Kode Pemesanan -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div>
                                                <span class="fw-semibold d-block" style="font-size: 0.9rem; color: #1e293b;">
                                                    {{ $p->kode_pemesanan }}
                                                </span>
                                                <small class="text-muted">
                                                    {{ $p->total_penumpang }} penumpang
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Nama Pemesan -->
                                    <td class="px-4 py-3">
                                        <div>
                                            <span class="fw-semibold d-block" style="font-size: 0.9rem; color: #1e293b;">
                                                {{ $p->kode_booking }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Nama Pemesan -->
                                    <td class="px-4 py-3">
                                        <div>
                                            <span class="fw-semibold d-block" style="font-size: 0.9rem; color: #1e293b;">
                                                {{ $p->nama_pemesan }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Kontak -->
                                    <td class="px-4 py-3">
                                        <div>
                                            <div class="mb-1">
                                                <span style="font-size: 0.85rem; color: #475569;">{{ $p->email_pemesan }}</span>
                                            </div>
                                            <div>
                                                <span style="font-size: 0.85rem; color: #475569;">{{ $p->no_telp }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Tanggal Pemesanan -->
                                    <td class="px-4 py-3">
                                        <div>
                                            <span style="font-size: 0.9rem; color: #475569; font-weight: 500;">
                                                {{ \Carbon\Carbon::parse($p->tanggal_pemesanan)->format('d M Y') }}
                                            </span>
                                            <br>
                                            <small class="text-muted" style="font-size: 0.8rem;">
                                                {{ \Carbon\Carbon::parse($p->tanggal_pemesanan)->format('H:i') }} WIB
                                            </small>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-3">
                                        @if ($p->status_pemesanan === 'pending')
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #fef3c7; color: #d97706; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Pending
                                            </span>
                                        @elseif ($p->status_pemesanan === 'completed')
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #dcfce7; color: #16a34a; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Completed
                                            </span>
                                        @else
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #fee2e2; color: #dc2626; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Canceled
                                            </span>
                                        @endif
                                        @if($p->metode_pembayaran)
                                            <div class="mt-1">
                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                    {{ $p->metode_pembayaran }}
                                                </small>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Total Harga -->
                                    <td class="px-4 py-3">
                                        <span style="font-size: 0.9rem; color: #475569; font-weight: 600;">
                                            Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.pemesanan.cetak.detail', $p->id_pemesanan) }}"
                                                class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1"
                                                style="border-radius: 8px; padding: 6px 12px;" title="Cetak Detail">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                                    <path
                                                        d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                                    </path>
                                                    <rect x="6" y="14" width="12" height="8"></rect>
                                                </svg>
                                                Cetak
                                            </a>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <svg width="80" height="80" fill="none" stroke="#cbd5e1" stroke-width="2"
                                            viewBox="0 0 24 24" class="mb-3">
                                            <path
                                                d="M6 2L3 6v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2V6l-3-4H6zM3.8 6h16.4M16 10a4 4 0 1 1-8 0">
                                            </path>
                                        </svg>
                                        <h5 class="text-muted">Belum ada data pemesanan</h5>
                                        <p class="text-muted mb-0">
                                            @if($bulan && $tahun)
                                                Tidak ada pemesanan pada bulan {{ $bulanList[$bulan] }} {{ $tahun }}
                                            @else
                                                Belum ada pengguna yang melakukan pemesanan
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Card Footer with Pagination -->
            @if($pemesanan->hasPages())
                <div class="card-footer bg-white border-0 px-4 py-3" style="border-radius: 0 0 16px 16px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0" style="font-size: 0.875rem;">
                                Menampilkan {{ $pemesanan->firstItem() }} - {{ $pemesanan->lastItem() }} dari
                                {{ $totalPemesanan }} data
                            </p>
                        </div>
                        <div>
                            {{ $pemesanan->appends(['bulan' => $bulan, 'tahun' => $tahun])->links() }}
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

    <style>
        /* Breadcrumb Custom */
        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            color: #94a3b8;
            font-size: 1.2rem;
        }

        /* Table Row Hover */
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.001);
        }

        /* Button Hover Effects */
        .btn-sm:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        }

        /* Smooth Transitions */
        * {
            transition: all 0.2s ease;
        }

        /* Badge Pulse Animation */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        .badge svg {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Pagination Custom */
        .pagination .page-link {
            border-radius: 8px;
            border: none;
            color: #64748b;
            margin: 0 4px;
            transition: all 0.2s ease;
        }

        .pagination .page-link:hover {
            background-color: #e2e8f0;
            color: #475569;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 6px rgba(102, 126, 234, 0.2);
        }
    </style>

@endsection