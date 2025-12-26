@extends('guest.layouts.app')
@section('title', 'Batalkan Pemesanan')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-lg">

    <h1 class="text-xl font-bold mb-4">Batalkan Pemesanan</h1>

    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-700">Apakah Anda yakin ingin membatalkan pemesanan dengan kode:</p>

        <p class="font-bold text-lg mt-2">{{ $pemesanan->kode_pemesanan }}</p>

        <p class="mt-4 text-red-600">
            Pembatalan hanya berlaku karena pembayaran kadaluarsa.
        </p>

        <form method="POST" action="{{ route('pemesanan.batalkan.proses', $pemesanan->id_pemesanan) }}">
            @csrf
            <div class="mt-6 flex justify-between">
                <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-500 text-white rounded">
                    Kembali
                </a>

                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">
                    Ya, Batalkan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
