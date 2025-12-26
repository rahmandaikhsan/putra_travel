@extends('guest.layouts.app')
@section('title', 'Pemesanan Tiket')
@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto mt-20">
        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center">
                    <div class="flex items-center text-blue-600">
                        <div class="rounded-full h-10 w-10 flex items-center justify-center bg-blue-600 text-white">1</div>
                        <span class="ml-2 font-medium">Pemesanan</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300 mx-2"></div>
                    <div class="flex items-center text-gray-400">
                        <div class="rounded-full h-10 w-10 flex items-center justify-center bg-gray-300 text-white">2</div>
                        <span class="ml-2">Pembayaran</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300 mx-2"></div>
                    <div class="flex items-center text-gray-400">
                        <div class="rounded-full h-10 w-10 flex items-center justify-center bg-gray-300 text-white">3</div>
                        <span class="ml-2">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <nav class="flex items-center text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('guest.beranda') }}" class="inline-flex items-center text-blue-600">
                            <i class="fas fa-home mr-2"></i> Beranda
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-700 font-medium">Pemesanan</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-3xl font-bold text-gray-800">Pemesanan Tiket</h1>
            <p class="text-gray-600 mt-2">Lengkapi data penumpang untuk melanjutkan pemesanan</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Data Penumpang (Kiri) -->
            <div class="lg:col-span-2">
                <form action="{{ route('pemesanan.store') }}" method="POST" id="bookingForm">
                    @csrf
                    @if ($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-circle text-red-500"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Terjadi kesalahan:</h3>
                <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
                    <input type="hidden" name="id_jadwal" value="{{ $jadwal->id_jadwal }}">
                    <input type="hidden" name="tanggal_keberangkatan" id="tanggalKeberangkatanInput">

                    <!-- Dynamic Passenger Forms -->
                    <div id="passengerContainer">
                        <div class="passenger-form bg-white rounded-lg shadow-md p-6 mb-4" data-passenger="1">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">
                                    <i class="fas fa-user mr-2 text-blue-600"></i>Penumpang 1
                                </h3>
                                <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">Dewasa</span>
                            </div>
                            <div class="space-y-4">
                                <!-- Nama Lengkap -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="penumpang[0][nama_penumpang]" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="Contoh: Ahmad Suryanto" required>
                                    <p class="text-xs text-gray-500 mt-1">Sesuai KTP/Paspor/SIM</p>
                                </div>

                               

                                <!-- Tombol pilih kursi -->
                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Nomor Kursi <span class="text-red-500">*</span>
                                    </label>
                                    <button type="button" class="btnPilihKursi w-full px-4 py-3 border border-gray-300 rounded-lg bg-white hover:bg-blue-50 transition text-gray-700 flex items-center justify-between" disabled>
                                        <span class="kursiText">Pilih Tanggal Dahulu</span>
                                        <i class="fas fa-chair text-gray-500"></i>
                                    </button>
                                    <input type="hidden" name="penumpang[0][no_kursi]" class="no_kursi" value="" required>
                                    <p class="text-xs text-red-500 mt-1" id="kursiError0"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Button Tambah Penumpang -->
                    <button type="button" id="addPassenger" class="w-full py-3 border-2 border-dashed border-blue-300 rounded-lg text-blue-600 font-medium hover:bg-blue-50 transition mb-6" disabled>
                        <i class="fas fa-plus mr-2"></i>Tambah Penumpang
                    </button>

                    <!-- Pilih Tanggal Keberangkatan -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Tanggal Keberangkatan
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Pilih Tanggal <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="tanggalKeberangkatan" name="tanggal_keberangkatan_form" 
                                       min="{{ now()->format('Y-m-d') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                                       required>
                                <p class="text-xs text-gray-500 mt-1">Pilih tanggal keberangkatan untuk memilih kursi</p>
                            </div>
                        </div>
                    </div>

                    <!-- Data Pemesan -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-address-card mr-2 text-blue-600"></i>Data Pemesan
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="nama_pemesan" value="{{ Auth::user()->nama ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email_pemesan" value="{{ Auth::user()->email ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                                    <input type="tel" name="no_telepon" value="{{ Auth::user()->no_telp ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">
                            <i class="fas fa-credit-card mr-2 text-blue-600"></i>Metode Pembayaran
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-3 border border-blue-200 rounded-lg bg-blue-50">
                                <input type="radio" id="transfer" name="metode_pembayaran" value="transfer" class="h-5 w-5 text-blue-600" checked>
                                <label for="transfer" class="ml-3 flex-1">
                                    <span class="block text-sm font-semibold text-gray-900">Transfer Bank</span>
                                    <span class="block text-xs text-gray-600">Pembayaran melalui transfer bank</span>
                                </label>
                                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-building-columns text-white text-sm"></i>
                                </div>
                            </div>
                            <div class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <input type="radio" id="cash" name="metode_pembayaran" value="cash" class="h-5 w-5 text-blue-600">
                                <label for="cash" class="ml-3 flex-1">
                                    <span class="block text-sm font-semibold text-gray-900">e-Wallet</span>
                                    <span class="block text-xs text-gray-600">e-Wallet</span>
                                </label>
                                <div class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-money-bill text-gray-600 text-sm"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Ringkasan Tiket (Kanan) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-ticket-alt mr-2 text-blue-600"></i>Ringkasan Tiket
                    </h3>

                    <!-- Detail Perjalanan -->
                    <div class="space-y-4 mb-6">
                        <div class="pb-4 border-b border-gray-200">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <p class="text-sm text-gray-500">Dari</p>
                                    <p class="font-semibold text-gray-800">{{ $tiket->asal }}</p>
                                </div>
                                <i class="fas fa-arrow-right text-gray-400 mt-2"></i>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Ke</p>
                                    <p class="font-semibold text-gray-800">{{ $tiket->tujuan }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Detail tambahan -->
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600"><i class="far fa-clock mr-2 text-blue-600"></i>Waktu</span>
                                <span class="text-sm font-medium">{{ $tiket->jam ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600"><i class="far fa-calendar-alt mr-2 text-blue-600"></i>Tanggal</span>
                                <span class="text-sm font-medium" id="ringkasanTanggal">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600"><i class="fas fa-chair mr-2 text-blue-600"></i>Kursi</span>
                                <span class="text-sm font-medium" id="ringkasanKursi">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Rincian Harga -->
                    <div class="border-t border-gray-200 pt-4 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Harga Tiket (x <span id="jumlahPenumpang">1</span>)</span>
                            <span class="font-medium" id="hargaSatuan">
                                Rp {{ number_format($tiket->harga ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Total Bayar -->
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <div class="flex justify-between text-sm font-semibold">
                            <span>Total Bayar</span>
                            <span class="font-bold text-blue-600 text-lg" id="totalPrice">
                                Rp {{ number_format($tiket->harga ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Button Lanjutkan -->
                    <button type="submit" form="bookingForm" class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed" id="submitBtn" disabled>
                        Lanjutkan ke Pembayaran
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>

                    <!-- Info -->
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs text-blue-800">
                            <i class="fas fa-info-circle mr-1"></i> 
                            Tiket akan dikirim ke email setelah pembayaran dikonfirmasi
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kursi -->
<div id="kursiModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-[90%] max-w-md p-6 relative border border-gray-200">
        <!-- Tombol Close -->
        <button id="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
            <i class="fas fa-times text-lg"></i>
        </button>
        
        <!-- Judul -->
        <h3 class="text-xl font-semibold text-gray-800 text-center mb-6">
            <i class="fas fa-chair mr-2 text-blue-600"></i>Pilih Kursi
        </h3>
        
        <!-- Info Tanggal -->
        <div class="mb-4 p-3 bg-blue-50 rounded-lg">
            <p class="text-sm text-blue-800 text-center">
                <i class="fas fa-calendar-alt mr-1"></i>
                Tanggal: <span id="modalTanggal">-</span>
            </p>
        </div>
        
        <!-- Layout kursi -->
        <div class="mb-6">
            <div class="flex justify-center mb-4">
                <div class="w-20 h-10 bg-gray-400 rounded-lg flex items-center justify-center text-white text-sm font-semibold">
                    SUPIR
                </div>
            </div>
            
            <div class="grid grid-cols-4 gap-3 justify-items-center mb-3" id="kursiContainer">
                <!-- Kursi akan di-generate oleh JavaScript -->
            </div>
            
            <!-- Legenda -->
            <div class="flex justify-center space-x-4 mt-4">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-600 rounded mr-2"></div>
                    <span class="text-xs text-gray-600">Tersedia</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-gray-400 rounded mr-2"></div>
                    <span class="text-xs text-gray-600">Terisi</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-blue-600 rounded mr-2"></div>
                    <span class="text-xs text-gray-600">Dipilih</span>
                </div>
            </div>
        </div>
        
        <p class="text-xs text-gray-500 text-center">
            Klik kursi untuk memilih tempat duduk Anda
        </p>
    </div>
</div>

<script>
let passengerCount = 1;
let selectedSeats = new Set();
const basePrice = {{ $tiket->harga ?? 0 }};
const maxKursi = {{ $jumlahKursi ?? 7 }};
const kursiTerpakai = @json($kursiTerpakai ?? []); // Ubah dari const ke let jika perlu dimodifikasi
let activePassenger = null;
let selectedTanggal = null;

// Fungsi untuk mengupdate total harga
function updatePrice() {
    const total = basePrice * passengerCount;
    document.getElementById('totalPrice').textContent = formatRupiah(total);
    document.getElementById('jumlahPenumpang').textContent = passengerCount;
    document.getElementById('hargaSatuan').textContent = formatRupiah(basePrice);
}

// Fungsi format rupiah
function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
}

// Fungsi untuk mengupdate ringkasan
function updateRingkasan() {
    const tanggalInput = document.getElementById('tanggalKeberangkatan');
    const ringkasanTanggal = document.getElementById('ringkasanTanggal');
    
    if (tanggalInput.value) {
        const date = new Date(tanggalInput.value);
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        ringkasanTanggal.textContent = date.toLocaleDateString('id-ID', options);
    } else {
        ringkasanTanggal.textContent = '-';
    }
    
    // Update kursi yang dipilih
    const allSeats = Array.from(document.querySelectorAll('.no_kursi'))
        .map(input => input.value)
        .filter(value => value !== '');
    document.getElementById('ringkasanKursi').textContent = allSeats.length > 0 ? allSeats.join(', ') : '-';
}

// Fungsi untuk cek validasi form
function validateForm() {
    const tanggal = document.getElementById('tanggalKeberangkatan').value;
    const submitBtn = document.getElementById('submitBtn');
    const addPassengerBtn = document.getElementById('addPassenger');
    
    // Cek semua kursi sudah dipilih
    const allKursi = Array.from(document.querySelectorAll('.no_kursi'));
    const allKursiFilled = allKursi.every(input => input.value !== '');
    const allNamaFilled = Array.from(document.querySelectorAll('[name*="[nama_penumpang]"]'))
        .every(input => input.value.trim() !== '');
    
    if (tanggal && allKursiFilled && allNamaFilled) {
        submitBtn.disabled = false;
        addPassengerBtn.disabled = passengerCount >= maxKursi;
    } else {
        submitBtn.disabled = true;
        addPassengerBtn.disabled = passengerCount >= maxKursi || !tanggal;
    }
}

// Fungsi untuk generate layout kursi dari database
function generateKursiLayout() {
    const container = document.getElementById('kursiContainer');
    container.innerHTML = '';
    
    // Loop sesuai jumlah kursi yang ada (7 kursi dari tbl_kursi_mobil)
    for (let i = 1; i <= maxKursi; i++) {
        const nomorKursi = i.toString();
        const isTerpakai = kursiTerpakai.includes(nomorKursi);
        const isSelected = selectedSeats.has(nomorKursi);
        
        const button = document.createElement('button');
        button.type = 'button';
        button.className = `kursi w-12 h-12 rounded-lg flex items-center justify-center font-semibold transition-all ${
            isTerpakai 
                ? 'bg-gray-400 text-white cursor-not-allowed' 
                : isSelected 
                    ? 'bg-blue-600 text-white' 
                    : 'bg-green-100 text-green-700 hover:bg-green-200'
        }`;
        button.dataset.nomor = nomorKursi;
        button.textContent = nomorKursi;
        button.disabled = isTerpakai;
        
        if (!isTerpakai) {
            button.addEventListener('click', () => selectKursi(nomorKursi));
        }
        
        container.appendChild(button);
    }
}

// Fungsi pilih kursi
function selectKursi(nomor) {
    if (selectedSeats.has(nomor.toString())) {
        // Jika sudah dipilih, lepas pilihan
        selectedSeats.delete(nomor.toString());
        
        // Hapus dari input penumpang yang memilih kursi ini
        document.querySelectorAll('.no_kursi').forEach(input => {
            if (input.value === nomor.toString()) {
                input.value = '';
                const passengerForm = input.closest('.passenger-form');
                passengerForm.querySelector('.kursiText').textContent = 'Pilih Kursi';
            }
        });
    } else {
        // Tambah ke set kursi yang dipilih
        selectedSeats.add(nomor.toString());
        
        // Update input penumpang yang aktif
        if (activePassenger) {
            const kursiInput = activePassenger.querySelector('.no_kursi');
            kursiInput.value = nomor;
            activePassenger.querySelector('.kursiText').textContent = `Kursi ${nomor}`;
        }
    }
    
    generateKursiLayout();
    updateRingkasan();
    validateForm();
}

// Event Listener untuk DOM
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('kursiModal');
    const tanggalInput = document.getElementById('tanggalKeberangkatan');
    const tanggalHiddenInput = document.getElementById('tanggalKeberangkatanInput');
    
    // Set tanggal minimum ke hari ini
    tanggalInput.min = new Date().toISOString().split('T')[0];
    
    // Event untuk tanggal keberangkatan
   // Event untuk tanggal keberangkatan
tanggalInput.addEventListener('change', async function() {
    selectedTanggal = this.value;
    tanggalHiddenInput.value = this.value;
    
    // Fetch kursi terpakai via AJAX
    try {
        const response = await fetch(`{{ route('pemesanan.kursi-terpakai', $jadwal->id_jadwal) }}?tanggal=${selectedTanggal}`);
        const data = await response.json();
        
        // Update kursiTerpakai dengan data baru
        kursiTerpakai.length = 0; // Kosongkan array
        kursiTerpakai.push(...data.kursi); // Isi dengan data baru
        
        // Reset selected seats karena tanggal berubah
        selectedSeats.clear();
        document.querySelectorAll('.no_kursi').forEach(input => {
            input.value = '';
        });
        document.querySelectorAll('.kursiText').forEach(span => {
            span.textContent = 'Pilih Kursi';
        });
        
    } catch (error) {
        console.error('Error fetching kursi terpakai:', error);
        alert('Gagal memuat data kursi. Silakan coba lagi.');
    }
    
    // Enable tombol pilih kursi
    document.querySelectorAll('.btnPilihKursi').forEach(btn => {
        btn.disabled = false;
        btn.querySelector('.kursiText').textContent = 'Pilih Kursi';
    });
    
    // Enable tombol tambah penumpang
    document.getElementById('addPassenger').disabled = passengerCount >= maxKursi;
    
    updateRingkasan();
    validateForm();
});
    
    // Buka modal kursi
    document.body.addEventListener('click', (e) => {
        const btn = e.target.closest('.btnPilihKursi');
        if (btn && !btn.disabled) {
            activePassenger = btn.closest('.passenger-form');
            document.getElementById('modalTanggal').textContent = selectedTanggal;
            
            // Highlight kursi yang sudah dipilih oleh penumpang aktif
            const currentSeat = activePassenger.querySelector('.no_kursi').value;
            if (currentSeat) {
                selectedSeats.add(currentSeat);
            }
            
            generateKursiLayout();
            modal.classList.remove('hidden');
        }
    });
    
    // Tutup modal
    document.getElementById('closeModal').addEventListener('click', () => {
        modal.classList.add('hidden');
    });
    
    // Tambah penumpang
    document.getElementById('addPassenger').addEventListener('click', function() {
        if (passengerCount >= maxKursi) {
            alert(`Maksimal ${maxKursi} penumpang`);
            return;
        }
        
        passengerCount++;
        const index = passengerCount - 1;
        
        const passengerHTML = `
            <div class="passenger-form bg-white rounded-lg shadow-md p-6 mb-4" data-passenger="${passengerCount}">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-user mr-2 text-blue-600"></i>Penumpang ${passengerCount}
                    </h3>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">Dewasa</span>
                        <button type="button" class="remove-passenger text-red-500 hover:text-red-700 ml-2">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="penumpang[${index}][nama_penumpang]" class="nama-penumpang w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Kursi <span class="text-red-500">*</span>
                        </label>
                        <button type="button" class="btnPilihKursi w-full px-4 py-3 border border-gray-300 rounded-lg bg-white hover:bg-blue-50 transition text-gray-700 flex items-center justify-between" ${!selectedTanggal ? 'disabled' : ''}>
                            <span class="kursiText">${!selectedTanggal ? 'Pilih Tanggal Dahulu' : 'Pilih Kursi'}</span>
                            <i class="fas fa-chair text-gray-500"></i>
                        </button>
                        <input type="hidden" name="penumpang[${index}][no_kursi]" class="no_kursi" value="" required>
                        <p class="text-xs text-red-500 mt-1" id="kursiError${index}"></p>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('passengerContainer').insertAdjacentHTML('beforeend', passengerHTML);
        updatePrice();
        updateRingkasan();
        validateForm();
    });
    
    // Hapus penumpang
    document.getElementById('passengerContainer').addEventListener('click', function(e) {
        if (e.target.closest('.remove-passenger')) {
            const formToRemove = e.target.closest('.passenger-form');
            if (formToRemove.dataset.passenger !== '1') {
                // Hapus kursi dari selectedSeats
                const kursiInput = formToRemove.querySelector('.no_kursi');
                if (kursiInput.value) {
                    selectedSeats.delete(kursiInput.value);
                }
                
                formToRemove.remove();
                passengerCount--;
                updatePrice();
                updateRingkasan();
                validateForm();
                updatePassengerIndexes();
            } else {
                alert("Penumpang pertama tidak dapat dihapus.");
            }
        }
    });
    
    // Validasi real-time untuk nama penumpang
    document.getElementById('passengerContainer').addEventListener('input', function(e) {
        if (e.target.classList.contains('nama-penumpang')) {
            validateForm();
        }
    });
    
    // Update harga awal
    updatePrice();
    updateRingkasan();
    validateForm();
});

// Fungsi untuk update index penumpang setelah penghapusan
function updatePassengerIndexes() {
    const forms = document.querySelectorAll('.passenger-form');
    forms.forEach((form, index) => {
        // Update nomor tampilan
        form.querySelector('h3').innerHTML = `<i class="fas fa-user mr-2 text-blue-600"></i>Penumpang ${index + 1}`;
        form.dataset.passenger = index + 1;
        
        // Update input names
        form.querySelectorAll('[name^="penumpang"]').forEach(input => {
            const name = input.name;
            const newName = name.replace(/\[\d+\]/, `[${index}]`);
            input.name = newName;
        });
        
        // Update error message id
        const errorSpan = form.querySelector('[id^="kursiError"]');
        if (errorSpan) {
            errorSpan.id = `kursiError${index}`;
        }
    });
}
</script>

<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');

.kursi {
    transition: all 0.2s ease;
}

.kursi:hover:not(.bg-gray-400) {
    transform: scale(1.05);
}

.sticky {
    position: -webkit-sticky;
    position: sticky;
}

.passenger-form {
    transition: all 0.3s ease;
}

.passenger-form:hover {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}
</style>
@endsection