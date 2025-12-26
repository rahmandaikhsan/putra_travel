<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tiket - {{ $pemesanan->kode_pemesanan }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Watermark Background */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            font-weight: 900;
            color: rgba(59, 130, 246, 0.03);
            white-space: nowrap;
            z-index: 0;
            pointer-events: none;
            letter-spacing: 15px;
        }

        .ticket-container {
            position: relative;
            z-index: 1;
        }

        /* Dotted Border Style */
        .dotted-border {
            border: 2px dashed #e5e7eb;
            border-radius: 16px;
        }

        /* Perforated Line Effect */
        .perforation {
            position: relative;
            margin: 20px 0;
        }

        .perforation::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background-image: linear-gradient(to right, #d1d5db 50%, transparent 50%);
            background-size: 20px 2px;
            transform: translateY(-50%);
        }

        .perforation-circles {
            position: absolute;
            top: 50%;
            left: -10px;
            right: -10px;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
        }

        .perforation-circle {
            width: 20px;
            height: 20px;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 50%;
        }

        /* Print Styles */
        @media print {
            .no-print {
                display: none !important;
            }

            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .ticket-container {
                page-break-inside: avoid;
            }

            .bg-gradient-to-br {
                background: linear-gradient(to bottom right, #3b82f6, #1d4ed8) !important;
            }

            .shadow-2xl {
                box-shadow: none;
            }
        }

        /* QR Code Animation */
        .qr-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .8;
            }
        }

        /* Ticket Pattern Background */
        .pattern-bg {
            background-color: #f9fafb;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(59, 130, 246, 0.02) 10px, rgba(59, 130, 246, 0.02) 20px);
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <!-- Watermark -->
    <div class="watermark">PT. PUTRA SICINCIN TRAVEL</div>

    <!-- Main Ticket Container -->
    <div class="ticket-container max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- Header with Logo -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-800 px-8 py-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-black tracking-tight">PT. PUTRA SICINCIN TRAVEL</h1>
                    <p class="text-blue-100 text-sm mt-1">Jl. Raya Sicincin No. 123, Padang Pariaman</p>
                    <p class="text-blue-100 text-xs mt-0.5">
                        <i class="fas fa-phone mr-1"></i> 0812-3456-7890 | 
                        <i class="fas fa-envelope mr-1"></i> support@travel.com
                    </p>
                </div>
                <div class="text-right">
                    <div class="bg-white text-blue-600 px-4 py-2 rounded-lg">
                        <i class="fas fa-ticket-alt text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Code Banner -->
        <div class="bg-blue-50 border-b-2 border-blue-200 px-8 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 uppercase tracking-wider font-semibold mb-1">Kode Booking</p>
                    <p class="text-2xl font-black text-blue-600">{{ $pemesanan->kode_pemesanan }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-600 uppercase tracking-wider font-semibold mb-1">E-Tiket</p>
                    <p class="text-sm font-bold text-gray-800">
                        {{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="px-8 py-6 pattern-bg">
            
            <!-- QR Code Section -->
            <div class="flex justify-center mb-6">
                <div class="bg-white p-4 rounded-xl shadow-lg border-2 border-blue-100">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($pemesanan->kode_pemesanan) }}" 
                         alt="QR Code" 
                         class="w-40 h-40 qr-pulse">
                    <p class="text-center text-xs text-gray-600 mt-2 font-semibold">Scan untuk verifikasi</p>
                </div>
            </div>

            <!-- Route Information -->
            <div class="bg-white rounded-xl shadow-md border-2 border-gray-200 p-6 mb-6">
                <h2 class="text-center text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">
                    Informasi Perjalanan
                </h2>
                
                <div class="flex items-center justify-between mb-6">
                    <!-- Origin -->
                    <div class="text-center flex-1">
                        <p class="text-xs text-gray-500 mb-2 uppercase tracking-wide">Dari</p>
                        <p class="text-3xl font-black text-gray-900">{{ $pemesanan->jadwal->rute->kota_asal }}</p>
                        <div class="mt-3 bg-blue-50 rounded-lg px-3 py-2 inline-block">
                            <p class="text-blue-700 font-bold text-lg">
                                <i class="far fa-clock mr-1"></i>
                                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal_berangkat . ' ' . $pemesanan->jadwal->jam_berangkat)->format('H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    <!-- Arrow with Duration -->
                    <div class="px-6 flex-shrink-0">
                        <div class="relative">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                                <div class="flex-1 border-t-2 border-dashed border-blue-300 w-24"></div>
                                <i class="fas fa-car text-blue-600 text-2xl mx-2"></i>
                                <div class="flex-1 border-t-2 border-dashed border-blue-300 w-24"></div>
                                <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Destination -->
                    <div class="text-center flex-1">
                        <p class="text-xs text-gray-500 mb-2 uppercase tracking-wide">Ke</p>
                        <p class="text-3xl font-black text-gray-900">{{ $pemesanan->jadwal->rute->kota_tujuan }}</p>
                    </div>
                </div>

                <!-- Trip Details Grid -->
                <div class="border-t-2 border-gray-200 pt-4 mt-4">
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center bg-gray-50 rounded-lg p-3">
                            <i class="far fa-calendar-alt text-blue-600 text-xl mb-2"></i>
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Tanggal</p>
                            <p class="font-bold text-gray-900">
                                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal_berangkat)->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        <div class="text-center bg-gray-50 rounded-lg p-3">
                            <i class="fas fa-chair text-blue-600 text-xl mb-2"></i>
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Kursi</p>
                            <p class="font-bold text-gray-900">
                                {{ $pemesanan->penumpang->pluck('kursi.nomor_kursi')->join(', ') }}
                            </p>
                        </div>
                        <div class="text-center bg-gray-50 rounded-lg p-3">
                            <i class="fas fa-users text-blue-600 text-xl mb-2"></i>
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Penumpang</p>
                            <p class="font-bold text-gray-900">{{ $pemesanan->total_penumpang }} Orang</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Perforation Line -->
            <div class="perforation">
                <div class="perforation-circles">
                    <div class="perforation-circle"></div>
                    <div class="perforation-circle"></div>
                </div>
            </div>

            <!-- Passenger Details -->
            <div class="bg-white rounded-xl shadow-md border-2 border-gray-200 p-6 mb-6">
                <h3 class="font-bold text-gray-900 text-lg mb-4 flex items-center">
                    <i class="fas fa-user-circle text-blue-600 text-xl mr-2"></i>
                    Data Pemesan
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Nama Lengkap</p>
                        <p class="font-bold text-gray-900">{{ $pemesanan->nama_pemesan }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Email</p>
                        <p class="font-semibold text-gray-900">{{ $pemesanan->email_pemesan }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 col-span-2">
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">No. Telepon</p>
                        <p class="font-bold text-gray-900">{{ $pemesanan->no_telp }}</p>
                    </div>
                </div>
            </div>

            <!-- Passenger List -->
            <div class="bg-white rounded-xl shadow-md border-2 border-gray-200 p-6 mb-6">
                <h3 class="font-bold text-gray-900 text-lg mb-4 flex items-center">
                    <i class="fas fa-users text-blue-600 text-xl mr-2"></i>
                    Daftar Penumpang
                </h3>
                <div class="space-y-3">
                    @foreach($pemesanan->penumpang as $index => $penumpang)
                    <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3 border border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">{{ $penumpang->nama_penumpang }}</p>
                                <p class="text-xs text-gray-500">{{ $penumpang->jenis_kelamin }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Kursi</p>
                            <p class="font-bold text-blue-600 text-lg">{{ $penumpang->kursi->nomor_kursi }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Info -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl shadow-md p-6 text-white mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm uppercase tracking-wide mb-1">Total Pembayaran</p>
                        <p class="text-4xl font-black">
                            Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-4 py-2 rounded-full text-sm font-bold
                            @if($pemesanan->pembayaran->status_pembayaran == 'lunas') 
                                bg-green-400 text-green-900
                            @else 
                                bg-yellow-400 text-yellow-900
                            @endif">
                            @if($pemesanan->pembayaran->status_pembayaran == 'lunas')
                                <i class="fas fa-check-circle mr-1"></i> LUNAS
                            @else
                                <i class="fas fa-clock mr-1"></i> MENUNGGU
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Important Notes -->
            <div class="bg-yellow-50 border-2 border-yellow-300 rounded-xl p-5 mb-6">
                <h4 class="font-bold text-gray-900 mb-3 flex items-center text-lg">
                    <i class="fas fa-exclamation-circle text-yellow-600 text-xl mr-2"></i>
                    Informasi Penting
                </h4>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                        <span>Tunjukkan e-tiket ini saat check-in</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                        <span>Datang <strong>15 menit</strong> sebelum waktu keberangkatan</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                        <span>Bawa identitas diri yang sah (KTP/SIM/Paspor)</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                        <span>Tiket tidak dapat dikembalikan atau dialihkan</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Footer -->
        <div class="bg-gray-100 px-8 py-5 border-t-2 border-gray-300">
            <p class="text-center text-xs text-gray-600 mb-2">
                <i class="far fa-clock mr-1"></i>
                Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
            </p>
            <p class="text-center text-xs text-gray-600">
                Tiket ini adalah bukti sah pemesanan. Simpan dengan baik.
            </p>
            <p class="text-center text-sm font-bold text-gray-800 mt-3">
                Terima kasih telah menggunakan jasa PT. Putra Sicincin Travel
            </p>
        </div>
    </div>

    <!-- Print Button -->
    <div class="no-print text-center mt-8 space-x-4">
        <button onclick="window.print()" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform hover:scale-105">
            <i class="fas fa-print mr-2"></i> Cetak Tiket
        </button>
        <button onclick="window.close()" 
                class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform hover:scale-105">
            <i class="fas fa-times mr-2"></i> Tutup
        </button>
    </div>

    <!-- Contact Support -->
    <div class="no-print text-center mt-6">
        <p class="text-sm text-gray-600 mb-2">Butuh bantuan?</p>
        <p class="text-sm font-semibold text-blue-600">
            <i class="fas fa-phone mr-1"></i> 0812-3456-7890 | 
            <i class="fas fa-envelope mr-1"></i> support@travel.com
        </p>
    </div>

</body>
</html>