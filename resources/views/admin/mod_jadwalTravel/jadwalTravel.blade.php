@extends('admin.layouts.app')
@section('title', 'Jadwal Travel')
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
                    Jadwal Travel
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
                    <span>Jadwal Travel</span>
                </h2>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Kelola jadwal travel perjalanan mobil</p>
            </div>
            <a href="{{ route('admin.jadwal.travel.create') }}"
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
                                <h4 class="mb-0 fw-bold">{{ $jadwalTravel->count() }}</h4>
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
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 4px solid #10b981;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Tersedia</p>
                                <h4 class="mb-0 fw-bold">{{ $jadwalTravel->where('status', 'Tersedia')->count() }}</h4>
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
                                <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 600;">Tidak Tersedia</p>
                                <h4 class="mb-0 fw-bold">{{ $jadwalTravel->where('status', 'Tidak Tersedia')->count() }}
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
                        <h5 class="mb-1 fw-bold" style="color: #1e293b;">Tabel Jadwal Travel</h5>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">Menampilkan semua Jadwal Travel mobil</p>
                    </div>

                </div>
            </div>

            <!-- Card Body with Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">No</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Rute</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Jam Berangkat</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Kursi Total</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Harga</th>
                                <th class="px-4 py-3 text-center text-uppercase small fw-semibold text-secondary">Status
                                </th>
                                <th class="px-4 py-3 text-center text-uppercase small fw-semibold text-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwalTravel as $item)
                                <tr>
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3">
                                        {{ $item->rute->kota_asal ?? '-' }} → {{ $item->rute->kota_tujuan ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">{{ $item->jam_berangkat }}</td>
                                    <td class="px-4 py-3">{{ $item->kursi_total }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="d-flex justify-content-center">
                                            <form action="{{ route('admin.jadwal.travel.toggle-status', $item->id_jadwal) }}"
                                                method="POST" class="status-form" data-id="{{ $item->id_jadwal }}">
                                                @csrf
                                                @method('PATCH')
                                                <div class="btn-group" role="group">
                                                    <button type="button"
                                                        class="btn btn-sm {{ $item->status == 'Tersedia' ? 'btn-success active' : 'btn-outline-success' }}"
                                                        onclick="setStatus('{{ $item->id_jadwal }}', 'Tersedia')">
                                                        Tersedia
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-sm {{ $item->status == 'Tidak Tersedia' ? 'btn-danger active' : 'btn-outline-danger' }}"
                                                        onclick="setStatus('{{ $item->id_jadwal }}', 'Tidak Tersedia')">
                                                        Tidak Tersedia
                                                    </button>
                                                </div>
                                                <input type="hidden" name="status" id="status-{{ $item->id_jadwal }}"
                                                    value="{{ $item->status }}">
                                            </form>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="{{ route('admin.jadwal.travel.edit', $item->id_jadwal) }}"
                                                class="btn btn-sm btn-primary d-flex align-items-center gap-1">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.jadwal.travel.delete', $item->id_jadwal) }}"
                                                        method="POST" style="display:inline-block;"
                                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-sm btn-danger d-flex align-items-center gap-1">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor"
                                                                stroke-width="2" viewBox="0 0 24 24">
                                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                                <path
                                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                                </path>
                                                            </svg>
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                            @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            Belum ada jadwal.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- SweetAlert2 CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            function setStatus(id, status) {
                // Update hidden input value
                document.getElementById('status-' + id).value = status;

                // Get the form
                const form = document.querySelector(`form[data-id="${id}"]`);

                // Show confirmation
                Swal.fire({
                    title: 'Ubah Status?',
                    text: `Anda yakin ingin mengubah status menjadi "${status}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, ubah!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit form
                        form.submit();

                        // Show success message
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Status berhasil diubah.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            }

            // Handle form submission with fetch API
            document.addEventListener('DOMContentLoaded', function () {
                const forms = document.querySelectorAll('.status-form');

                forms.forEach(form => {
                    form.addEventListener('submit', function (e) {
                        e.preventDefault();

                        const formData = new FormData(this);
                        const id = this.getAttribute('data-id');

                        fetch(this.action, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // Reload page to update stats
                                    location.reload();
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Terjadi kesalahan saat mengubah status.',
                                    icon: 'error'
                                });
                            });
                    });
                });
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

            /* Status Button Group */
            .btn-group .btn {
                border-radius: 4px;
                padding: 4px 12px;
                font-size: 0.75rem;
                font-weight: 500;
            }

            .btn-group .btn-outline-success {
                color: #10b981;
                border-color: #10b981;
            }

            .btn-group .btn-outline-success:hover {
                background-color: #10b981;
                color: white;
            }

            .btn-group .btn-outline-danger {
                color: #ef4444;
                border-color: #ef4444;
            }

            .btn-group .btn-outline-danger:hover {
                background-color: #ef4444;
                color: white;
            }

            .btn-group .btn-success.active {
                background-color: #10b981;
                border-color: #10b981;
            }

            .btn-group .btn-danger.active {
                background-color: #ef4444;
                border-color: #ef4444;
            }

            /* Action Buttons */
            .btn-sm {
                padding: 4px 12px;
                font-size: 0.75rem;
                border-radius: 6px;
                display: inline-flex;
                align-items: center;
                gap: 4px;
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