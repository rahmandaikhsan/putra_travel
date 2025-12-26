@extends('admin.layouts.app')
@section('title', 'PT. Putra Sicincin Travel')
@section('content')

    <div class="container-fluid px-4">

        <!-- Page Heading -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 fw-bold text-gray-800">PT. Putra Sicincin Travel</h1>
                <p class="text-muted mb-0">Selamat datang di dashboard admin PT. Putra Sicincin Travel</p>
            </div>

        </div>

        <!-- Stats Cards Row -->
        <div class="row g-4 mb-4">

            <!-- Monthly Earnings Card -->
            <!-- Monthly Earnings Card -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden"
                    style="border-radius: 16px; transition: all 0.3s ease;">
                    <div class="card-body p-4 position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted text-uppercase mb-2"
                                    style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Pendapatan
                                    (Bulanan)</p>
                                <h3 class="mb-0 fw-bold">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
                            </div>
                            <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 56px; height: 56px;">
                                <svg width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge px-3 py-2"
                                style="font-size: 0.75rem; border-radius: 8px; font-weight: 600; 
                                                                            background-color: {{ $persentaseBulan >= 0 ? '#dcfce7' : '#fee2e2' }}; 
                                                                            color: {{ $persentaseBulan >= 0 ? '#16a34a' : '#dc2626' }};">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" class="me-1">
                                    @if($persentaseBulan >= 0)
                                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                    @else
                                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline>
                                    @endif
                                </svg>
                                {{ $persentaseBulan >= 0 ? '+' : '' }}{{ number_format($persentaseBulan, 1) }}%
                            </span>
                            <span class="ms-2" style="font-size: 0.8rem; font-weight: 600; color: #1e293b;">vs bulan
                                lalu</span>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100"
                        style="height: 4px; background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);"></div>
                </div>
            </div>

            <!-- Annual Earnings Card -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden"
                    style="border-radius: 16px; transition: all 0.3s ease;">
                    <div class="card-body p-4 position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted text-uppercase mb-2"
                                    style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Pendapatan
                                    (Tahunan)</p>
                                <h3 class="mb-0 fw-bold">Rp {{ number_format($pendapatanTahunIni, 0, ',', '.') }}</h3>
                            </div>
                            <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); width: 56px; height: 56px;">
                                <svg width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge px-3 py-2"
                                style="font-size: 0.75rem; border-radius: 8px; font-weight: 600; 
                                                                        background-color: {{ $persentaseTahun >= 0 ? '#dcfce7' : '#fee2e2' }}; 
                                                                        color: {{ $persentaseTahun >= 0 ? '#16a34a' : '#dc2626' }};">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" class="me-1">
                                    @if($persentaseTahun >= 0)
                                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                    @else
                                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline>
                                    @endif
                                </svg>
                                {{ $persentaseTahun >= 0 ? '+' : '' }}{{ number_format($persentaseTahun, 1) }}%
                            </span>
                            <span class="ms-2" style="font-size: 0.8rem; font-weight: 600; color: #1e293b;">vs tahun
                                lalu</span>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100"
                        style="height: 4px; background: linear-gradient(90deg, #f093fb 0%, #f5576c 100%);"></div>
                </div>
            </div>

            <!-- Total Pemesanan Card -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden"
                    style="border-radius: 16px; transition: all 0.3s ease;">
                    <div class="card-body p-4 position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted text-uppercase mb-2"
                                    style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Total Pemesanan</p>
                                <h3 class="mb-0 fw-bold">{{ number_format($totalPemesanan) }}</h3>
                            </div>
                            <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); width: 56px; height: 56px;">
                                <svg width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                                    <path
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge px-3 py-2"
                                style="font-size: 0.75rem; border-radius: 8px; font-weight: 600; background-color: #dcfce7; color: #16a34a;">
                                {{ $pemesananSelesai }} Selesai
                            </span>
                            <span class="badge px-3 py-2"
                                style="font-size: 0.75rem; border-radius: 8px; font-weight: 600; background-color: #fef3c7; color: #d97706;">
                                {{ $pemesananMenunggu }} Pending
                            </span>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100"
                        style="height: 4px; background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);"></div>
                </div>
            </div>

            <!-- Pending Requests Card -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden"
                    style="border-radius: 16px; transition: all 0.3s ease;">
                    <div class="card-body p-4 position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="text-muted text-uppercase mb-2"
                                    style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">Pembayaran Menunggu
                                </p>
                                <h3 class="mb-0 fw-bold">{{ number_format($pembayaranMenunggu) }}</h3>
                            </div>
                            <div class="rounded-3 p-3 d-flex align-items-center justify-content-center"
                                style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); width: 56px; height: 56px;">
                                <svg width="28" height="28" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge px-3 py-2"
                                style="font-size: 0.75rem; border-radius: 8px; font-weight: 600; background-color: #fef3c7; color: #d97706;">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" class="me-1">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Perlu Tindakan
                            </span>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 start-0 w-100"
                        style="height: 4px; background: linear-gradient(90deg, #fa709a 0%, #fee140 100%);"></div>
                </div>
            </div>

        </div>

        <!-- Bottom Row -->
        <div class="row g-4">

            <!-- Recent Bookings -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold">Pemesanan Terbaru</h5>
                            <p class="text-muted mb-0" style="font-size: 0.875rem;">5 pemesanan terakhir</p>
                        </div>
                        <a href="{{ route('admin.pemesanan') }}" class="btn btn-sm btn-light rounded-3">
                            Lihat Semua →
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th class="border-0 px-4 py-3"
                                            style="font-size: 0.8rem; font-weight: 600; color: #64748b;">Kode</th>
                                        <th class="border-0 px-4 py-3"
                                            style="font-size: 0.8rem; font-weight: 600; color: #64748b;">Pemesan</th>
                                        <th class="border-0 px-4 py-3"
                                            style="font-size: 0.8rem; font-weight: 600; color: #64748b;">Tanggal</th>
                                        <th class="border-0 px-4 py-3"
                                            style="font-size: 0.8rem; font-weight: 600; color: #64748b;">Status</th>
                                        <th class="border-0 px-4 py-3"
                                            style="font-size: 0.8rem; font-weight: 600; color: #64748b;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentBookings as $booking)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <span class="fw-semibold"
                                                    style="font-size: 0.85rem;">{{ $booking->kode_pemesanan }}</span>
                                            </td>
                                            <td class="px-4 py-3" style="font-size: 0.85rem;">{{ $booking->nama_pemesan }}</td>
                                            <td class="px-4 py-3" style="font-size: 0.85rem;">
                                                {{ \Carbon\Carbon::parse($booking->tanggal_pemesanan)->format('d M Y') }}
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($booking->status_pemesanan == 'completed')
                                                    <span class="badge px-2 py-1"
                                                        style="background-color: #dcfce7; color: #16a34a; font-size: 0.75rem; border-radius: 6px; font-weight: 600;">
                                                        Selesai
                                                    </span>
                                                @elseif($booking->status_pemesanan == 'pending')
                                                    <span class="badge px-2 py-1"
                                                        style="background-color: #fef3c7; color: #d97706; font-size: 0.75rem; border-radius: 6px; font-weight: 600;">
                                                        Pending
                                                    </span>
                                                @else
                                                    <span class="badge px-2 py-1"
                                                        style="background-color: #fee2e2; color: #dc2626; font-size: 0.75rem; border-radius: 6px; font-weight: 600;">
                                                        Batal
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="fw-semibold" style="font-size: 0.85rem;">
                                                    Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                Belum ada pemesanan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Top Mobil -->
            <div class="col-lg-6">

                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-1 fw-bold">Quick Actions</h5>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">Akses cepat ke fitur utama</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <a href="{{ route('admin.pemesanan') }}"
                                    class="btn btn-light w-100 text-start p-3 border-0 shadow-sm text-decoration-none"
                                    style="border-radius: 12px;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 p-2 me-3"
                                            style="background: linear-gradient(135deg, #667eea, #764ba2);">
                                            <svg width="20" height="20" fill="none" stroke="white" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2">
                                                </path>
                                                <path d="M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                </path>
                                            </svg>
                                        </div>
                                        <span class="fw-semibold text-dark">Pemesanan</span>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.pembayaran') }}"
                                    class="btn btn-light w-100 text-start p-3 border-0 shadow-sm text-decoration-none"
                                    style="border-radius: 12px;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 p-2 me-3"
                                            style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                                            <svg width="20" height="20" fill="none" stroke="white" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                            </svg>
                                        </div>
                                        <span class="fw-semibold text-dark">Pembayaran</span>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.jadwal.travel') }}"
                                    class="btn btn-light w-100 text-start p-3 border-0 shadow-sm text-decoration-none"
                                    style="border-radius: 12px;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 p-2 me-3"
                                            style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                                            <svg width="20" height="20" fill="none" stroke="white" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                        </div>
                                        <span class="fw-semibold text-dark">Jadwal Travel</span>
                                    </div>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.mobil') }}"
                                    class="btn btn-light w-100 text-start p-3 border-0 shadow-sm text-decoration-none"
                                    style="border-radius: 12px;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 p-2 me-3"
                                            style="background: linear-gradient(135deg, #fa709a, #fee140);">
                                            <svg width="20" height="20" fill="none" stroke="white" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M5 17h1l1-1h10l1 1h1"></path>
                                                <path d="M3 9l2.5-4.5C6 4 7 3 8 3h8c1 0 2 1 2.5 1.5L21 9"></path>
                                                <path d="M3 9v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9"></path>
                                            </svg>
                                        </div>
                                        <span class="fw-semibold text-dark">Data Mobil</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Card Hover Effect */
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }

        /* Button Hover Effects */
        .btn-light:hover {
            background-color: #f8f9fa !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Progress Bar Animation */
        .progress-bar {
            transition: width 1s ease-in-out;
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>

@endsection
@push('scripts')
    <script>
        // Data dari Laravel
        const chartData = @json($chartData);
        const chartLabels = @json($chartLabels);

        // Area Chart
        const ctx = document.getElementById('myAreaChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: chartData,
                        fill: true,
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        borderColor: 'rgb(102, 126, 234)',
                        borderWidth: 2,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }

        // Pie Chart
        const ctxPie = document.getElementById('myPieChart');
        if (ctxPie) {
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Transfer Bank', 'E-Wallet', 'Cash'],
                    datasets: [{
                        data: [{{ $persenTransferBank }}, {{ $persenEWallet }}, {{ $persenCash }}],
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.8)',
                            'rgba(240, 147, 251, 0.8)',
                            'rgba(79, 172, 254, 0.8)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    </script>
@endpush