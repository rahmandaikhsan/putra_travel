@extends('admin.layouts.app')

@section('title', 'Edit Jadwal Travel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb bg-transparent p-0 mb-2">
                <li class="breadcrumb-item"><a href="{{ route('admin.beranda') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.travel') }}">Jadwal Travel</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Jadwal Travel</li>
            </ol>
        </nav>

        <!-- Card Form -->
        <div class="card shadow-sm border-0">
            <div class="card-header">
                <h5>Edit Jadwal Travel</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.jadwal.travel.update', $jadwal->id_jadwal) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Pilih Rute -->
                    <div class="mb-3">
                        <label class="form-label">Pilih Rute <span class="text-danger">*</span></label>
                        <select name="rute_id" class="form-select @error('rute_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Rute --</option>
                            @foreach($rutes as $rute)
                                <option value="{{ $rute->id_rute }}" {{ $jadwal->rute_id == $rute->id_rute ? 'selected' : '' }}>
                                    {{ $rute->kota_asal }} → {{ $rute->kota_tujuan }}
                                </option>
                            @endforeach
                        </select>
                        @error('rute_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Jam Berangkat -->
                    <div class="mb-3">
                        <label class="form-label">Jam Berangkat <span class="text-danger">*</span></label>
                        <input type="time" name="jam_berangkat"
                            class="form-control @error('jam_berangkat') is-invalid @enderror"
                            value="{{ old('jam_berangkat', $jadwal->jam_berangkat) }}" required>
                        @error('jam_berangkat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Kursi Total -->
                    <div class="mb-3">
                        <label class="form-label">Jumlah Kursi <span class="text-danger">*</span></label>
                        <input type="number" name="kursi_total"
                            class="form-control @error('kursi_total') is-invalid @enderror"
                            value="{{ old('kursi_total', $jadwal->kursi_total) }}" min="1" required>
                        @error('kursi_total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div class="mb-3">
                        <label class="form-label">Harga <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                            value="{{ old('harga', $jadwal->harga) }}" min="0" required>
                        @error('harga')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Tersedia" {{ $jadwal->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Tidak Tersedia" {{ $jadwal->status == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak
                                Tersedia</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.jadwal.travel') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection