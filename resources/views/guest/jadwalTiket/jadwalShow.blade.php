@extends('guest.layouts.app')
@section('title', 'Cek Jadwal - PT. Putra Sicincin Travel')
@section('content')

    <div class="min-h-screen bg-white py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="text-sm mb-5 mt-15" aria-label="Breadcrumb">
                <ol class="list-none p-0 inline-flex">
                    <li class="flex items-center">
                        <a href="{{ url('/') }}"
                            class="flex items-center text-dark hover:text-blue-800 font-medium transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-5 h-5 mr-1 text-blue-800">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75V19.5A1.5 1.5 0 006 21h12a1.5 1.5 0 001.5-1.5V9.75" />
                            </svg>
                            Beranda
                        </a>
                        <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </li>
                    <li class="flex items-center text-blue-700 font-semibold">
                        Cek Jadwal
                    </li>
                </ol>
            </nav>


            <!-- Main Content: Filter + Tickets -->
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Left Sidebar - Filter -->
                <form method="GET" action="{{ route('guest.jadwal') }}" id="filterForm">
                    <div class="w-full lg:w-80 flex-shrink-0 self-start">
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                                Filter Pencarian
                            </h2>

                            <!-- Tanggal Keberangkatan -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Keberangkatan</label>
                                <input type="date" name="tanggal" 
                                       value="{{ request('tanggal', now()->format('Y-m-d')) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                       onchange="document.getElementById('filterForm').submit()">
                            </div>

                           

                            <!-- Rute Filter -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Rute Perjalanan</label>
                                <div class="space-y-3">
                                    <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kota Tujuan</label>
                                        <select name="dari" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" disabled>
                                            <option value="Sicincin" selected>Sicincin</option>
                                        </select>
                                    </div>
                                     <!-- Kota Tujuan -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kota Tujuan</label>
                                <select name="kota_tujuan" 
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                        onchange="document.getElementById('filterForm').submit()">
                                    <option value="">Semua Kota</option>
                                    @foreach($kotaTujuanList as $kota)
                                        <option value="{{ $kota }}" {{ request('kota_tujuan') == $kota ? 'selected' : '' }}>
                                            {{ $kota }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                                </div>
                            </div>

                            <!-- Harga -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Kisaran Harga</label>
                                <div class="space-y-2">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="harga[]" value="0-50000" 
                                               {{ is_array(request('harga')) && in_array('0-50000', request('harga')) ? 'checked' : '' }} 
                                               class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                                               onchange="document.getElementById('filterForm').submit()">
                                        <span class="ml-2 text-sm text-gray-700">Rp 0 - Rp 50.000</span>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="harga[]" value="50000-100000" 
                                               {{ is_array(request('harga')) && in_array('50000-100000', request('harga')) ? 'checked' : '' }} 
                                               class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                                               onchange="document.getElementById('filterForm').submit()">
                                        <span class="ml-2 text-sm text-gray-700">Rp 50.000 - Rp 100.000</span>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="harga[]" value="100000+" 
                                               {{ is_array(request('harga')) && in_array('100000+', request('harga')) ? 'checked' : '' }} 
                                               class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                                               onchange="document.getElementById('filterForm').submit()">
                                        <span class="ml-2 text-sm text-gray-700">Rp 100.000+</span>
                                    </label>
                                </div>
                            </div>

                           

                            <!-- Hidden input untuk sort -->
                            <input type="hidden" name="sort" value="{{ request('sort') }}" id="sortInput">

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200">
                                Terapkan Filter
                            </button>
                            <a href="{{ route('guest.jadwal') }}" class="w-full block mt-2 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-lg transition duration-200">
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Right Content - Tickets Grid -->
                <div class="flex-1">
                    <!-- Sort & Result Info -->
                    <div class="bg-white rounded-lg shadow-sm p-4 mb-4 flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Ditemukan <span class="font-bold text-gray-900">{{ $jadwals->count() }} jadwal</span> tersedia
                            @if(request('kota_tujuan'))
                                untuk kota <span class="font-bold text-blue-600">{{ request('kota_tujuan') }}</span>
                            @endif
                        </div>
                        <div class="flex items-center space-x-2">
                            <label class="text-sm text-gray-600">Urutkan:</label>
                            <select class="px-3 py-1.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                    onchange="updateSort(this.value)">
                                <option value="cepat" {{ request('sort') == 'cepat' ? 'selected' : '' }}>Keberangkatan Tercepat</option>
                                <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                                <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                                <option value="durasi" {{ request('sort') == 'durasi' ? 'selected' : '' }}>Durasi Tersingkat</option>
                            </select>
                        </div>
                    </div>

                    <!-- Jadwal Tiket -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @forelse($jadwals as $jadwal)
                            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                                <div class="p-5">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex items-center space-x-2">
                                            <div class="bg-blue-100 rounded-lg p-2">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-base text-gray-800">{{ $jadwal->rute->kota_tujuan ?? 'Tujuan' }}</h3>
                                                <p class="text-xs text-gray-500">{{ $jadwal->kursi_tersedia ?? 0 }} Kursi Tersedia</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="text-2xl font-bold text-blue-600">Rp {{ number_format($jadwal->harga ?? 0, 0, 0, '.') }}</div>
                                        <div class="text-xs text-gray-500">per orang</div>
                                    </div>

                                    <!-- RUTE & WAKTU BERANGKAT -->
                                    <div class="mb-3 bg-gray-50 rounded-lg p-3">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex-1">
                                                <div class="text-xs text-gray-500 mb-1">Dari</div>
                                                <div class="font-bold text-gray-800">{{ $jadwal->rute->kota_asal ?? 'Asal' }}</div>
                                            </div>
                                            <div class="px-3">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1 text-right">
                                                <div class="text-xs text-gray-500 mb-1">Ke</div>
                                                <div class="font-bold text-gray-800">{{ $jadwal->rute->kota_tujuan ?? 'Tujuan' }}</div>
                                            </div>
                                        </div>
                                        <div class="pt-2 border-t border-gray-200">
                                            <div class="flex items-center justify-between">
                                                <div class="text-xs text-gray-500">Waktu Berangkat:</div>
                                                <div class="text-xl font-bold text-blue-600">
                                                    {{ \Carbon\Carbon::parse($jadwal->jam_berangkat)->format('H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap gap-1 mb-3">
                                        <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                                            {{ $jadwal->kursi_tersedia }} Kursi
                                        </span>
                                        @if($jadwal->mobil->ac ?? false)
                                            <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">AC</span>
                                        @endif
                                        @if($jadwal->mobil->bagasi ?? false)
                                            <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">Bagasi</span>
                                        @endif
                                        @if($jadwal->rute->estimasi ?? false)
                                            <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                                {{ $jadwal->rute->estimasi }}
                                            </span>
                                        @endif
                                    </div>

                                    @if(Auth::check())
                                        <a href="{{ route('guest.pemesanan', $jadwal->id_jadwal) }}" 
                                           class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200 text-sm">
                                            Pilih Jadwal
                                        </a>
                                    @else
                                        <button onclick="openLoginModal()" 
                                                class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200 text-sm">
                                            Pilih Jadwal
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-10">
                                <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <h3 class="mt-4 text-lg font-medium text-gray-900">Tidak ada jadwal tersedia</h3>
                                <p class="mt-2 text-gray-500">
                                    @if(request()->anyFilled(['kota_tujuan', 'ke', 'harga', 'mobil']))
                                        Coba ubah filter pencarian Anda atau pilih tanggal lain
                                    @else
                                        Tidak ada jadwal perjalanan untuk saat ini
                                    @endif
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination jika diperlukan -->
                    @if($jadwals->hasPages())
                        <div class="mt-6">
                            {{ $jadwals->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Section -->
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-md text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tepat Waktu</h3>
                    <p class="text-gray-600 text-sm">Armada selalu berangkat sesuai jadwal yang telah ditentukan</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-md text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Aman & Nyaman</h3>
                    <p class="text-gray-600 text-sm">Armada terawat dengan driver berpengalaman dan berlisensi</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-md text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Harga Terjangkau</h3>
                    <p class="text-gray-600 text-sm">Tarif kompetitif dengan pelayanan terbaik untuk perjalanan Anda</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="hidden fixed inset-0 flex items-center justify-center z-50 pointer-events-none">
        <div class="backdrop-blur-lg bg-white/20 border border-white/30 shadow-xl rounded-2xl w-80 p-6 relative pointer-events-auto">
            <button onclick="closeLoginModal()" class="absolute top-2 right-3 text-gray-700 hover:text-gray-900">
                <i class="fas fa-times"></i>
            </button>
            <h2 class="text-xl font-bold text-gray-900 mb-3 text-center drop-shadow-sm">
                Silahkan Login Untuk Melanjutkan!
            </h2>
            <p class="text-sm text-gray-800 text-center mb-5">
                Kamu perlu login sebelum memesan tiket.
            </p>
            <div class="flex justify-center">
                <a href="{{ route('login') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Login Sekarang
                </a>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function updateSort(value) {
            document.getElementById('sortInput').value = value;
            document.getElementById('filterForm').submit();
        }

        function openLoginModal() {
            document.getElementById('loginModal').classList.remove('hidden');
        }

        function closeLoginModal() {
            document.getElementById('loginModal').classList.add('hidden');
        }

        // Tutup modal jika klik area luar
        window.addEventListener('click', function(e) {
            const modal = document.getElementById('loginModal');
            if (e.target === modal) {
                closeLoginModal();
            }
        });

        // Auto submit form saat filter berubah
        document.addEventListener('DOMContentLoaded', function() {
            // Semua checkbox akan auto submit
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.removeAttribute('onchange');
                checkbox.addEventListener('change', function() {
                    document.getElementById('filterForm').submit();
                });
            });
        });
    </script>
@endsection