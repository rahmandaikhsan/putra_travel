<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Pembayaran - {{ $pembayaran->kode_pembayaran }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 18px;
            color: #666;
        }

        .company-info {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
            font-size: 11px;
        }

        .info-box {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }

        .info-row {
            display: flex;
            margin-bottom: 8px;
        }

        .info-label {
            width: 180px;
            font-weight: bold;
            color: #555;
        }

        .info-value {
            flex: 1;
            color: #333;
        }

        .section-title {
            background: #667eea;
            color: white;
            padding: 8px 15px;
            margin: 25px 0 15px 0;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .details-table th {
            background: #f1f5f9;
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
            font-weight: bold;
            color: #475569;
        }

        .details-table td {
            padding: 10px;
            border: 1px solid #ddd;
            color: #333;
        }

        .total-section {
            text-align: right;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
        }

        .total-row {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 8px;
        }

        .total-label {
            width: 200px;
            text-align: right;
            padding-right: 15px;
            font-weight: bold;
            color: #555;
        }

        .total-value {
            width: 180px;
            text-align: right;
            font-weight: bold;
            color: #333;
        }

        .grand-total {
            font-size: 16px;
            color: #16a34a;
            font-weight: bold;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-menunggu {
            background: #fef3c7;
            color: #d97706;
        }

        .status-dikonfirmasi {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-kadaluarsa {
            background: #e5e7eb;
            color: #4b5563;
        }

        .status-dibatalkan {
            background: #fee2e2;
            color: #dc2626;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .bukti-pembayaran {
            margin: 20px 0;
            text-align: center;
        }

        .bukti-image {
            max-width: 300px;
            max-height: 200px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
            background: #f9f9f9;
        }

        .notice {
            background: #fff7ed;
            border: 1px solid #fdba74;
            padding: 10px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 11px;
        }

        .signature-line {
            width: 300px;
            border-top: 1px solid #333;
            margin: 40px auto 0;
            padding-top: 5px;
            text-align: center;
            font-size: 11px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .qr-code {
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>BUKTI PEMBAYARAN</h1>
            <h2>PT. Putra Sicincin Travel</h2>
            <div class="company-info">
                Jl. Raya Pariaman - Sicincin, Punggung Lading, Kec. Pariaman Sel., Kota Pariaman, Sumatera Barat<br>
                Telp: +6285274836391
            </div>
        </div>

        <!-- Info Pembayaran -->
        <div class="info-box">
            <div class="info-row">
                <div class="info-label">Kode Pembayaran:</div>
                <div class="info-value"><strong>{{ $pembayaran->kode_pembayaran }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Kode Pemesanan:</div>
                <div class="info-value">{{ $pembayaran->pemesanan->kode_pemesanan ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status Pembayaran:</div>
                <div class="info-value">
                    <span class="status-badge status-{{ $pembayaran->status_pembayaran }}">
                        {{ strtoupper($pembayaran->status_pembayaran) }}
                    </span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Pembayaran:</div>
                <div class="info-value">
                    @if($pembayaran->tanggal_pembayaran)
                        {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d F Y H:i') }}
                    @else
                        Belum dibayar
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Batas Waktu:</div>
                <div class="info-value">
                    @if($pembayaran->batas_waktu)
                        {{ \Carbon\Carbon::parse($pembayaran->batas_waktu)->format('d F Y H:i') }}
                    @else
                        -
                    @endif
                </div>
            </div>
        </div>

        <!-- Informasi Pemesan -->
        <div class="section-title">INFORMASI PEMESAN</div>
        <div class="info-box">
            <div class="info-row">
                <div class="info-label">Nama Pemesan:</div>
                <div class="info-value">{{ $pembayaran->pemesanan->nama_pemesan ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $pembayaran->pemesanan->email_pemesan ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">No. Telepon:</div>
                <div class="info-value">{{ $pembayaran->pemesanan->no_telp ?? '-' }}</div>
            </div>
        </div>

        <!-- Informasi Pemesanan -->
        <div class="section-title">INFORMASI PEMESANAN</div>
        @if($pembayaran->pemesanan)
            <div class="info-box">
                <div class="info-row">
                    <div class="info-label">Tanggal Pemesanan:</div>
                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($pembayaran->pemesanan->tanggal_pemesanan)->format('d F Y H:i') }}
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status Pemesanan:</div>
                    <div class="info-value">{{ strtoupper($pembayaran->pemesanan->status_pemesanan) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jumlah Penumpang:</div>
                    <div class="info-value">{{ $pembayaran->pemesanan->total_penumpang }} orang</div>
                </div>
                @if($pembayaran->pemesanan->jadwal && $pembayaran->pemesanan->jadwal->rute)
                    <div class="info-row">
                        <div class="info-label">Rute:</div>
                        <div class="info-value">
                            {{ $pembayaran->pemesanan->jadwal->rute->kota_asal }} → 
                            {{ $pembayaran->pemesanan->jadwal->rute->kota_tujuan }}
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Informasi Pembayaran -->
        <div class="section-title">DETAIL PEMBAYARAN</div>
        <div class="info-box">
            <div class="info-row">
                <div class="info-label">Metode Pembayaran:</div>
                <div class="info-value">
                    @if($pembayaran->metode_pembayaran === 'transfer_bank')
                        Transfer Bank
                    @else
                        E-Wallet
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Total Bayar:</div>
                <div class="info-value">
                    <strong style="font-size: 14px; color: #16a34a;">
                        Rp {{ number_format($pembayaran->tot_bayar, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
            @if($pembayaran->bukti_pembayaran)
                <div class="info-row">
                    <div class="info-label">Bukti Pembayaran:</div>
                    <div class="info-value">
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank">
                            Lihat Bukti
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Bukti Pembayaran -->
        @if($pembayaran->bukti_pembayaran)
            <div class="section-title">BUKTI TRANSFER</div>
            <div class="bukti-pembayaran">
                <div style="margin-bottom: 10px;">
                    <strong>Bukti Transfer:</strong>
                </div>
                <div class="bukti-image-placeholder" style="text-align: center; background: #f5f5f5; padding: 20px; border-radius: 5px;">
                    <div style="color: #666; font-size: 11px;">
                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <div style="margin-top: 10px;">Bukti Pembayaran Tersedia</div>
                        <div style="font-size: 10px; margin-top: 5px;">File: {{ basename($pembayaran->bukti_pembayaran) }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Rincian Harga -->
        <div class="section-title">RINCIAN PEMBAYARAN</div>
        <table class="details-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Pemesanan</td>
                    <td class="text-right">Rp {{ number_format($pembayaran->pemesanan->total_harga ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>TOTAL PEMBAYARAN</strong></td>
                    <td class="text-right">
                        <strong>Rp {{ number_format($pembayaran->tot_bayar, 0, ',', '.') }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Status & Catatan -->
        <div class="notice">
            <strong>Status Pembayaran:</strong><br>
            @if($pembayaran->status_pembayaran === 'menunggu')
                • Pembayaran masih dalam proses verifikasi<br>
                • Harap menunggu konfirmasi dari admin<br>
                • Pastikan bukti pembayaran sudah diupload dengan benar
            @elseif($pembayaran->status_pembayaran === 'dikonfirmasi')
                • Pembayaran telah dikonfirmasi<br>
                • Tiket sudah aktif dan dapat digunakan<br>
                • Terima kasih telah melakukan pembayaran tepat waktu
            @elseif($pembayaran->status_pembayaran === 'kadaluarsa')
                • Pembayaran telah kadaluarsa<br>
                • Silakan lakukan pemesanan ulang<br>
                • Hubungi customer service untuk bantuan lebih lanjut
            @else
                • Pembayaran telah dibatalkan<br>
                • Tidak ada dana yang ditransfer<br>
                • Silakan lakukan pemesanan baru jika diperlukan
            @endif
        </div>

        <!-- QR Code -->
        <div class="qr-code">
            <div style="font-size: 10px; color: #666; margin-bottom: 10px;">
                Scan untuk verifikasi pembayaran
            </div>
            <div style="background: #f5f5f5; padding: 15px; display: inline-block; border-radius: 5px;">
                <div style="width: 120px; height: 120px; background: #ddd; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <div style="text-align: center; color: #666;">
                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                        </svg>
                        <div style="font-size: 9px; margin-top: 5px;">QR CODE</div>
                    </div>
                </div>
            </div>
            <div style="font-size: 10px; color: #666; margin-top: 10px;">
                Kode: {{ $pembayaran->kode_pembayaran }}
            </div>
        </div>

        <!-- Signature -->
        <div class="signature-line">
            Tanda Tangan Petugas
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <strong>PT. Putra Sicincin Travel</strong><br>
                Dokumen ini sah sebagai bukti pembayaran resmi<br>
                Cetakan ini dibuat pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}
            </p>
            <p style="font-size: 10px; color: #999;">
                Terima kasih telah melakukan pembayaran
            </p>
        </div>
    </div>
</body>
</html>