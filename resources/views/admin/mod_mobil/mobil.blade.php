@extends('admin.layouts.app')
@section('title', 'Daftar Mobil')
@section('content')

    <div class="container-fluid px-4 py-4">

        <!-- Breadcrumb Modern -->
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
                <li class="breadcrumb-item active fw-semibold" aria-current="page" style="font-size: 0.9rem;">Daftar Mobil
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
                            <path d="M5 17h14v-5l-1.5-4.5h-11L5 12v5z"></path>
                            <circle cx="7.5" cy="17" r="2.5"></circle>
                            <circle cx="16.5" cy="17" r="2.5"></circle>
                        </svg>
                    </div>
                    <span>Daftar Mobil</span>
                </h2>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Kelola data mobil yang terdaftar dalam sistem</p>
            </div>
            <a href="{{ route('admin.tambah.mobil') }}" class="btn btn-primary shadow-sm d-flex align-items-center gap-2"
                style="border-radius: 12px; padding: 12px 24px; background: linear-gradient(135deg, #667eea, #764ba2); border: none;">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span class="fw-semibold">Tambah Mobil</span>
            </a>
        </div>

        <!-- Stats Cards Quick Overview -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #10b981;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Total Mobil</p>
                                <h4 class="mb-0 fw-bold">{{ $mobils->count() }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(16, 185, 129, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#10b981" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M5 17h14v-5l-1.5-4.5h-11L5 12v5z"></path>
                                    <circle cx="7.5" cy="17" r="2.5"></circle>
                                    <circle cx="16.5" cy="17" r="2.5"></circle>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #3b82f6;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Tersedia</p>
                                <h4 class="mb-0 fw-bold">{{ $mobils->where('status', 'tersedia')->count() }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(59, 130, 246, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Perbaikan</p>
                                <h4 class="mb-0 fw-bold">{{ $mobils->where('status', 'perbaikan')->count() }}</h4>
                            </div>
                            <div class="rounded-3 p-2" style="background: rgba(245, 158, 11, 0.1);">
                                <svg width="24" height="24" fill="none" stroke="#f59e0b" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Tidak Aktif</p>
                                <h4 class="mb-0 fw-bold">
                                    {{ $mobils->whereNotIn('status', ['tersedia', 'Tidak_aktif'])->count() }}
                                </h4>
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
                        <h5 class="mb-1 fw-bold" style="color: #1e293b;">Tabel Data Mobil</h5>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">Menampilkan semua data mobil terdaftar</p>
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
                                    Nama Supir</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Nama Mobil</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    No Plat</th>
                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Total Kursi</th>

                                <th class="border-0 px-4 py-3"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Status</th>
                                <th class="border-0 px-4 py-3 text-center"
                                    style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mobils as $mobil)
                                <tr class="border-bottom" data-status="{{ $mobil->status }}" style="transition: all 0.2s ease;">
                                    <!-- No -->
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <!-- Nama Supir -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                                                style="width: 36px; height: 36px; flex-shrink: 0;">
                                                <svg width="18" height="18" fill="none" stroke="#667eea" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="12" cy="7" r="4"></circle>
                                                </svg>
                                            </div>
                                            <span class="fw-semibold"
                                                style="font-size: 0.9rem; color: #1e293b;">{{ $mobil->supir->nama_supir ?? 'Tidak Ada' }}</span>
                                        </div>
                                    </td>

                                    <!-- Nama Mobil -->
                                    <td class="px-4 py-3">
                                        <span class="fw-semibold"
                                            style="font-size: 0.9rem; color: #475569;">{{ $mobil->nama_mobil }}</span>
                                    </td>

                                    <!-- No Plat -->
                                    <td class="px-4 py-3">
                                        <span class="badge"
                                            style="background-color: #f1f5f9; color: #475569; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                            {{ $mobil->no_plat }}
                                        </span>
                                    </td>

                                    <!-- Total Kursi -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <svg width="16" height="16" fill="none" stroke="#64748b" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path
                                                    d="M12 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2h-8z">
                                                </path>
                                                <rect x="6" y="16" width="12" height="6" rx="1"></rect>
                                            </svg>
                                            <span style="font-size: 0.9rem; color: #475569;">{{ $mobil->kursi_total }}
                                                Kursi</span>
                                        </div>
                                    </td>



                                    <!-- Status -->
                                    <td class="px-4 py-3">
                                        @if ($mobil->status === 'tersedia')
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #dcfce7; color: #16a34a; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Tersedia
                                            </span>
                                        @elseif ($mobil->status === 'perbaikan')
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #fef3c7; color: #d97706; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Perbaikan
                                            </span>
                                        @else
                                            <span class="badge d-inline-flex align-items-center gap-1"
                                                style="background-color: #fee2e2; color: #dc2626; font-size: 0.8rem; padding: 6px 12px; border-radius: 8px; font-weight: 600;">
                                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                    <circle cx="8" cy="8" r="8" />
                                                </svg>
                                                Tidak Aktif
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-4 py-3 text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.mobil.edit', $mobil->id_mobil) }}"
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
                                            <button type="button"
                                                class="btn btn-sm shadow-sm d-inline-flex align-items-center justify-content-center btn-delete"
                                                style="width: 36px; height: 36px; border-radius: 10px; background-color: #fef2f2; color: #ef4444; border: none; transition: all 0.2s ease;"
                                                data-id="{{ $mobil->id_mobil }}" data-nama="{{ $mobil->nama_mobil }}"
                                                data-bs-toggle="modal" data-bs-target="#modalDelete" title="Hapus">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path
                                                        d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                    </path>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                @if($mobils->count() === 0)
                    <div class="text-center py-5">
                        <svg width="80" height="80" fill="none" stroke="#cbd5e1" stroke-width="2" viewBox="0 0 24 24"
                            class="mb-3">
                            <path d="M5 17h14v-5l-1.5-4.5h-11L5 12v5z"></path>
                            <circle cx="7.5" cy="17" r="2.5"></circle>
                            <circle cx="16.5" cy="17" r="2.5"></circle>
                        </svg>
                        <h5 class="text-muted">Belum ada data mobil</h5>
                        <p class="text-muted">Silahkan tambahkan data mobil terlebih dahulu</p>
                    </div>
                @endif
            </div>


        </div>

    </div>

    <!-- Modal Delete -->
    <div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formDelete">
                @csrf
                @method('DELETE')
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-header border-0 pt-4 px-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 p-2 d-flex align-items-center justify-content-center"
                                style="background-color: #fee2e2; width: 48px; height: 48px;">
                                <svg width="24" height="24" fill="none" stroke="#ef4444" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                                    </path>
                                    <line x1="12" y1="9" x2="12" y2="13"></line>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Hapus Mobil</h5>
                                <p class="mb-0 text-muted" style="font-size: 0.875rem;">Tindakan ini tidak dapat dibatalkan
                                </p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-3">
                        <p class="mb-0" style="font-size: 0.95rem;">
                            Apakah Anda yakin ingin menghapus mobil <strong id="namaMobil"
                                style="color: #ef4444;"></strong>?
                            Data yang sudah dihapus tidak dapat dikembalikan.
                        </p>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal"
                            style="border-radius: 10px;">
                            Batal
                        </button>
                        <button type="submit" class="btn px-4"
                            style="background-color: #ef4444; color: white; border: none; border-radius: 10px;">
                            Hapus
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Preview Foto -->
    <div class="modal fade" id="previewFotoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Preview Foto Mobil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <img id="previewFotoModalImg" src="" class="w-100" style="border-radius: 0 0 16px 16px;" alt="Preview">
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

        /* Image Preview Hover */
        .preview-foto:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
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

        /* Custom Scrollbar */
        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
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

    <script>
        // Delete Modal
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const nama = this.dataset.nama;

                document.getElementById('namaMobil').textContent = nama;
                document.getElementById('formDelete').action = "{{ url('admin/mobil/delete') }}/" + id;
            });
        });

        // Preview Foto Modal
        document.querySelectorAll('.preview-foto').forEach(function (img) {
            img.addEventListener('click', function () {
                document.getElementById("previewFotoModalImg").src = this.src;
                var myModal = new bootstrap.Modal(document.getElementById('previewFotoModal'));
                myModal.show();
            });
        });


    </script>
@endsection