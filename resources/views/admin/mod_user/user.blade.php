@extends('admin.layouts.app')

@section('title', 'Manajemen User')

@section('content')
    <div class="container-fluid px-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center py-4">
            <div>
                <h1 class="h3 fw-bold mb-0">Manajemen User</h1>
                <p class="text-muted mb-0">Kelola data pengguna sistem</p>
            </div>
            <a href="{{ route('admin.user.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="fas fa-plus"></i>
                <span>Tambah User</span>
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-gradient-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-semibold">Total Users</h6>
                                <h2 class="mb-0 fw-bold">{{ $users->count() }}</h2>
                            </div>
                            <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-gradient-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-semibold">Admin</h6>
                                <h2 class="mb-0 fw-bold">{{ $users->where('role', 'admin')->count() }}</h2>
                            </div>
                            <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                <i class="fas fa-user-shield fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-gradient-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 fw-semibold">Costumer</h6>
                                <h2 class="mb-0 fw-bold">{{ $users->where('role', 'customer')->count() }}</h2>
                            </div>
                            <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                                <i class="fas fa-user fa-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <!-- Table Header with Search -->
                <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                    <div class="w-25">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="searchInput" class="form-control border-start-0"
                                placeholder="Cari user...">
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-filter me-2"></i>Filter Role
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item filter-role" data-role="all" href="#">Semua</a></li>
                                <li><a class="dropdown-item filter-role" data-role="admin" href="#">Admin</a></li>
                                <li><a class="dropdown-item filter-role" data-role="customer" href="#">Customer</a></li>
                            </ul>
                        </div>
                        <button class="btn btn-outline-secondary" id="refreshTable">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="usersTable">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">No</th>
                                <th class="border-0">User</th>
                                <th class="border-0">Kontak</th>
                                <th class="border-0">Role</th>
                                <th class="border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="user-row" data-role="{{ $user->role }}">
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="d-flex align-items-center">

                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">{{ $user->nama }}</h6>
                                                <small class="text-muted">ID: {{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="mb-1">
                                                <i class="fas fa-envelope me-2 text-muted"></i>
                                                <span>{{ $user->email }}</span>
                                            </div>
                                            <div>
                                                <i class="fas fa-phone me-2 text-muted"></i>
                                                <span>{{ $user->no_telp ?? 'Belum diisi' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span
                                            class="badge rounded-pill bg-{{ $user->role == 'admin' ? 'info' : 'success' }} text-dark fw-semibold">
                                            <i class="fas fa-{{ $user->role == 'admin' ? 'user-shield' : 'user' }} me-1"></i>
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>


                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('admin.user.edit', $user->id) }}">
                                                        <i class="fas fa-edit me-2"></i>Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#">
                                                        <i class="fas fa-eye me-2"></i>Lihat Detail
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.user.delete', $user->id) }}" method="POST"
                                                        class="delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash me-2"></i>Hapus
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer -->
                <div class="d-flex justify-content-between align-items-center p-4 border-top">
                    <div class="text-muted">
                        Menampilkan <span id="showingCount">{{ $users->count() }}</span> dari {{ $users->count() }} user
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <!-- Pagination akan muncul jika diperlukan -->
                            <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Selanjutnya</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #42e695 0%, #3bb2b8 100%);
            --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .bg-gradient-primary {
            background: var(--primary-gradient) !important;
        }

        .bg-gradient-success {
            background: var(--success-gradient) !important;
        }

        .bg-gradient-info {
            background: var(--info-gradient) !important;
        }

        .bg-gradient-warning {
            background: var(--warning-gradient) !important;
        }

        .avatar-sm {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(var(--bs-primary-rgb), 0.05) !important;
            transform: translateY(-1px);
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card {
            border-radius: 12px !important;
            overflow: hidden;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), 0.1);
            border-radius: 8px;
        }

        .badge {
            padding: 0.5em 0.8em;
            font-weight: 500;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            padding: 0.5rem;
        }

        .dropdown-item {
            border-radius: 6px;
            padding: 0.5rem 1rem;
            margin: 0.1rem 0;
        }

        .dropdown-item:hover {
            background-color: rgba(var(--bs-primary-rgb), 0.1);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }

        .form-check-input:checked {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }
    </style>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Search functionality
            $('#searchInput').on('keyup', function () {
                const value = $(this).val().toLowerCase();
                $('.user-row').filter(function () {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
                updateShowingCount();
            });

            // Role filter
            $('.filter-role').on('click', function (e) {
                e.preventDefault();
                const role = $(this).data('role');

                if (role === 'all') {
                    $('.user-row').show();
                } else {
                    $('.user-row').hide();
                    $(`.user-row[data-role="${role}"]`).show();
                }

                $('#searchInput').val('');
                updateShowingCount();
            });

            // Select all checkbox
            $('#selectAll').on('change', function () {
                $('.user-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Update showing count
            function updateShowingCount() {
                const visibleRows = $('.user-row:visible').length;
                $('#showingCount').text(visibleRows);
            }

            // Refresh table
            $('#refreshTable').on('click', function () {
                $('#searchInput').val('');
                $('.user-row').show();
                $('.user-checkbox').prop('checked', false);
                $('#selectAll').prop('checked', false);
                updateShowingCount();
            });

            // SweetAlert for delete confirmation
            $('.delete-form').on('submit', function (e) {
                e.preventDefault();
                const form = this;

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "User akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Update showing count on load
            updateShowingCount();
        });
    </script>
@endsection