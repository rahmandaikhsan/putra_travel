@extends('guest.layouts.app')
@section('title', 'Pemesanan Tiket')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50 flex items-center justify-center px-4 py-12 mt-15">
    <div class="max-w-md w-full">
        <!-- Success Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center transform transition-all duration-500 hover:scale-105">
            <!-- Success Icon -->
            <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6 animate-bounce">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-800 mb-3">
                Pemesanan Berhasil!
            </h1>

            <!-- Subtitle -->
            <p class="text-gray-600 mb-6">
                Terima kasih telah melakukan pemesanan tiket
            </p>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start space-x-3">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <div class="text-left">
                        <p class="text-sm font-semibold text-blue-900">Cek Email Anda</p>
                        <p class="text-sm text-blue-700">Detail pemesanan dan e-ticket telah dikirim ke email Anda</p>
                    </div>
                </div>
            </div>

            <!-- Information List -->
            <div class="space-y-3 mb-8 text-left">
                <div class="flex items-center space-x-3 text-gray-700">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-green-600 font-semibold text-sm">1</span>
                    </div>
                    <p class="text-sm">Simpan e-ticket yang dikirim via email</p>
                </div>
                <div class="flex items-center space-x-3 text-gray-700">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-green-600 font-semibold text-sm">2</span>
                    </div>
                    <p class="text-sm">Tunjukkan e-ticket saat check-in</p>
                </div>
                <div class="flex items-center space-x-3 text-gray-700">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-green-600 font-semibold text-sm">3</span>
                    </div>
                    <p class="text-sm">Datang 30 menit sebelum keberangkatan</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ url('/') }}" 
                   class="block w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 shadow-md hover:shadow-lg">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('pemesanan.etiket', $pemesanan->id_pemesanan) }}"
   class="block w-full bg-white border-2 border-gray-300 hover:border-blue-600 text-gray-700 hover:text-blue-600 font-semibold py-3 px-6 rounded-lg transition duration-300">
    Lihat Tiket Saya
</a>

            </div>
        </div>

        <!-- Additional Help -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Butuh bantuan? 
                <a href="{{ url('/contact') }}" class="text-blue-600 hover:text-blue-700 font-semibold underline">
                    Hubungi Kami
                </a>
            </p>
        </div>
    </div>
</div>

<!-- Confetti Animation (Optional) -->
<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .bg-white {
        animation: fadeIn 0.6s ease-out;
    }
</style>
@endsection