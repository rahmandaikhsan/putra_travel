@extends('admin.layouts.app')
@section('title', 'Jadwal Harian Mobil')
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
                    Jadwal Harian Mobil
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
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <span>Jadwal Harian Mobil</span>
                </h2>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Kelola jadwal harian perjalanan mobil</p>
            </div>
            <a href="{{ route('admin.jadwal.harian.create') }}"
                class="btn btn-primary shadow-sm d-flex align-items-center gap-2"
                style="border-radius: 12px; padding: 12px 24px; background: linear-gradient(135deg, #667eea, #764ba2); border: none;">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span class="fw-semibold">Tambah Jadwal</span>
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #3b82f6;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Total Jadwal</p>
                                <h4 class="mb-0 fw-bold">{{ $jadwalHarian->count() }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(59, 130, 246, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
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
                                <h4 class="mb-0 fw-bold">{{ $jadwalHarian->where('status', 'pending')->count() }}</h4>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Berangkat</p>
                                <h4 class="mb-0 fw-bold">{{ $jadwalHarian->where('status', 'berangkat')->count() }}</h4>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Batal</p>
                                <h4 class="mb-0 fw-bold">{{ $jadwalHarian->where('status', 'batal')->count() }}</h4>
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
                        <h5 class="mb-1 fw-bold" style="color: #1e293b;">Tabel Jadwal Harian</h5>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">Menampilkan semua jadwal harian mobil</p>
                    </div>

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
                                    Rute</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Jam</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Mobil</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Tanggal</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Status</th>
                                <th class="border-0 px-4 py-3 text-center"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwalHarian as $item)
                                <tr class="border-bottom" data-status="{{ $item->status }}" style="transition: all 0.2s ease;">
                                    <!-- No -->
                                    <td class="px-4 py-3">
                                        <span class="badge"
                                            style="background-color: #f1f5f9; color: #475569; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>

                                    <!-- Rute -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                                                style="width: 36px; height: 36px; flex-shrink: 0;">
                                                <svg width="18" height="18" fill="none" stroke="#667eea" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                                    <polyline points="12 5 19 12 12 19"></polyline>
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="fw-semibold d-block" style="font-size: 0.9rem; color: #1e293b;">
                                                    {{ $item->jadwal->rute->kota_asal }}
                                                </span>
                                                <small class="text-muted">ke {{ $item->jadwal->rute->kota_tujuan }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Jam -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <svg width="16" height="16" fill="none" stroke="#64748b" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <polyline points="12 6 12 12 16 14"></polyline>
                                            </svg>
                                            <span
                                                style="font-size: 0.9rem; color: #475569;">{{ $item->jadwal->jam_berangkat }}</span>
                                        </div>
                                    </td>

                                    <!-- Mobil -->
                                    <td class="px-4 py-3">
                                        <div>
                                            <span class="fw-semibold d-block"
                                                style="font-size: 0.9rem; color: #1e293b;">{{ $item->mobil->nama_mobil }}</span>
                                            <small class="text-muted">{{ $item->mobil->no_plat }}</small>
                                        </div>
                                    </td>

                                    <!-- Tanggal -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <svg width="16" height="16" fill="none" stroke="#64748b" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <span style="font-size: 0.9rem; color: #475569;">{{ $item->tanggal }}</span>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-3">
                                        @if ($item->status === 'pending')
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #fef3c7; color: #d97706; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Pending
                                            </span>
                                        @elseif ($item->status === 'berangkat')
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #dcfce7; color: #16a34a; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Berangkat
                                            </span>
                                        @else
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #fee2e2; color: #dc2626; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Batal
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-4 py-3 text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.jadwal.harian.edit', $item->id_jadwal_harian) }}"
                                                class="btn btn-sm shadow-sm d-inline-flex align-items-center justify-content-center"
                                                style="width: 36px; height: 36px; border-radius: 10px; background-color: #eff6ff; color: #3b82f6; border: none; transition: all 0.2s ease;"
                                                data-bs-toggle="tooltip" title="Edit">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('admin.jadwal.harian.delete', $item->id_jadwal_harian) }}"
                                                method="POST" class="d-inline-block"
                                                onsubmit="return confirm('Yakin ingin menghapus jadwal harian ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm shadow-sm d-inline-flex align-items-center justify-content-center"
                                                    style="width: 36px; height: 36px; border-radius: 10px; background-color: #fef2f2; color: #ef4444; border: none; transition: all 0.2s ease;"
                                                    data-bs-toggle="tooltip" title="Hapus">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                        </path>
                                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <svg width="80" height="80" fill="none" stroke="#cbd5e1" stroke-width="2"
                                            viewBox="0 0 24 24" class="mb-3">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <h5 class="text-muted">Belum ada jadwal harian</h5>
                                        <p class="text-muted mb-0">Silahkan tambahkan jadwal harian terlebih dahulu</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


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

        /* Search Input Focus */
        #searchTable:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
            background-color: white !important;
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
    </style>



@endsection