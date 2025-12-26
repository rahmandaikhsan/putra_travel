@extends('guest.layouts.app')
@section('title', 'Pembayaran')
@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto mt-20">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Pembayaran</h1>
            <p class="text-gray-600 mt-2">Pilih metode pembayaran dan selesaikan transaksi Anda</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center">
                    <div class="flex items-center text-blue-600">
                        <div class="rounded-full h-10 w-10 flex items-center justify-center bg-blue-600 text-white">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="ml-2 font-medium">Pemesanan</span>
                    </div>
                    <div class="w-16 h-1 bg-blue-600 mx-2"></div>
                    <div class="flex items-center text-blue-600">
                        <div class="rounded-full h-10 w-10 flex items-center justify-center bg-blue-600 text-white">
                            2
                        </div>
                        <span class="ml-2 font-medium">Pembayaran</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300 mx-2"></div>
                    <div class="flex items-center text-gray-400">
                        <div class="rounded-full h-10 w-10 flex items-center justify-center bg-gray-300 text-white">
                            3
                        </div>
                        <span class="ml-2">Selesai</span>
                    </div>
                </div>
            </div>
        </div>
        <nav class="flex items-center text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
              <!-- Home -->
              <li class="inline-flex items-center">
                <a href="{{ route('guest.beranda') }}" 
                   class="inline-flex items-center text-blue-600">
                  <i class="fas fa-home mr-2"></i>
                  Home
                </a>
              </li>
          
              <!-- Separator -->
              <li>
                <div class="flex items-center">
                  <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                  <a href="{{ route('guest.pemesanan', $pemesanan->jadwal->id_jadwal) }}" 
                    class="text-blue-600 font-medium">
                   Pemesanan
                 </a>
                 
                </div>
              </li>

              <li>
                <div class="flex items-center">
                  <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                  <span class="text-gray-700 font-medium">Pembayaran</span>
                </div>
              </li>
            </ol>
        </nav>
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-3">
                <!-- Form Metode Pembayaran -->
                <form action="{{ route('pemesanan.faktur', $pemesanan->id_pemesanan) }}" method="GET" id="paymentForm">
                    @csrf
                    <input type="hidden" name="id_pemesanan" value="{{ $pemesanan->id_pemesanan ?? '' }}">
                    <input type="hidden" name="total_harga" value="{{ $pemesanan->total_harga ?? 0 }}">

                    <!-- Transfer Bank -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-university mr-2"></i>Transfer Bank
                        </h3>
                        @php
                            $banks = [
                                ['id'=>'bca','name'=>'Bank BCA','desc'=>'Transfer ke rekening BCA','logo'=>'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg'],
                                ['id'=>'mandiri','name'=>'Bank Mandiri','desc'=>'Transfer ke rekening Mandiri','logo'=>'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg'],
                                ['id'=>'bni','name'=>'Bank BNI','desc'=>'Transfer ke rekening BNI','logo'=>'https://upload.wikimedia.org/wikipedia/id/5/55/BNI_logo.svg'],
                                ['id'=>'bri','name'=>'Bank BRI','desc'=>'Transfer ke rekening BRI','logo'=>'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_2020.svg']
                            ];
                        @endphp
                        <div class="space-y-3">
                            @foreach ($banks as $bank)
                            <label class="payment-method flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                <input type="radio" name="metode_pembayaran" value="{{ $bank['id'] }}" class="w-5 h-5 text-blue-600">
                                <img src="{{ $bank['logo'] }}" alt="{{ $bank['name'] }}" class="h-8 mx-4">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">{{ $bank['name'] }}</p>
                                    <p class="text-sm text-gray-500">{{ $bank['desc'] }}</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- E-Wallet -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-wallet mr-2"></i>E-Wallet
                        </h3>
                        @php
                            $ewallets = [
                                ['id'=>'gopay','name'=>'GoPay','color'=>'bg-green-500'],
                                ['id'=>'ovo','name'=>'OVO','color'=>'bg-purple-600'],
                                ['id'=>'dana','name'=>'DANA','color'=>'bg-blue-500'],
                            ];
                        @endphp
                        <div class="space-y-3">
                            @foreach ($ewallets as $ew)
                            <label class="payment-method flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                <input type="radio" name="metode_pembayaran" value="{{ $ew['id'] }}" class="w-5 h-5 text-blue-600">
                                <div class="h-8 w-16 {{ $ew['color'] }} rounded mx-4 flex items-center justify-center">
                                    <span class="text-white font-bold text-sm">{{ $ew['name'] }}</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">{{ $ew['name'] }}</p>
                                    <p class="text-sm text-gray-500">Bayar dengan {{ $ew['name'] }}</p>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6 mb-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-receipt mr-2"></i>Ringkasan Pembayaran
                    </h3>

                    <!-- Kode Booking -->
                    <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs text-gray-600 mb-1">Kode Booking</p>
                        <p class="text-lg font-bold text-blue-600">{{ $pemesanan->kode_booking ?? 'TRV-' . str_pad($pemesanan->id_pemesanan ?? 0, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>

                    <!-- Detail Perjalanan -->
                    <div class="space-y-3 mb-4 pb-4 border-b border-gray-200">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Dari</p>
                                <p class="font-semibold text-gray-800">{{ $pemesanan->jadwal->rute->kota_asal }}</p>
                            </div>
                            <i class="fas fa-arrow-right text-gray-400 mt-2"></i>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Ke</p>
                                <p class="font-semibold text-gray-800">{{ $pemesanan->jadwal->rute->kota_tujuan }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <p class="text-gray-500">Tanggal</p>
                                <p class="font-medium">
                                    {{ \Carbon\Carbon::parse($pemesanan->jadwal->waktu_berangkat ?? now())->translatedFormat('d F Y') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-500">Jam</p>
                                <p class="font-medium">
                                    {{ \Carbon\Carbon::parse($pemesanan->jadwal->waktu_berangkat ?? now())->format('H:i') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-500">Penumpang</p>
                                <p class="font-medium">{{ $pemesanan->total_penumpang ?? '-' }} Orang</p>
                            </div>
                            <div>
                                <p class="text-gray-500">No Kursi</p>
                                <p class="font-medium">
                                    {{ $pemesanan->penumpang->pluck('kursi.nomor_kursi')->join(', ') ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                  <!-- Data Pemesan -->
<div class="mb-6 pb-4 border-b border-gray-200">
    <p class="text-sm font-semibold text-gray-800 mb-3 uppercase tracking-wide">
        Data Pemesan
    </p>

    <div class="bg-gray-50 p-3 rounded-lg space-y-2 text-sm">
        <div class="flex justify-between">
            <span class="text-gray-600">Nama :</span>
            <span class="font-medium text-gray-900">{{ $pemesanan->nama_pemesan ?? '-' }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-600">Email :</span>
            <span class="font-medium text-gray-900">{{ $pemesanan->email_pemesan ?? '-' }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-600">No. Telp :</span>
            <span class="font-medium text-gray-900">{{ $pemesanan->no_telp ?? '-' }}</span>
        </div>
    </div>
</div>

                    <!-- Rincian Harga -->
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">
                                Harga Tiket x {{ $pemesanan->total_penumpang ?? 1 }}
                            </span>
                            <span class="font-medium">
                                Rp {{ number_format(($pemesanan->jadwal->harga ?? 0) * ($pemesanan->total_penumpang ?? 1), 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between pt-3 border-t border-gray-200">
                            <span class="font-semibold text-gray-800">Total Bayar</span>
                            <span class="font-bold text-blue-600 text-xl">Rp {{ number_format($pemesanan->total_harga ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Bayar -->
                <button type="submit" 
                        form="paymentForm"
                        id="payButton"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-lg transition shadow-md hover:shadow-lg disabled:bg-gray-400 disabled:cursor-not-allowed"
                        disabled>
                    Pilih Metode Pembayaran
                </button>

                <div class="mt-4 p-3 bg-yellow-50 rounded-lg">
                    <p class="text-xs text-yellow-800">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Pastikan Anda melakukan pembayaran sebelum batas waktu berakhir
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const paymentMethods = document.querySelectorAll('.payment-method input[type="radio"]');
const payButton = document.getElementById('payButton');

paymentMethods.forEach(method => {
    method.addEventListener('change', function() {
        document.querySelectorAll('.payment-method').forEach(pm => {
            pm.classList.remove('border-blue-500', 'bg-blue-50');
        });
        if (this.checked) {
            this.closest('.payment-method').classList.add('border-blue-500', 'bg-blue-50');
            payButton.disabled = false;
            payButton.innerHTML = 'Bayar Sekarang <i class="fas fa-arrow-right ml-2"></i>';
        }
    });
});

</script>

<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
.payment-method { transition: all 0.3s ease; }
.payment-method:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
</style>

@endsection
