@extends('guest.layouts.app')
@section('title', 'PT. Putra Sicincin Travel')
@section('content')
    @include('guest.partials.hero')
    

                        <!-- ====== About Section Start -->
                        <section id="about" class="bg-gray-1 pb-8 pt-20 dark:bg-dark-2 lg:pb-[70px] lg:pt-[120px]">
                            <div class="container px-4 mx-auto">
                                <div class="wow fadeInUp" data-wow-delay=".2s">
                                    <div class="flex flex-wrap items-center -mx-4">
                                        <div class="w-full px-4 lg:w-1/2">
                                            <div class="mb-12 max-w-[540px] lg:mb-0">
                                                <h2 class="mb-5 text-3xl font-bold leading-tight text-dark sm:text-[40px] sm:leading-[1.2]">
                                                    Solusi Praktis Pemesanan Tiket Travel Mobil dengan Cepat dan Mudah.
                                                </h2>
                                                <p class="mb-10 text-base leading-relaxed text-body-color dark:text-dark-6">
                                                    Kami menyediakan layanan travel mobil yang aman, nyaman, dan tepat waktu ke berbagai tujuan. 
                                                    Dengan armada terawat dan sopir berpengalaman, perjalanan Anda akan terasa lebih tenang dan menyenangkan. 
                                                    <br /><br />
                                                    Pesan tiket travel sekarang dan nikmati kemudahan pemesanan secara online tanpa perlu repot datang ke loket.
                                                </p>
                                            
                                                  <a href="{{ route('guest.jadwal') }}"
                                                class="inline-flex items-center justify-center py-3 text-base font-medium text-center text-dark border rounded-md border-primary bg-primary px-7 hover:border-blue-dark hover:bg-blue-dark">
                                                Lihat Jadwal & Harga
                                             </a>
                                             
                                            </div>
                                        </div>
                        
                                        <div class="w-full px-4 lg:w-1/2">
                                            <div class="flex flex-wrap -mx-2 sm:-mx-4 lg:-mx-2 xl:-mx-4">
                                                <div class="w-full px-2 sm:w-1/2 sm:px-4 lg:px-2 xl:px-4">
                                                    <div
                                                        class="mb-4 sm:mb-8 sm:h-[400px] md:h-[540px] lg:h-[400px] xl:h-[500px]">
                                                        <img src="./assets/images/about/about-01.png"
                                                            alt="about image"
                                                            class="object-cover object-center w-full h-full" />
                                                    </div>
                                                </div>
                        
                                                <div class="w-full px-2 sm:w-1/2 sm:px-4 lg:px-2 xl:px-4">
                                                    <div
                                                        class="mb-4 sm:mb-8 sm:h-[220px] md:h-[346px] lg:mb-4 lg:h-[225px] xl:mb-8 xl:h-[310px]">
                                                        <img src="./assets/images/about/about-02.png"
                                                            alt="about image"
                                                            class="object-cover object-center w-full h-full" />
                                                    </div>
                        
                                                    <div
                                                        class="relative z-10 mb-4 flex items-center justify-center overflow-hidden bg-primary px-6 py-12 sm:mb-8 sm:h-[160px] sm:p-5 lg:mb-4 xl:mb-8">
                                                        <div>
                                                            <span class="block text-5xl font-extrabold **text-dark**">
                                                                09
                                                            </span>
                                                            <span class="block text-base font-semibold **text-dark**">
                                                                We have
                                                            </span>
                                                            <span
                                                                class="block text-base font-medium **text-dark** text-opacity-70">
                                                                Years of experience
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <span class="absolute top-0 left-0 -z-10">
                                                                <svg width="106" height="144" viewBox="0 0 106 144"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect opacity="0.1" x="-67" y="47.127"
                                                                        width="113.378" height="131.304"
                                                                        transform="rotate(-42.8643 -67 47.127)"
                                                                        fill="url(#paint0_linear_1416_214)" />
                                                                    <defs>
                                                                        <linearGradient id="paint0_linear_1416_214"
                                                                            x1="-10.3111" y1="47.127" x2="-10.3111"
                                                                            y2="178.431" gradientUnits="userSpaceOnUse">
                                                                            <stop stop-color="**black**" />
                                                                            <stop offset="1" stop-color="**black**"
                                                                                stop-opacity="0" />
                                                                        </linearGradient>
                                                                    </defs>
                                                                </svg>
                                                            </span>
                                                            <span class="absolute top-0 right-0 -z-10">
                                                                <svg width="130" height="97" viewBox="0 0 130 97"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect opacity="0.1" x="0.86792" y="-6.67725"
                                                                        width="155.563" height="140.614"
                                                                        transform="rotate(-42.8643 0.86792 -6.67725)"
                                                                        fill="url(#paint0_linear_1416_215)" />
                                                                    <defs>
                                                                        <linearGradient id="paint0_linear_1416_215"
                                                                            x1="78.6495" y1="-6.67725" x2="78.6495"
                                                                            y2="133.937" gradientUnits="userSpaceOnUse">
                                                                            <stop stop-color="**black**" />
                                                                            <stop offset="1" stop-color="**black**"
                                                                                stop-opacity="0" />
                                                                        </linearGradient>
                                                                    </defs>
                                                                </svg>
                                                            </span>
                                                            <span class="absolute bottom-0 right-0 -z-10">
                                                                <svg width="175" height="104" viewBox="0 0 175 104"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect opacity="0.1" x="175.011" y="108.611"
                                                                        width="101.246" height="148.179"
                                                                        transform="rotate(137.136 175.011 108.611)"
                                                                        fill="url(#paint0_linear_1416_216)" />
                                                                    <defs>
                                                                        <linearGradient id="paint0_linear_1416_216"
                                                                            x1="225.634" y1="108.611" x2="225.634"
                                                                            y2="256.79" gradientUnits="userSpaceOnUse">
                                                                            <stop stop-color="**black**" />
                                                                            <stop offset="1" stop-color="**black**"
                                                                                stop-opacity="0" />
                                                                        </linearGradient>
                                                                    </defs>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- ====== About Section End -->

                        <!-- ====== CTA Section Start -->
                        <section class="relative z-10 overflow-hidden bg-primary py-20 lg:py-[115px]">
                            <div class="container px-4 mx-auto">
                                <div class="relative overflow-hidden">
                                    <div class="flex flex-wrap items-stretch -mx-4">
                                        <div class="w-full px-4">
                                            <div class="mx-auto max-w-[570px] text-center">
                                                <h2 class="mb-2.5 text-3xl font-bold text-white md:text-[38px] md:leading-[1.44]">
                                                    <span>Siap Bepergian?</span>
                                                    <span class="text-3xl font-normal md:text-[40px]">Pesan Tiket Travel Sekarang</span>
                                                </h2>
                                                <p class="mx-auto mb-6 max-w-[515px] text-base leading-[1.5] text-white">
                                                    Nikmati perjalanan nyaman, aman, dan tepat waktu bersama layanan travel mobil terpercaya kami. 
                                                    Pilih rute, pesan tiket, dan kami akan menjemput Anda tepat waktu!
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <!-- Background pattern -->
                            <div>
                                <span class="absolute top-0 left-0 opacity-10">
                                  <svg width="500" height="300" viewBox="0 0 500 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0" y="100" width="500" height="40" fill="white" />
                                    <rect x="50" y="115" width="40" height="10" fill="#0BB489" />
                                    <rect x="150" y="115" width="40" height="10" fill="#0BB489" />
                                    <rect x="250" y="115" width="40" height="10" fill="#0BB489" />
                                    <rect x="350" y="115" width="40" height="10" fill="#0BB489" />
                                  </svg>
                                </span>
                                <span class="absolute bottom-0 right-0 opacity-10">
                                  <svg width="300" height="200" viewBox="0 0 300 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 150 Q150 50 290 150" stroke="white" stroke-width="15" stroke-linecap="round" />
                                    <circle cx="10" cy="150" r="8" fill="#0BB489" />
                                    <circle cx="290" cy="150" r="8" fill="#0BB489" />
                                  </svg>
                                </span>
                              </div>
                        </section>
                        <!-- ====== CTA Section End -->

                        <!-- ====== Pricing Section Start -->
                        <section id="pricing" class="relative z-20 overflow-hidden bg-white pb-8 pt-20 lg:pb-[50px] lg:pt-[100px]">
                            <div class="container px-4 mx-auto">
                                <div class="flex flex-wrap -mx-4">
                                    <div class="w-full px-4">
                                        <div class="mx-auto mb-[60px] max-w-[510px] text-center">
                                            <h2 class="text-4xl md:text-5xl font-bold text-blue-600 mb-4">
                                                Harga Tiket
                                            </h2>
                                            <h2 class="mb-3 text-3xl font-bold text-gray-900 sm:text-4xl md:text-[40px] md:leading-[1.2]">
                                                Paket Perjalanan Sesuai Kebutuhan Anda
                                            </h2>
                                            <p class="text-base text-gray-600">
                                                Kami menawarkan berbagai pilihan rute dan harga yang fleksibel, agar Anda dapat menikmati perjalanan tanpa khawatir soal biaya.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                        
                                <!-- Ticket Grid -->
                                <div class="flex flex-wrap justify-center -mx-4">
                                    <div class="w-full px-4 max-w-5xl">
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                                            @foreach($jadwals as $jadwal)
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
                                                                    <p class="text-xs text-gray-500">{{ $jadwal->kursi_tersedia ?? 0 }} Kursi Tersedia</p>                                                                </div>
                                                            </div>
                                                        </div>
                        
                                                        <div class="mb-3">
                                                            <div class="text-2xl font-bold text-blue-600">Rp {{ number_format($jadwal->harga?? 0, 0, 0, '.') }}</div>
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
                                                                    <div class="text-xs text-gray-500">Waktu Berangkat :</div>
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
                                                        <!-- Jika sudah login, langsung lanjut ke halaman pemesanan -->
                                                        <a href="{{ route('guest.pemesanan', $jadwal->id_jadwal) }}" 
                                                            class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200 text-sm">
                                                            Pilih Jadwal
                                                        </a>
                                                    @else
                                                        <!-- Jika belum login, tampilkan modal login -->
                                                        <button onclick="openLoginModal()" 
                                                            class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200 text-sm">
                                                            Pilih Jadwal
                                                        </button>
                                                    @endif
                                                    
                                                         
                                                    </div>
                                                </div>
                                            @endforeach
                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        
                      <!-- Modal Login -->
                    <div id="loginModal" class="hidden fixed inset-0 flex items-center justify-center z-50 pointer-events-none">
                        <div class="backdrop-blur-lg bg-white/20 border border-white/30 shadow-xl rounded-2xl w-80 p-6 relative pointer-events-auto">
                            <!-- Tombol Close -->
                        <button onclick="closeLoginModal()" class="absolute top-2 right-3 text-gray-700 hover:text-gray-900">
                            <i class="fas fa-times"></i>
                        </button>
                    
                        <!-- Judul -->
                        <h2 class="text-xl font-bold text-gray-900 mb-3 text-center drop-shadow-sm">
                            Silahkan Login Untuk Melanjutkan!
                        </h2>
                    
                        <!-- Subtext -->
                        <p class="text-sm text-gray-800 text-center mb-5">
                            Kamu perlu login sebelum memesan tiket.
                        </p>

                        </div>
                </div>
  
                        <!-- ====== Pricing Section End -->

                     <!-- ====== Contact Start ====== -->
                     <section id="contact" class="relative pt-10 pb-20 overflow-hidden contact-pattern">
                        <!-- Decorative Elements -->
                        <div class="absolute top-20 left-10 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 floating"></div>
                        <div class="absolute bottom-20 right-10 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 floating" style="animation-delay: 1s;"></div>
                
                        <div class="container mx-auto px-4 relative z-10">
                            <!-- Section Header -->
                            <div class="text-center mb-16">

                                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                                    Kontak kami
                                </h2>
                            </div>
                
                            <div class="grid lg:grid-cols-5 gap-8 items-start max-w-7xl mx-auto">
                                <!-- Left Side - Contact Info -->
                                <div class="lg:col-span-2 space-y-6">
                                    <!-- Location Card -->
                                    <div class="glass-effect rounded-2xl p-6 card-hover">
                                        <div class="flex items-start space-x-4">
                                            <div class="icon-circle flex-shrink-0">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="text-white">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Lokasi Kami</h3>
                                                <p class="text-gray-600 leading-relaxed">
                                                    Jl. Raya Sicincin No. 45<br/>
                                                    Padang Pariaman, Sumatera Barat
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                
                                    <!-- Email Card -->
                                    <div class="glass-effect rounded-2xl p-6 card-hover">
                                        <div class="flex items-start space-x-4">
                                            <div class="icon-circle flex-shrink-0">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="text-white">
                                                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" fill="currentColor"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Email Kami</h3>
                                                <a href="mailto:info@putrasicincintravel.com" class="text-primary hover:text-blue-dark block mb-1">
                                                    info@putrasicincintravel.com
                                                </a>
                                                <a href="mailto:cs@putrasicincintravel.com" class="text-primary hover:text-blue-dark block">
                                                    cs@putrasicincintravel.com
                                                </a>                                                
                                            </div>
                                        </div>
                                    </div>
                
                                    <!-- Phone Card -->
                                    <div class="glass-effect rounded-2xl p-6 card-hover">
                                        <div class="flex items-start space-x-4">
                                            <div class="icon-circle flex-shrink-0">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="text-white">
                                                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" fill="currentColor"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900 mb-2">Telepon</h3>
                                                <p class="text-blue-600 font-medium">+62 812-3456-7890</p>
                                                <p class="text-gray-500 text-sm mt-1">Senin - Sabtu, 08:00 - 17:00 WIB</p>
                                            </div>
                                        </div>
                                    </div>
                
                                    <!-- Social Media -->
                                    <div class="glass-effect rounded-2xl p-6">
                                        <h3 class="text-lg font-bold text-gray-900 mb-4">Ikuti Kami</h3>
                                        <div class="flex space-x-3">
                                            <a href="#" class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg flex items-center justify-center text-white hover:shadow-lg transition">
                                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                                </svg>
                                            </a>
                                            <a href="#" class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg flex items-center justify-center text-white hover:shadow-lg transition">
                                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                                </svg>
                                            </a>
                                            <a href="#" class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-700 rounded-lg flex items-center justify-center text-white hover:shadow-lg transition">
                                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                
                                <!-- Right Side - Contact Form -->
                                <div class="lg:col-span-3">
                                    <div class="glass-effect rounded-3xl p-8 md:p-10 shadow-xl">
                                        <h3 class="text-3xl font-bold text-gray-900 mb-2">
                                            Kirim Pesan
                                        </h3>
                                        <p class="text-gray-600 mb-8">Isi form di bawah dan kami akan segera menghubungi Anda</p>
                                        
                                        <form class="space-y-6">
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                    Nama Lengkap <span class="text-red-500">*</span>
                                                </label>
                                                <input 
                                                    type="text" 
                                                    placeholder="Masukkan nama lengkap Anda"
                                                    class="input-modern w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition"
                                                />
                                            </div>
                
                                            <div class="grid md:grid-cols-2 gap-6">
                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                        Email <span class="text-red-500">*</span>
                                                    </label>
                                                    <input 
                                                        type="email" 
                                                        placeholder="nama@email.com"
                                                        class="input-modern w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                        Nomor HP <span class="text-red-500">*</span>
                                                    </label>
                                                    <input 
                                                        type="tel" 
                                                        placeholder="+62 812-xxxx-xxxx"
                                                        class="input-modern w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition"
                                                    />
                                                </div>
                                            </div>
            
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                    Pesan Anda <span class="text-red-500">*</span>
                                                </label>
                                                <textarea 
                                                    rows="5" 
                                                    placeholder="Ceritakan kebutuhan perjalanan Anda..."
                                                    class="input-modern w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition resize-none"
                                                ></textarea>
                                            </div>
                
                                            <button 
                                                type="submit"
                                                class="btn-gradient w-full py-4 text-white font-semibold rounded-xl shadow-lg flex items-center justify-center space-x-2"
                                            >
                                                <span>Kirim Pesan Sekarang</span>
                                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
<!-- ====== Contact End ====== -->     
  
    @endsection
    <script>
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
        </script>