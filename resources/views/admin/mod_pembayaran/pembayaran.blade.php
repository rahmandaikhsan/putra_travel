@extends('admin.layouts.app')
@section('title', 'Data Pembayaran')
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
                    Data Pembayaran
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
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                        </svg>
                    </div>
                    <span>Data Pembayaran</span>
                </h2>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">
                    @if($bulan && $tahun)
                        Laporan Bulan {{ $bulanList[$bulan] }} {{ $tahun }}
                    @else
                        Kelola status pembayaran pengguna
                    @endif
                </p>
            </div>

            <!-- Tombol Cetak -->
            <div class="d-flex gap-2">
                <a href="{{ route('admin.pembayaran.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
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
                <form action="{{ route('admin.pembayaran') }}" method="GET" class="row g-3">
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
                        <a href="{{ route('admin.pembayaran') }}" class="btn btn-outline-secondary"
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Total Pembayaran</p>
                                <h4 class="mb-0 fw-bold">{{ $totalPembayaran }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(59, 130, 246, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Menunggu</p>
                                <h4 class="mb-0 fw-bold">{{ $totalMenunggu }}</h4>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Dikonfirmasi</p>
                                <h4 class="mb-0 fw-bold">{{ $totalDikonfirmasi }}</h4>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Kadaluarsa</p>
                                <h4 class="mb-0 fw-bold">{{ $totalKadaluarsa }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(239, 68, 68, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#ef4444" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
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
                        <h5 class="mb-1 fw-bold" style="color: #1e293b;">Tabel Data Pembayaran</h5>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">
                            @if($bulan && $tahun)
                                Menampilkan data pembayaran bulan {{ $bulanList[$bulan] }} {{ $tahun }}
                            @else
                                Menampilkan semua data pembayaran - Klik tombol dropdown untuk ubah status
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
                                    Kode Pembayaran</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Kode Pemesanan</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Nama Pemesan</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Tanggal Pembayaran</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Metode</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Status</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Total Bayar</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembayaran as $pb)
                                <tr class="border-bottom" data-status="{{ $pb->status_pembayaran }}"
                                    style="transition: all 0.2s ease;">
                                    <!-- No -->
                                    <td class="px-4 py-3">
                                        <span class="badge"
                                            style="background-color: #f1f5f9; color: #475569; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                            {{ $loop->iteration + (($pembayaran->currentPage() - 1) * $pembayaran->perPage()) }}
                                        </span>
                                    </td>

                                    <!-- Kode Pembayaran -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div>
                                                <span class="fw-semibold d-block" style="font-size: 0.9rem; color: #1e293b;">
                                                    {{ $pb->kode_pembayaran }}
                                                </span>
                                                @if ($pb->bukti_pembayaran)
                                                    <a href="{{ asset($pb->bukti_pembayaran) }}" target="_blank"
                                                        class="text-decoration-none text-primary" style="font-size: 0.75rem;">
                                                        Lihat Bukti
                                                    </a>
                                                @endif

                                            </div>
                                        </div>
                                    </td>

                                    <!-- Kode Pemesanan -->
                                    <td class="px-4 py-3">
                                        <span style="font-size: 0.9rem; color: #475569; font-weight: 500;">
                                            {{ $pb->pemesanan->kode_pemesanan ?? '-' }}
                                        </span>
                                    </td>

                                    <!-- Nama Pemesan -->
                                    <td class="px-4 py-3">
                                        <div>
                                            <span class="fw-semibold d-block" style="font-size: 0.9rem; color: #1e293b;">
                                                {{ $pb->pemesanan->nama_pemesan ?? '-' }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Tanggal Pembayaran -->
                                    <td class="px-4 py-3">
                                        <div>
                                            @if($pb->tanggal_pembayaran)
                                                <span style="font-size: 0.9rem; color: #475569; font-weight: 500;">
                                                    {{ \Carbon\Carbon::parse($pb->tanggal_pembayaran)->format('d M Y') }}
                                                </span>
                                                <br>
                                                <small class="text-muted" style="font-size: 0.8rem;">
                                                    {{ \Carbon\Carbon::parse($pb->tanggal_pembayaran)->format('H:i') }} WIB
                                                </small>
                                            @else
                                                <span class="text-muted" style="font-size: 0.85rem;">
                                                    Belum bayar
                                                </span>
                                                <br>
                                                @if($pb->batas_waktu)
                                                    <small class="text-danger" style="font-size: 0.75rem;">
                                                        Batas: {{ \Carbon\Carbon::parse($pb->batas_waktu)->format('d M H:i') }}
                                                    </small>
                                                @endif
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Metode Pembayaran -->
                                    <td class="px-4 py-3">
                                        @if($pb->metode_pembayaran === 'transfer_bank')
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #e0f2fe; color: #0369a1; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1H2zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V7z" />
                                                </svg>
                                                Transfer Bank
                                            </span>
                                        @else
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #f0f9ff; color: #0c4a6e; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917z" />
                                                </svg>
                                                E-Wallet
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Status Pembayaran -->
                                    <td class="px-4 py-3">
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-sm dropdown-toggle status-btn 
                                                                                                                                                                                                                                                                @if($pb->status_pembayaran === 'menunggu') btn-warning
                                                                                                                                                                                                                                                                @elseif($pb->status_pembayaran === 'dikonfirmasi') btn-success
                                                                                                                                                                                                                                                                @elseif($pb->status_pembayaran === 'kadaluarsa') btn-secondary
                                                                                                                                                                                                                                                                @else btn-danger @endif"
                                                type="button" id="statusDropdown{{ $pb->id_pembayaran }}"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                style="border-radius: 8px; padding: 6px 12px; font-weight: 600; border: none;"
                                                data-id="{{ $pb->id_pembayaran }}" data-current="{{ $pb->status_pembayaran }}">
                                                @if($pb->status_pembayaran === 'menunggu')
                                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"
                                                        class="me-1">
                                                        <circle cx="8" cy="8" r="8" />
                                                    </svg>
                                                    Menunggu
                                                @elseif($pb->status_pembayaran === 'dikonfirmasi')
                                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"
                                                        class="me-1">
                                                        <path
                                                            d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                                    </svg>
                                                    Dikonfirmasi
                                                @elseif($pb->status_pembayaran === 'kadaluarsa')
                                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"
                                                        class="me-1">
                                                        <path
                                                            d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                                                        <path
                                                            d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z" />
                                                    </svg>
                                                    Kadaluarsa
                                                @else
                                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"
                                                        class="me-1">
                                                        <path
                                                            d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                                    </svg>
                                                    Dibatalkan
                                                @endif
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="statusDropdown{{ $pb->id_pembayaran }}">
                                                <li>
                                                    <a class="dropdown-item status-option" href="#" data-status="menunggu">
                                                        <span class="badge bg-warning me-2">●</span>
                                                        Menunggu
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item status-option" href="#" data-status="dikonfirmasi">
                                                        <span class="badge bg-success me-2">●</span>
                                                        Dikonfirmasi
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item status-option" href="#" data-status="kadaluarsa">
                                                        <span class="badge bg-secondary me-2">●</span>
                                                        Kadaluarsa
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item status-option" href="#" data-status="dibatalkan">
                                                        <span class="badge bg-danger me-2">●</span>
                                                        Dibatalkan
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>

                                    <!-- Total Bayar -->
                                    <td class="px-4 py-3">
                                        <span style="font-size: 0.9rem; color: #475569; font-weight: 600;">
                                            Rp {{ number_format($pb->tot_bayar, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.pembayaran.cetak.detail', $pb->id_pembayaran) }}"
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
                                    <td colspan="9" class="text-center py-5">
                                        <svg width="80" height="80" fill="none" stroke="#cbd5e1" stroke-width="2"
                                            viewBox="0 0 24 24" class="mb-3">
                                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                        </svg>
                                        <h5 class="text-muted">Belum ada data pembayaran</h5>
                                        <p class="text-muted mb-0">
                                            @if($bulan && $tahun)
                                                Tidak ada pembayaran pada bulan {{ $bulanList[$bulan] }} {{ $tahun }}
                                            @else
                                                Belum ada pembayaran yang dilakukan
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
            @if($pembayaran->hasPages())
                <div class="card-footer bg-white border-0 px-4 py-3" style="border-radius: 0 0 16px 16px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0" style="font-size: 0.875rem;">
                                Menampilkan {{ $pembayaran->firstItem() }} - {{ $pembayaran->lastItem() }} dari
                                {{ $totalPembayaran }} data
                            </p>
                        </div>
                        <div>
                            {{ $pembayaran->appends(['bulan' => $bulan, 'tahun' => $tahun])->links() }}
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get current filter values
            const currentBulan = '{{ $bulan ?? "" }}';
            const currentTahun = '{{ $tahun ?? "" }}';

            // Handle status change
            document.querySelectorAll('.status-option').forEach(option => {
                option.addEventListener('click', function (e) {
                    e.preventDefault();

                    const button = this.closest('.dropdown').querySelector('.status-btn');
                    const pembayaranId = button.getAttribute('data-id');
                    const newStatus = this.getAttribute('data-status');
                    const currentStatus = button.getAttribute('data-current');

                    console.log('Changing status:', {
                        id: pembayaranId,
                        from: currentStatus,
                        to: newStatus
                    });

                    if (newStatus === currentStatus) {
                        showToast('info', 'Status sudah sama');
                        return;
                    }

                    // Show confirmation
                    let confirmMessage = 'Ubah status pembayaran menjadi "' + newStatus + '"?';
                    if (newStatus === 'dikonfirmasi') {
                        confirmMessage = 'Konfirmasi pembayaran ini? Status pemesanan akan otomatis berubah menjadi "completed".';
                    } else if (newStatus === 'dibatalkan' || newStatus === 'kadaluarsa') {
                        confirmMessage = 'Ubah status menjadi "' + newStatus + '"? Status pemesanan akan otomatis berubah menjadi "canceled".';
                    }

                    if (!confirm(confirmMessage)) return;

                    // Build URL properly using Laravel route helper
                    let url = '{{ route("admin.pembayaran.toggle-status", ":ID") }}'.replace(':ID', pembayaranId);

                    // Add query parameters if exist
                    if (currentBulan && currentTahun) {
                        url += `?bulan=${currentBulan}&tahun=${currentTahun}`;
                    }

                    console.log('Sending request to:', url);

                    // Send AJAX request
                    fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            status: newStatus,
                            bulan: currentBulan,
                            tahun: currentTahun
                        })
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log('Response:', data);

                            if (data.success) {
                                // Update button appearance
                                button.setAttribute('data-current', newStatus);
                                button.innerHTML = getStatusIcon(newStatus) + ' ' + getStatusText(newStatus);

                                // Update button class
                                button.className = 'btn btn-sm dropdown-toggle status-btn ' + getStatusClass(newStatus);
                                button.setAttribute('style', 'border-radius: 8px; padding: 6px 12px; font-weight: 600; border: none;');

                                // Update statistics cards if data.stats exists
                                if (data.stats) {
                                    updateStatsCards(data.stats);
                                }

                                // Show success message
                                showToast('success', data.message || 'Status berhasil diperbarui');
                            } else {
                                showToast('error', data.message || 'Gagal mengubah status');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('error', 'Terjadi kesalahan: ' + error.message);
                        });
                });
            });

            // Function to update statistics cards
            function updateStatsCards(stats) {
                console.log('Updating stats:', stats);

                // Find and update all statistics cards
                const cards = document.querySelectorAll('.row.g-3.mb-4 .col-md-3');

                if (cards[0]) {
                    const totalEl = cards[0].querySelector('h4');
                    if (totalEl && stats.totalPembayaran !== undefined) {
                        animateValue(totalEl, parseInt(totalEl.textContent), stats.totalPembayaran, 500);
                    }
                }

                if (cards[1]) {
                    const menungguEl = cards[1].querySelector('h4');
                    if (menungguEl && stats.totalMenunggu !== undefined) {
                        animateValue(menungguEl, parseInt(menungguEl.textContent), stats.totalMenunggu, 500);
                    }
                }

                if (cards[2]) {
                    const dikonfirmasiEl = cards[2].querySelector('h4');
                    if (dikonfirmasiEl && stats.totalDikonfirmasi !== undefined) {
                        animateValue(dikonfirmasiEl, parseInt(dikonfirmasiEl.textContent), stats.totalDikonfirmasi, 500);
                    }
                }

                if (cards[3]) {
                    const kadaluarsaEl = cards[3].querySelector('h4');
                    if (kadaluarsaEl && stats.totalKadaluarsa !== undefined) {
                        animateValue(kadaluarsaEl, parseInt(kadaluarsaEl.textContent), stats.totalKadaluarsa, 500);
                    }
                }
            }

            // Animate number change
            function animateValue(element, start, end, duration) {
                const range = end - start;
                const increment = range / (duration / 16);
                let current = start;

                element.classList.add('text-updated');

                const timer = setInterval(() => {
                    current += increment;
                    if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                        current = end;
                        clearInterval(timer);
                        setTimeout(() => {
                            element.classList.remove('text-updated');
                        }, 500);
                    }
                    element.textContent = Math.round(current);
                }, 16);
            }

            function getStatusIcon(status) {
                const icons = {
                    'menunggu': '<svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16" class="me-1"><circle cx="8" cy="8" r="8"/></svg>',
                    'dikonfirmasi': '<svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16" class="me-1"><path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/></svg>',
                    'kadaluarsa': '<svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16" class="me-1"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/></svg>',
                    'dibatalkan': '<svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16" class="me-1"><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/></svg>'
                };
                return icons[status] || icons['menunggu'];
            }

            function getStatusText(status) {
                const texts = {
                    'menunggu': 'Menunggu',
                    'dikonfirmasi': 'Dikonfirmasi',
                    'kadaluarsa': 'Kadaluarsa',
                    'dibatalkan': 'Dibatalkan'
                };
                return texts[status] || 'Menunggu';
            }

            function getStatusClass(status) {
                const classes = {
                    'menunggu': 'btn-warning',
                    'dikonfirmasi': 'btn-success',
                    'kadaluarsa': 'btn-secondary',
                    'dibatalkan': 'btn-danger'
                };
                return classes[status] || 'btn-warning';
            }

            function showToast(type, message) {
                // Create toast container if not exists
                let toastContainer = document.querySelector('.toast-container');
                if (!toastContainer) {
                    toastContainer = document.createElement('div');
                    toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                    toastContainer.style.zIndex = '9999';
                    document.body.appendChild(toastContainer);
                }

                // Create toast
                const toastId = 'toast-' + Date.now();
                const toast = document.createElement('div');
                toast.className = `toast align-items-center text-bg-${type} border-0`;
                toast.id = toastId;
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.setAttribute('aria-atomic', 'true');

                toast.innerHTML = `
                                            <div class="d-flex">
                                                <div class="toast-body">
                                                    ${message}
                                                </div>
                                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                                            </div>
                                        `;

                toastContainer.appendChild(toast);

                // Initialize and show toast
                const bsToast = new bootstrap.Toast(toast, {
                    autohide: true,
                    delay: 3000
                });
                bsToast.show();

                // Remove toast after it's hidden
                toast.addEventListener('hidden.bs.toast', function () {
                    toast.remove();
                });
            }
        });
    </script>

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

        /* Status Button Styles */
        .status-btn.btn-warning {
            background-color: #fef3c7 !important;
            color: #d97706 !important;
        }

        .status-btn.btn-success {
            background-color: #dcfce7 !important;
            color: #16a34a !important;
        }

        .status-btn.btn-secondary {
            background-color: #f1f5f9 !important;
            color: #64748b !important;
        }

        .status-btn.btn-danger {
            background-color: #fee2e2 !important;
            color: #dc2626 !important;
        }

        .status-btn:hover {
            filter: brightness(95%);
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            padding: 8px 16px;
            font-size: 0.875rem;
        }

        .dropdown-item:hover {
            background-color: #f8fafc;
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