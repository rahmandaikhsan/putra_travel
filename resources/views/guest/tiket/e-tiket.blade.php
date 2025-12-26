@extends('guest.layouts.app')
@section('title', 'E-Tiket Saya - PT. Putra Sicincin Travel')
@section('content')

<style>
    .ticket-card {
        transition: all 0.3s ease;
        border-left: 4px solid #e5e7eb;
    }
    
    .ticket-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .ticket-card.status-dikonfirmasi {
        border-left-color: #10b981;
    }

     .ticket-card.status-dikonfimasi {
        border-left-color: #10b981;
    }
    
    .ticket-card.status-menunggu {
        border-left-color: #f59e0b;
    }
    
    .ticket-card.status-kadaluarsa,
    .ticket-card.status-dibatalkan {
        border-left-color: #ef4444;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }
    
    .status-badge.dikonfirmasi {
        background-color: #d1fae5;
        color: #065f46;
    }
    
    .status-badge.menunggu {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .status-badge.kadaluarsa,
    .status-badge.dibatalkan {
        background-color: #fee2e2;
        color: #991b1b;
    }
    
    .status-badge.riwayat {
        background-color: #e5e7eb;
        color: #374151;
    }
    
    .route-icon {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #6b7280;
    }
    
    .info-label {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        font-size: 0.95rem;
        color: #111827;
        font-weight: 500;
    }
    
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }
    
    .empty-state-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 1.5rem;
        opacity: 0.5;
    }
</style>

<div class="container mx-auto px-4 py-8 max-w-6xl">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">E-Tiket Saya</h1>
        <p class="text-gray-600">Kelola dan lihat semua tiket perjalanan Anda</p>
    </div>

    <!-- Filter Tabs (Optional) -->
  <div class="mb-6 border-b border-gray-200">
    <div class="flex gap-4">
        <a href="{{ route('my.ticket', ['tab' => 'semua']) }}" 
           class="pb-3 border-b-2 {{ $tab == 'semua' ? 'border-blue-600 text-blue-600 font-medium' : 'border-transparent text-gray-600' }}">
           Semua Tiket
        </a>
        <a href="{{ route('my.ticket', ['tab' => 'aktif']) }}" 
           class="pb-3 border-b-2 {{ $tab == 'aktif' ? 'border-blue-600 text-blue-600 font-medium' : 'border-transparent text-gray-600' }}">
           Aktif
        </a>
        <a href="{{ route('my.ticket', ['tab' => 'riwayat']) }}" 
           class="pb-3 border-b-2 {{ $tab == 'riwayat' ? 'border-blue-600 text-blue-600 font-medium' : 'border-transparent text-gray-600' }}">
           Riwayat
        </a>
    </div>
