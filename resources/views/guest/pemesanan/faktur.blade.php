@extends('guest.layouts.app')
@section('title', 'Faktur Pembayaran')
@section('content')

<div class="container mx-auto px-4 py-6 max-w-4xl mt-20">
    <!-- Progress Steps -->
    <div class="mb-4">
        <div class="flex items-center justify-center">
            <div class="flex items-center">
                <div class="flex items-center text-blue-600">
                    <div class="rounded-full h-8 w-8 flex items-center justify-center bg-blue-600 text-white text-sm">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="ml-1 text-sm font-medium">Pemesanan</span>
                </div>
                <div class="w-12 h-1 bg-blue-600 mx-1"></div>
                <div class="flex items-center text-blue-600">
                    <div class="rounded-full h-8 w-8 flex items-center justify-center bg-blue-600 text-white text-sm">
                        @if($pembayaran && $pembayaran->bukti_pembayaran)
                            <i class="fas fa-check"></i>
                        @else
                            2
                        @endif
                    </div>
                    <span class="ml-1 text-sm font-medium">Pembayaran</span>
                </div>
                <div class="w-12 h-1 {{ $pembayaran && $pembayaran->bukti_pembayaran ? 'bg-blue-600' : 'bg-gray-300' }} mx-1"></div>
                <div class="flex items-center {{ $pembayaran && $pembayaran->bukti_pembayaran ? 'text-blue-600' : 'text-gray-400' }}">
                    <div class="rounded-full h-8 w-8 flex items-center justify-center {{ $pembayaran && $pembayaran->bukti_pembayaran ? 'bg-blue-600 text-white' : 'bg-gray-300 text-gray-600' }} text-sm">
                        3
                    </div>
                    <span class="ml-1 text-sm font-medium">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif

    <!-- Status Pembayaran -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-t-2xl p-4 mb-4">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center mb-1">
                    <i class="fas {{ $pembayaran && $pembayaran->bukti_pembayaran ? 'fa-check-circle' : 'fa-clock' }} text-xl mr-2"></i>
                    <span class="text-base font-semibold">
                        @if($pembayaran && $pembayaran->bukti_pembayaran)
                            @if($pembayaran->status_verifikasi == 'verified')
                                Pembayaran Terverifikasi
                            @elseif($pembayaran->status_verifikasi == 'rejected')
                                Pembayaran Ditolak
                            @else
                                Menunggu Verifikasi
                            @endif
                        @else
                            Menunggu Pembayaran
                        @endif
                    </span>
                </div>
                @if(!$pembayaran || !$pembayaran->bukti_pembayaran)
                <p class="text-blue-100 text-sm">Selesaikan pembayaran sebelum:</p>
                <p class="text-xl font-bold mt-1" id="deadline">
                    {{ \Carbon\Carbon::parse($pembayaran->batas_waktu ?? now()->addDay())->translatedFormat('d F Y, h:i A') }} WIB
                </p>
                @else
                <p class="text-blue-100 text-sm">Bukti pembayaran telah diupload pada:</p>
                <p class="text-xl font-bold mt-1">
                    {{ \Carbon\Carbon::parse($pembayaran->waktu_upload)->translatedFormat('d F Y, H:i') }} WIB
                </p>
                @endif
            </div>
            @if(!$pembayaran || !$pembayaran->bukti_pembayaran)
            <div class="text-right">
                <p class="text-blue-100 text-sm mb-1">Sisa Waktu</p>
                <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1">
                    <p class="text-blue-800 text-2xl font-bold" id="countdown">23:59:45</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Faktur Content -->
    <div class="bg-white rounded-b-2xl shadow-md">
        <!-- Header Faktur -->
        <div class="p-4 border-b border-gray-200 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-1">FAKTUR PEMBAYARAN</h1>
                <p class="text-gray-600 text-sm">Invoice #{{ $pembayaran->kode_pembayaran ?? 'INV-'.date('YmdHis') }}</p>
            </div>
           <div class="text-right">
            <p class="text-xs text-gray-500">Tanggal Pemesanan</p>
            <p class="font-semibold text-gray-800 text-sm">
                {{ \Carbon\Carbon::parse($pemesanan->tanggal_pemesanan ?? now())->translatedFormat('d F Y, H:i') }}
            </p>
        </div>
        </div>

        <!-- Kode Booking -->
        <div class="p-4 bg-blue-50 border-b border-blue-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Kode Booking</p>
                <p class="text-2xl font-bold text-blue-600">{{ $pemesanan->kode_booking ?? 'TRV-' . str_pad($pemesanan->id_pemesanan ?? 0, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <button onclick="copyBookingCode()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg transition flex items-center text-sm">
                <i class="fas fa-copy mr-1"></i> Salin
            </button>
        </div>

        <div class="p-4 space-y-4">
            <!-- Detail Perjalanan -->
            <div>
                <h3 class="text-base font-bold text-gray-800 mb-2 flex items-center">
                    <i class="fas fa-route text-blue-600 mr-1"></i> Detail Perjalanan
                </h3>
                <div class="bg-gray-50 rounded-lg p-3 text-sm">
                    <div class="flex justify-between mb-2">
                        <div>
                            <p class="text-gray-500">Dari</p>
                            <p class="font-semibold text-gray-800">{{ $pemesanan->jadwal->rute->kota_asal }}</p>
                            <p class="text-gray-600">{{ \Carbon\Carbon::parse($pemesanan->tanggal_keberangkatan ?? now())->translatedFormat('d F Y') }}</p>
                            <p class="text-blue-600 font-semibold">{{ \Carbon\Carbon::parse($pemesanan->jadwal->jam_berangkat ?? now())->format('H:i') }} WIB</p>
                            <p class="text-gray-500 text-xs">Penumpang</p>
                            <p class="font-semibold text-gray-800 text-sm">
                                {{ $pemesanan->total_penumpang ?? 0 }} Orang 
                                @if($pemesanan->penumpang->isNotEmpty())
                                    ({{ $pemesanan->penumpang->pluck('no_kursi')->join(', ') }})
                                @endif
                            </p>
                        </div>
                        <div class="px-2 self-center">
                            <i class="fas fa-arrow-right text-gray-400"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-500">Ke</p>
                            <p class="font-semibold text-gray-800">{{ $pemesanan->jadwal->rute->kota_tujuan }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 border-t border-gray-200 pt-2 text-center">
                    </div>
                </div>
            </div>

            <!-- Data Pemesan -->
            <div>
                <h3 class="text-base font-bold text-gray-800 mb-2 flex items-center">
                    <i class="fas fa-user text-blue-600 mr-1"></i> Data Pemesan
                </h3>
                <div class="bg-gray-50 rounded-lg p-3 text-sm space-y-1">
                    <div class="flex justify-between"><span class="text-gray-500">Nama</span><span class="font-semibold text-gray-800">{{ $pemesanan->nama_pemesan ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Email</span><span class="font-semibold text-gray-800">{{ $pemesanan->email_pemesan ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">No Telepon</span><span class="font-semibold text-gray-800">{{ $pemesanan->no_telp ?? '-' }}</span></div>
                </div>
            </div>

            <!-- Rincian Pembayaran -->
            <div>
                <h3 class="text-base font-bold text-gray-800 mb-2 flex items-center">
                    <i class="fas fa-file-invoice-dollar text-blue-600 mr-1"></i> Rincian Pembayaran
                </h3>
                <div class="bg-gray-50 rounded-lg p-3 text-sm space-y-1">
                    <div class="flex justify-between"><span>Harga Tiket</span><span class="font-semibold">Rp {{ number_format(($pemesanan->jadwal->harga ?? 0)*($pemesanan->total_penumpang ?? 1),0,',','.') }}</span></div>
                    <div class="h-px bg-gray-300 my-1"></div>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-800">Total</span>
                        <span class="font-bold text-blue-600">Rp {{ number_format($pembayaran->jumlah ?? $pemesanan->total_harga ?? 0,0,',','.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Status Bukti Pembayaran -->
            @if($pembayaran && $pembayaran->bukti_pembayaran)
            <div>
                <h3 class="text-base font-bold text-gray-800 mb-2 flex items-center">
                    <i class="fas fa-receipt text-blue-600 mr-1"></i> Bukti Pembayaran
                </h3>
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-600">Status:</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($pembayaran->status_verifikasi == 'verified') bg-green-100 text-green-800
                            @elseif($pembayaran->status_verifikasi == 'rejected') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            @if($pembayaran->status_verifikasi == 'verified') Terverifikasi
                            @elseif($pembayaran->status_verifikasi == 'rejected') Ditolak
                            @else Menunggu Verifikasi
                            @endif
                        </span>
                    </div>
                    <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" 
                         alt="Bukti Pembayaran" 
                         class="w-full max-w-md mx-auto rounded-lg shadow cursor-pointer"
                         onclick="showImageModal(this.src)">
                    <p class="text-xs text-gray-500 text-center mt-2">Klik gambar untuk memperbesar</p>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-3">
                @if(!$pembayaran || !$pembayaran->bukti_pembayaran)
                <button onclick="openUploadModal()" 
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-center text-sm shadow-md hover:shadow-lg">
                    <i class="fas fa-upload mr-1"></i> Upload Bukti
                </button>
                @else
                <a href="{{ route('pemesanan.etiket', $pemesanan->id_pemesanan) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg text-center text-sm shadow-md hover:shadow-lg">
                    <i class="fas fa-ticket-alt mr-1"></i> Lihat E-Tiket
                </a>
                @endif
                
                <button onclick="window.print()" 
                        class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 rounded-lg text-sm shadow-md hover:shadow-lg">
                    <i class="fas fa-print mr-1"></i> Cetak Faktur
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div id="uploadModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Upload Bukti Pembayaran</h3>
            <button onclick="closeUploadModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        
        <form action="{{ route('pemesanan.upload', $pemesanan->id_pemesanan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih File Gambar
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition relative">
                    <input type="file" 
                           name="bukti_pembayaran" 
                           id="bukti_pembayaran" 
                           accept="image/*"
                           class="hidden" 
                           onchange="handleFileSelect(event)"
                           required>
                    <label for="bukti_pembayaran" class="cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                        <p class="text-sm text-gray-600">Klik untuk upload gambar</p>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Max: 2MB)</p>
                    </label>
                </div>
                @error('bukti_pembayaran')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Lihat Gambar -->
            <div id="previewButtonWrapper" class="hidden mb-4 text-center">
                <button type="button" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition"
                        onclick="openImageModal()">
                    <i class="fas fa-eye mr-1"></i> Lihat Gambar
                </button>
            </div>

            <div class="flex gap-2">
                <button type="button" 
                        onclick="closeUploadModal()" 
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">
                    <i class="fas fa-upload mr-1"></i> Upload
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white bg-black bg-opacity-50 rounded-full w-10 h-10 flex items-center justify-center hover:bg-opacity-75">
            <i class="fas fa-times text-xl"></i>
        </button>
        <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-screen rounded-lg">
    </div>
</div>

<script>
// Countdown
@if(!$pembayaran || !$pembayaran->bukti_pembayaran)
function startCountdown(endTime) {
    const countdown = document.getElementById('countdown');
    const interval = setInterval(() => {
        const now = new Date().getTime();
        const distance = endTime - now;
        if(distance < 0) { 
            clearInterval(interval); 
            countdown.textContent="00:00:00"; 
            return; 
        }
        const h = Math.floor((distance % (1000*60*60*24)) / (1000*60*60));
        const m = Math.floor((distance % (1000*60*60)) / (1000*60));
        const s = Math.floor((distance % (1000*60)) / 1000);
        countdown.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
    }, 1000);
}
const batasWaktu = new Date("{{ $pembayaran->batas_waktu ?? now()->addDay() }}").getTime();
startCountdown(batasWaktu);
@endif

function copyBookingCode() {
    navigator.clipboard.writeText("{{ $pemesanan->kode_booking ?? 'TRV-00000' }}")
        .then(() => alert('Kode booking berhasil disalin!'));
}

function openUploadModal() {
    document.getElementById('uploadModal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadModal').classList.add('hidden');
    document.getElementById('imagePreview').classList.add('hidden');
}

function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}

function showImageModal(src) {
    document.getElementById('modalImage').src = src;
    document.getElementById('imageModal').classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

let uploadedImage = null;

function handleFileSelect(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        uploadedImage = e.target.result;
        document.getElementById('previewButtonWrapper').classList.remove('hidden');
    };
    reader.readAsDataURL(file);
}

function openImageModal() {
    if (!uploadedImage) return;
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    modalImg.src = uploadedImage;
    modal.classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadModal').classList.add('hidden');
    document.getElementById('bukti_pembayaran').value = '';
    document.getElementById('previewButtonWrapper').classList.add('hidden');
    uploadedImage = null;
}
</script>

<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');

@media print {
    .no-print { display: none !important; }
}
</style>

@endsection