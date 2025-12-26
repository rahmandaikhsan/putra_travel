@extends('layouts.guest')

@section('content')
<div class="container mx-auto py-12">
    <h2 class="text-2xl font-bold mb-6">Riwayat E-Tiket Saya</h2>

    @if($pemesanan->isEmpty())
        <p class="text-gray-500">Belum ada pemesanan.</p>
    @else
        <div class="grid gap-6">
            @foreach($pemesanan as $p)
                <div class="p-4 border rounded-lg flex justify-between items-center">
                    <div>
                        <p class="font-semibold">{{ $p->jadwal->rute->asal ?? '-' }} → {{ $p->jadwal->rute->tujuan ?? '-' }}</p>
                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($p->jadwal->waktu_berangkat)->format('d F Y, H:i') }}</p>
                        <p class="text-sm">Kode Booking: <span class="font-medium">{{ $p->kode_booking ?? '-' }}</span></p>
                        <p class="text-sm">Status Pembayaran: <span class="font-medium">{{ $p->status_pembayaran }}</span></p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('pemesanan.etiket', $p->id_pemesanan) }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                           Lihat E-Tiket
                        </a>
                        <a href="{{ route('pemesanan.faktur', $p->id_pemesanan) }}" 
                           class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg text-sm">
                           Faktur
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
