@extends('admin.layouts.app')

@section('title', 'Daftar Supir')

@section('content')
    <style>
        .gradient-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover:hover {
            background-color: #f8f9fa;
        }

        .avatar-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .avatar-img:hover {
            transform: scale(1.05);
        }

        .avatar-placeholder {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.25rem;
        }

        .btn-action {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            border-radius: 0.375rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            color: #6b7280;
            padding: 0 0.5rem;
        }
    </style>

    <div class="container-fluid py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-white px-3 py-2 rounded shadow-sm">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.beranda') }}" class="text-decoration-none text-secondary">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Daftar Supir</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-2">Daftar Supir</h2>
                        <p class="text-muted mb-0">Kelola data supir yang terdaftar dalam sistem</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="{{ route('admin.tambah.supir') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Supir
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Card -->
        <div class="card border-0 shadow-sm mb-4 gradient-card text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <p class="mb-1 opacity-75">Total Supir Terdaftar</p>
                        <h1 class="display-4 fw-bold mb-0">{{ $supirs->count() }}</h1>
                    </div>
                    <div class="col-auto">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-people fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Card -->

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead style="background-color: #f8f9fa;">
                            <tr>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">No</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Supir</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Foto</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Kontak</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary">Alamat</th>
                                <th class="px-4 py-3 text-uppercase small fw-semibold text-secondary text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supirs as $supir)
                                <tr class="card-hover">
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <!-- Driver Info -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="ms-3">
                                                <div class="fw-semibold">{{ $supir->nama_supir }}</div>
                                                <small class="text-muted">SIM: {{ $supir->no_sim }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Photo -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            @if($supir->photo)
                                                <img class="avatar-img rounded-circle border border-2"
                                                    src="{{ asset('storage/' . $supir->photo) }}" alt="{{ $supir->nama_supir }}"
                                                    data-bs-toggle="modal" data-bs-target="#photoModal{{ $supir->id_supir }}">
                                            @else
                                                <div class="avatar-placeholder rounded-circle border border-2">
                                                    {{ substr($supir->nama_supir, 0, 1) }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Contact -->
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-telephone text-muted me-2"></i>
                                            <span>{{ $supir->no_hp }}</span>
                                        </div>
                                    </td>

                                    <!-- Address -->
                                    <td class="px-4 py-3">
                                        <div class="text-truncate" style="max-width: 250px;" title="{{ $supir->alamat }}">
                                            {{ $supir->alamat }}
                                        </div>
                                    </td>



                                    <!-- Actions -->
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.supir.edit', $supir->id_supir) }}"
                                                class="btn btn-sm btn-outline-primary btn-action">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.supir.delete', $supir->id_supir) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus supir ini?');"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-action">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Photo Modal -->
                                @if($supir->photo)
                                    <div class="modal fade" id="photoModal{{ $supir->id_supir }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title">Foto {{ $supir->nama_supir }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center p-0">
                                                    <img src="{{ asset('storage/' . $supir->photo) }}"
                                                        alt="{{ $supir->nama_supir }}" class="img-fluid">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="py-5">
                                            <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                                            <h5 class="mt-3 fw-semibold">Belum ada data supir</h5>
                                            <p class="text-muted mb-4">Mulai dengan menambahkan supir baru</p>
                                            <a href="{{ route('admin.tambah.supir') }}" class="btn btn-primary">
                                                <i class="bi bi-plus-circle me-2"></i>Tambah Supir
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
@endsection