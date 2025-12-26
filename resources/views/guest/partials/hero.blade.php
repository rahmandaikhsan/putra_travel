<div id="home"
    class="hero-section-wrapper relative overflow-hidden pt-[120px] md:pt-[130px] lg:pt-[140px] pb-40 md:pb-56">

    <!-- Background Image dengan Overlay -->
    <div class="hero-bg-image absolute inset-0">
        <!-- Background gambar travel mobil dari Unsplash -->
        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1920&q=80" alt="Travel Background"
            class="w-full h-full object-cover">
        <!-- Overlay gelap untuk keterbacaan teks -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 to-blue-800/70"></div>
    </div>

    <!-- Decorative Pattern Overlay -->
    <div class="hero-pattern-overlay absolute inset-0 opacity-10 bg-cover bg-center"
        style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' preserveAspectRatio=\'none\'><path fill=\'%23ffffff\' d=\'M0,0 L100,0 L100,50 C75,100 25,100 0,50 Z\' opacity=\'0.15\'/></svg>');">
    </div>

    <div class="container px-4 mx-auto relative z-10">
        <div class="flex flex-wrap items-center -mx-4">
            <div class="w-full px-4">
                <div class="hero-content wow fadeInUp mx-auto max-w-[780px] text-center" data-wow-delay=".2s">
                    <h1
                        class="mb-3 text-4xl font-extrabold leading-tight text-white sm:text-5xl lg:text-6xl drop-shadow-lg">
                        PT. Putra Sicincin Travel
                    </h1>
                    <p class="mx-auto mb-8 max-w-[700px] text-xl font-light text-blue-100 sm:text-2xl drop-shadow-md">
                        Layanan transportasi <strong>terpercaya</strong> dengan kemudahan pemesanan online dan
                        kenyamanan perjalanan Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-center absolute left-0 right-0 z-20 top-[65%] md:top-[85%]">
        <div class="w-full max-w-4xl mx-4">
            <div class="search-form-container bg-white rounded-t-2xl shadow-lg p-4 md:p-5 transform -translate-y-1/2">

                <div class="flex items-center gap-3 mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <span class="text-sm font-medium text-gray-600">Dari</span>
                    </div>
                    <div class="flex-1 border-t border-dashed border-gray-300"></div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-gray-600">Ke</span>
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                    </div>
                </div>

                <form method="GET" action="{{ route('guest.beranda') }}" id="searchForm">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">

                        <!-- Kota Asal (Fixed) -->
                        <div class="md:col-span-4 relative">
                            <select name="kota_asal" id="input-origin"
                                class="w-full h-11 px-3 pr-8 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-100 focus:outline-none appearance-none transition-all text-gray-700 text-sm bg-white"
                                disabled>
                                <option value="sicincin" selected>Sicincin</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>

                        <!-- Kota Tujuan (Select) -->
                        <div class="md:col-span-4 relative">
                            <select name="kota_tujuan" id="kota_tujuan"
                                class="w-full h-11 px-3 pr-8 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-100 focus:outline-none appearance-none transition-all text-gray-700 text-sm">
                                <option value="">Pilih Kota Tujuan</option>
                                @foreach($kotaTujuanList as $kota)
                                    <option value="{{ $kota }}" {{ $kotaTujuan == $kota ? 'selected' : '' }}>
                                        {{ $kota }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>

                        <!-- Swap Button -->
                        <div class="md:col-span-1 flex items-center justify-center">
                            <button type="button" id="swap-button"
                                class="w-8 h-8 bg-gray-50 hover:bg-blue-50 text-blue-600 rounded-full flex items-center justify-center transition-all hover:scale-105 active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Tanggal Keberangkatan -->
                        <div class="md:col-span-3 relative">
                            <input type="date" name="tanggal_keberangkatan" value="{{ $tanggalKeberangkatan }}"
                                class="w-full h-11 px-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-100 focus:outline-none transition-all text-gray-700 text-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-3">
                        <button type="submit"
                            class="h-11 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-lg transition-all flex items-center justify-center gap-2 shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Cari Tiket
                        </button>

                        <a href="{{ route('guest.jadwal') }}"
                            class="h-11 bg-white hover:bg-gray-50 text-gray-700 font-medium text-sm rounded-lg transition-all border border-gray-300 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            Cek Tiket
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk swap button -->

</div>

<script>
    document.getElementById('swap-button').addEventListener('click', function () {
        const kotaAsalSelect = document.getElementById('input-origin');
        const kotaTujuanSelect = document.getElementById('kota_tujuan');

        // Simpan nilai sementara
        const tempAsal = kotaAsalSelect.value;
        const tempAsalText = kotaAsalSelect.options[kotaAsalSelect.selectedIndex].text;
        const tempTujuan = kotaTujuanSelect.value;
        const tempTujuanText = kotaTujuanSelect.options[kotaTujuanSelect.selectedIndex].text;

        // Swap nilai
        if (tempTujuan !== '') {
            // Buat option untuk tujuan
            const optionTujuan = document.createElement('option');
            optionTujuan.value = tempTujuan;
            optionTujuan.text = tempTujuanText;

            // Hapus semua option di kota asal dan tambahkan yang baru
            kotaAsalSelect.innerHTML = '';
            kotaAsalSelect.add(optionTujuan);

            // Cari option tujuan berdasarkan teks dan set sebagai selected
            for (let i = 0; i < kotaTujuanSelect.options.length; i++) {
                if (kotaTujuanSelect.options[i].text === 'Sicincin') {
                    kotaTujuanSelect.selectedIndex = i;
                    break;
                }
            }

            // Aktifkan select kota asal (karena sekarang bisa berubah)
            kotaAsalSelect.disabled = false;
        }
    });

    // Submit form saat tanggal berubah
    document.querySelector('input[name="tanggal_keberangkatan"]').addEventListener('change', function () {
        document.getElementById('searchForm').submit();
    });

    // Submit form saat kota tujuan berubah
    document.getElementById('kota_tujuan').addEventListener('change', function () {
        document.getElementById('searchForm').submit();
    });

    document.getElementById('swap-button').addEventListener('click', function () {
        const originSelect = document.getElementById('input-origin');
        const destinationSelect = document.getElementById('input-destination');

        const tempValue = originSelect.value;
        originSelect.value = destinationSelect.value;
        destinationSelect.value = tempValue;

        this.classList.add('animate-pulse');
        setTimeout(() => {
            this.classList.remove('animate-pulse');
        }, 500);
    });
</script>