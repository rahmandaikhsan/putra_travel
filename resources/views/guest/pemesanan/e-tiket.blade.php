@extends('guest.layouts.app')
@section('title', 'E-Tiket')
@section('content')

    <div class="container mx-auto px-4 py-6 max-w-4xl mt-20">
        <!-- Watermark for Print -->
        <div class="print-watermark">PT. PUTRA SICINCIN TRAVEL</div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <nav class="flex items-center text-sm text-gray-500 mb-6 no-print" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('guest.beranda') }}" class="inline-flex items-center text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </li>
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
                        <a href="{{ route('guest.pembayaran', $pemesanan->jadwal->id_jadwal) }}"
                            class="text-blue-600 font-medium">
                            Pembayaran
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-700 font-medium">E-Tiket</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Progress Steps -->
        <div class="mb-6 no-print">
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
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="ml-1 text-sm font-medium">Pembayaran</span>
                    </div>
                    <div class="w-12 h-1 bg-blue-600 mx-1"></div>
                    <div class="flex items-center text-blue-600">
                        <div class="rounded-full h-8 w-8 flex items-center justify-center bg-blue-600 text-white text-sm">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="ml-1 text-sm font-medium">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Header -->
        <!-- Status Header -->
        <div id="success-message"
            class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-t-2xl p-6 mb-4 no-print">
            <div class="text-center">
                <i class="fas fa-check-circle text-6xl mb-3"></i>
                <h2 class="text-2xl font-bold mb-2">E-Tiket Berhasil Dibuat!</h2>
                <p class="text-green-100">
                    @if($pemesanan->pembayaran->status_pembayaran == 'dikonfirmasi')
                        Pembayaran Anda telah diverifikasi
                    @else
                        Menunggu verifikasi pembayaran oleh admin
                    @endif
                </p>
            </div>
        </div>

        <!-- E-Tiket Card -->
        <div class="bg-white rounded-b-2xl shadow-lg overflow-hidden">
            <!-- Print Only Header -->
            <div class="print-header">
                <div class="text-center border-b-2 border-gray-300 pb-4 mb-4">
                    <h1 class="text-2xl font-bold text-gray-800">PT. PUTRA SICINCIN TRAVEL</h1>
                    <p class="text-sm text-gray-600">Jl. Raya Sicincin No. 123, Padang Pariaman</p>
                    <p class="text-sm text-gray-600">Telp: 0812-3456-7890 | Email: support@travel.com</p>
                </div>
                <div class="text-center mb-4">
                    <h2 class="text-xl font-bold text-blue-600">E-TIKET PERJALANAN</h2>
                    <p class="text-sm text-gray-600">Kode Booking: <strong>{{ $pemesanan->kode_booking }}</strong></p>
                </div>
            </div>

            <!-- Barcode/QR Code Section -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white text-center screen-only">
                <div class="bg-white p-4 rounded-lg inline-block mb-3">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($pemesanan->pembayaran->kode_pembayaran ?? 'TEST123') }}"
                        alt="QR Code" class="w-32 h-32 mx-auto">
                </div>
                <p class="text-lg font-bold">{{ $pemesanan->kode_booking }}</p>
                <p class="text-blue-100 text-sm">Tunjukkan QR Code ini saat check-in</p>
            </div>

            <!-- QR Code for Print -->
            <div class="print-qr">
                <div class="text-center mb-4">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($pemesanan->pembayaran->kode_pembayaran ?? 'TEST123') }}"
                        alt="QR Code" class="mx-auto" style="width: 100px; height: 100px;">
                    <p class="text-xs text-gray-600 mt-2">Scan QR Code untuk verifikasi</p>
                </div>
            </div>

            <div class="p-6">
                <!-- Ticket Info -->
                <div class="border-2 border-gray-300 rounded-xl p-4 mb-4">
                    <h3 class="font-bold text-gray-800 mb-3 text-center">INFORMASI PERJALANAN</h3>
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex-1">
                            <p class="text-gray-500 text-xs mb-1">Dari</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $pemesanan->jadwal->rute->kota_asal }}</p>
                            <p class="text-blue-600 font-semibold mt-1">
                                {{ \Carbon\Carbon::parse($pemesanan->jadwal->jam_berangkat)->format('H:i') }} WIB
                            </p>
                        </div>

                        <div class="px-4">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-car text-blue-600 text-2xl mb-1"></i>
                                <div class="w-16 h-1 bg-gray-300"></div>
                            </div>
                        </div>

                        <div class="flex-1 text-right">
                            <p class="text-gray-500 text-xs mb-1">Ke</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $pemesanan->jadwal->rute->kota_tujuan }}</p>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-3">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500 mb-1">Tanggal Keberangkatan</p>
                                <p class="font-semibold text-gray-800">
                                    {{ \Carbon\Carbon::parse($pemesanan->tanggal_keberangkatan)->translatedFormat('d F Y') }}

                                </p>
                            </div>
                            <div>
                                <p class="text-gray-500 mb-1">Jumlah Penumpang</p>
                                <p class="font-semibold text-gray-800">{{ $pemesanan->total_penumpang }} Orang</p>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Passenger Info -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-user text-blue-600 mr-2"></i> Data Penumpang
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Nama</span>
                            <span class="font-semibold text-gray-800">{{ $pemesanan->nama_pemesan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Email</span>
                            <span class="font-semibold text-gray-800">{{ $pemesanan->email_pemesan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">No. Telepon</span>
                            <span class="font-semibold text-gray-800">{{ $pemesanan->no_telp }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="bg-blue-50 rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-600 text-sm">Total Pembayaran</p>
                            <p class="text-2xl font-bold text-blue-600">
                                Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                                                    @if($pemesanan->pembayaran->status_pembayaran == 'dikonfirmasi') 
                                                                                        bg-green-600 text-white
                                                                                    @elseif($pemesanan->pembayaran->status_pembayaran == 'kadaluarsa')
                                                                                        bg-red-600 text-white
                                                                                    @else 
                                                                                        bg-yellow-600 text-white
                                                                                    @endif">
                                @if($pemesanan->pembayaran->status_pembayaran == 'dikonfirmasi')
                                    <i class="fas fa-check-circle mr-1"></i> Terverifikasi
                                @elseif($pemesanan->pembayaran->status_pembayaran == 'kadaluarsa')
                                    <i class="fas fa-times-circle mr-1"></i> Kadaluarsa
                                @else
                                    <i class="fas fa-clock mr-1"></i> Menunggu Verifikasi
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <h4 class="font-bold text-gray-800 mb-2 flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i> Informasi Penting
                    </h4>
                    <ul class="text-xs text-gray-700 space-y-1 list-disc list-inside">
                        <li>Tunjukkan e-tiket ini saat check-in</li>
                        <li>Datang 15 menit sebelum waktu keberangkatan</li>
                        <li>Bawa identitas diri yang sah (KTP/SIM/Paspor)</li>
                        <li>Hubungi customer service jika ada pertanyaan</li>
                        @if($pemesanan->pembayaran->status_pembayaran != 'dikonfirmasi')
                            <li class="text-yellow-700 font-semibold">Pembayaran masih dalam proses verifikasi</li>
                        @endif
                    </ul>
                </div>


                <!-- Print Footer -->
                <div class="print-footer">
                    <div class="border-t-2 border-gray-300 pt-3 mt-4">
                        <p class="text-xs text-gray-600 text-center">
                            Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB
                        </p>
                        <p class="text-xs text-gray-600 text-center mt-1">
                            Tiket ini adalah bukti sah pemesanan. Simpan dengan baik.
                        </p>
                        <p class="text-xs text-gray-600 text-center mt-2 font-semibold">
                            Terima kasih telah menggunakan jasa PT. Putra Sicincin Travel
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-center gap-3 no-print">
                    <a href="{{ route('pemesanan.cetak', $pemesanan->id_pemesanan) }}" target="_blank"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition flex items-center justify-center">
                        <i class="fas fa-print mr-2"></i> Cetak Tiket
                    </a>

                    <a href="{{ route('pemesanan.faktur', $pemesanan->id_pemesanan) }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i> Lihat Faktur
                    </a>
                </div>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="mt-6 text-center text-sm text-gray-600 no-print">
            <p>Butuh bantuan? Hubungi kami di:</p>
            <p class="font-semibold text-blue-600">
                <i class="fas fa-phone mr-1"></i> 0812-3456-7890 |
                <i class="fas fa-envelope mr-1"></i> putrasicincin@travel.com
            </p>
        </div>
    </div>

    <script>
        function downloadTicket() {
            window.print();
        }
    </script>

    <style>
        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');

        /* Hide print-only elements on screen */
        .print-header,
        .print-qr,
        .print-footer {
            display: none;
        }

        /* Show screen-only elements */
        .screen-only {
            display: block;
        }

        /* Watermark for print */
        .print-watermark {
            display: none;
        }

        @media print {

            /* Watermark styling */
            .print-watermark {
                display: block !important;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-45deg);
                font-size: 80pt;
                font-weight: bold;
                color: rgba(0, 0, 0, 0.05);
                white-space: nowrap;
                z-index: 0;
                pointer-events: none;
                letter-spacing: 10px;
            }

            /* Hide everything first */
            body * {
                visibility: hidden;
            }

            /* Reset body */
            body {
                margin: 0;
                padding: 0;
                position: relative;
            }

            /* Show only container */
            .container,
            .container * {
                visibility: visible;
                position: relative;
                z-index: 1;
            }

            /* Position container */
            .container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 210mm;
                /* A4 width */
                margin: 0 auto;
                padding: 10mm;
            }

            /* Hide elements not needed in print */
            .no-print,
            .screen-only,
            button,
            nav {
                display: none !important;
                visibility: hidden !important;
            }

            /* Show print-only elements */
            .print-header,
            .print-qr,
            .print-footer {
                display: block !important;
                visibility: visible !important;
            }

            /* Remove shadows and rounded corners for print */
            .shadow-lg {
                box-shadow: none !important;
            }

            .rounded-b-2xl,
            .rounded-t-2xl,
            .rounded-xl,
            .rounded-lg {
                border-radius: 0 !important;
            }

            /* Adjust colors for print */
            .bg-gradient-to-r {
                background: #fff !important;
                color: #000 !important;
            }

            .bg-gray-50,
            .bg-blue-50,
            .bg-yellow-50 {
                background: #f9f9f9 !important;
            }

            /* Add border to ticket */
            .bg-white {
                border: 2px solid #000 !important;
            }

            /* Ensure good page breaks */
            .container {
                page-break-inside: avoid;
            }

            /* Optimize font sizes for print */
            body {
                font-size: 12pt;
            }

            h1 {
                font-size: 18pt;
            }

            h2 {
                font-size: 16pt;
            }

            h3 {
                font-size: 14pt;
            }

            /* Better spacing for print */
            .p-6 {
                padding: 15mm !important;
            }

            .mb-4 {
                margin-bottom: 5mm !important;
            }

            /* Remove background colors that waste ink */
            .bg-blue-600,
            .bg-green-600,
            .bg-yellow-600 {
                background: #fff !important;
                color: #000 !important;
                border: 1px solid #000 !important;
            }
        }

        /* Ensure clean print layout */
        @page {
            size: A4;
            margin: 10mm;
        }
    </style>

@endsection