</div>


    @forelse ($pemesanan as $ps)
    @php
        $statusBayar = $ps->pembayaran->status_pembayaran ?? 'menunggu';
        $statusPemesanan = $ps->status_pemesanan;

        // Cek waktu berangkat
        $waktuBerangkat = \Carbon\Carbon::parse(
            \Carbon\Carbon::parse($ps->tanggal_keberangkatan)->format('Y-m-d') 
            . ' ' . $ps->jadwal->jam_berangkat
        );
        $sudahLewat = $waktuBerangkat->isPast();
        
        // Tentukan class status untuk styling
        $statusClass = 'status-' . strtolower($statusBayar);
    @endphp

    <div class="ticket-card {{ $statusClass }} bg-white rounded-xl shadow-md mb-4 overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                
                <!-- Left Section - Trip Info -->
                <div class="flex-1">
                    <!-- Booking Code -->
                    <div class="mb-4">
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode Booking</span>
                        <p class="text-xl font-bold text-gray-900 mt-1">{{ $ps->kode_pemesanan }}</p>
                    </div>

                    <!-- Route -->
                    <div class="mb-4">
                        <div class="flex items-center gap-3">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-900">{{ $ps->jadwal->rute->kota_asal }}</p>
                            </div>
                            <div class="flex-1">
                                <svg class="w-full h-8" viewBox="0 0 100 20" xmlns="http://www.w3.org/2000/svg">
                                    <line x1="0" y1="10" x2="90" y2="10" stroke="#d1d5db" stroke-width="2" stroke-dasharray="5,5"/>
                                    <circle cx="95" cy="10" r="4" fill="#3b82f6"/>
                                </svg>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-gray-900">{{ $ps->jadwal->rute->kota_tujuan }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <p class="info-label">📅 Tanggal</p>
                            <p class="info-value">
                                {{ \Carbon\Carbon::parse($ps->tanggal_keberangkatan)->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="info-label">🕐 Jam</p>
                            <p class="info-value">{{ $ps->jadwal->jam_berangkat }}</p>
                        </div>
                        <div>
                            <p class="info-label">💺 No Kursi</p>
                            <p class="info-value">
                                {{ $ps->penumpang->pluck('kursi.nomor_kursi')->join(', ') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Section - Status & Action -->
                <div class="lg:text-right lg:min-w-[200px] border-t lg:border-t-0 lg:border-l lg:pl-6 pt-4 lg:pt-0">
                    <!-- Status Badge -->
                    <div class="mb-4">
                        <p class="info-label mb-2">Status Pembayaran</p>
                       <span class="status-badge {{ strtolower($statusBayar) }}">
                        @if($statusBayar == 'dikonfirmasi')
                            ✓ {{ $statusBayar }}
                        @elseif($statusBayar == 'menunggu')
                            ⏱ {{ $statusBayar }}
                        @else
                            ✕ {{ $statusBayar }}
                        @endif
                    </span>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <p class="info-label">Total Pembayaran</p>
                        <p class="text-2xl font-bold text-black-600">
                            Rp {{ number_format($ps->total_harga, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Action Button -->
                    <div class="mt-4">
                        @if ($statusPemesanan == 'canceled')
                            <button disabled class="w-full bg-red-100 text-red-700 px-5 py-2.5 rounded-lg font-semibold cursor-not-allowed">
                                ✕ Dibatalkan
                            </button>

                        @elseif ($statusBayar == 'kadaluarsa')
                            <button disabled class="w-full bg-gray-100 text-gray-700 px-5 py-2.5 rounded-lg font-semibold cursor-not-allowed">
                                ⏱ Kadaluarsa
                            </button>

                        @elseif ($sudahLewat)
                            <button disabled class="w-full bg-green-600 text-white px-5 py-2.5 rounded-lg font-semibold cursor-not-allowed">
                                📋 Riwayat
                            </button>

                        @else
                            <a href="{{ route('pemesanan.etiket', $ps->id_pemesanan) }}" 
                               class="block w-full bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-semibold text-center transition-colors">
                                👁 Lihat Tiket
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    @empty
<!-- Empty State -->
<div class="empty-state bg-white rounded-xl shadow-sm p-12">
    <div class="empty-state-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-gray-400">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
    </div>
    <h3 class="text-xl font-semibold text-gray-900 mb-2">
        @if($tab == 'riwayat')
            Belum Ada Riwayat Perjalanan
        @elseif($tab == 'aktif')
            Belum Ada Tiket Aktif
        @else
            Belum Ada Pemesanan
        @endif
    </h3>
    <p class="text-gray-600 mb-6">
        @if($tab == 'riwayat')
            Anda belum memiliki riwayat perjalanan
        @elseif($tab == 'aktif')
            Anda belum memiliki tiket aktif
        @else
            Anda belum memiliki tiket perjalanan. Mulai pesan tiket sekarang!
        @endif
    </p>
    @if($tab != 'riwayat')
    <a href="{{ url('/') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
        🔍 Cari Tiket
    </a>
    @endif
</div>
@endforelse

    <!-- Pagination -->
    @if($pemesanan->hasPages())
    <div class="pagination-wrapper">
        {{ $pemesanan->links() }}
    </div>
    @endif
</div>

@endsection