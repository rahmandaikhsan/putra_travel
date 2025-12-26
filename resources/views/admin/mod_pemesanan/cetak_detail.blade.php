<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Detail Pemesanan - {{ $pemesanan->kode_pemesanan }}</title>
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
            width: 150px;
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
            width: 150px;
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

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-completed {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-canceled {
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

        .signature {
            margin-top: 40px;
            text-align: right;
        }

        .signature-line {
            width: 300px;
            border-top: 1px solid #333;
            margin: 40px auto 0;
            padding-top: 5px;
            text-align: center;
            font-size: 11px;
        }

        .qr-code {
            text-align: center;
            margin: 20px 0;
        }

        .notice {
            background: #fff7ed;
            border: 1px solid #fdba74;
            padding: 10px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 11px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>TIKET PERJALANAN</h1>
            <h2>PT. Putra Sicincin Travel</h2>
            <div class="company-info">
                Jl. Raya Pariaman - Sicincin, Punggung Lading, Kec. Pariaman Sel., Kota Pariaman, Sumatera Barat<br>
                Telp: +6285274836391
            </div>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <div class="info-row">
                <div class="info-label">Kode Pemesanan:</div>
                <div class="info-value"><strong>{{ $pemesanan->kode_pemesanan }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Kode Booking:</div>
                <div class="info-value"><strong>{{ $pemesanan->kode_booking }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Pemesanan:</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($pemesanan->tanggal_pemesanan)->format('d F Y H:i') }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">
                    <span class="status-badge status-{{ $pemesanan->status_pemesanan }}">
                        {{ strtoupper($pemesanan->status_pemesanan) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Informasi Pemesan -->
        <div class="section-title">INFORMASI PEMESAN</div>
        <div class="info-box">
            <div class="info-row">
                <div class="info-label">Nama Pemesan:</div>
                <div class="info-value">{{ $pemesanan->nama_pemesan }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $pemesanan->email_pemesan }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">No. Telepon:</div>
                <div class="info-value">{{ $pemesanan->no_telp }}</div>
            </div>
        </div>

        <!-- Informasi Perjalanan -->
        <div class="section-title">INFORMASI PERJALANAN</div>
        <div class="info-box">
            @if($pemesanan->jadwal && $pemesanan->jadwal->rute)
                <div class="info-row">
                    <div class="info-label">Rute:</div>
                    <div class="info-value">
                        <strong>{{ $pemesanan->jadwal->rute->kota_asal }}</strong>
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                            style="vertical-align: middle;">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                        <strong>{{ $pemesanan->jadwal->rute->kota_tujuan }}</strong>
                    </div>
                </div>
            @endif

            @if($pemesanan->jadwal)
                <div class="info-row">
                    <div class="info-label">Tanggal Keberangkatan:</div>
                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($pemesanan->tanggal_keberangkatan)->format('d F Y') }}
                        @if($pemesanan->jadwal->jam_berangkat)
                            <br><small>Jam: {{ $pemesanan->jadwal->jam_berangkat }}</small>
                        @endif
                    </div>
                </div>
            @endif

            <div class="info-row">
                <div class="info-label">Jumlah Penumpang:</div>
                <div class="info-value">{{ $pemesanan->total_penumpang }} orang</div>
            </div>

            @if($pemesanan->metode_pembayaran)
                <div class="info-row">
                    <div class="info-label">Metode Pembayaran:</div>
                    <div class="info-value">{{ $pemesanan->metode_pembayaran }}</div>
                </div>
            @endif
        </div>

        <!-- Detail Penumpang (jika ada relasi) -->
        @if(isset($pemesanan->penumpangs) && $pemesanan->penumpangs->count() > 0)
            <div class="section-title">DATA PENUMPANG</div>
            <table class="details-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penumpang</th>
                        <th>Nomor Kursi</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pemesanan->penumpangs as $key => $penumpang)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $penumpang->nama_penumpang }}</td>
                            <td>{{ $penumpang->nomor_kursi ?? '-' }}</td>
                            <td>{{ $penumpang->kategori ?? 'Dewasa' }}</td>
                            <td>{{ $penumpang->keterangan ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Detail Harga -->
        <div class="section-title">RINCIAN HARGA</div>
        <table class="details-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Tiket Bus {{ $pemesanan->jadwal->rute->kota_asal ?? '' }} -
                        {{ $pemesanan->jadwal->rute->kota_tujuan ?? '' }}
                    </td>
                    <td>{{ $pemesanan->total_penumpang }} orang</td>
                    <td>Rp {{ number_format($pemesanan->jadwal->harga ?? 0, 0, ',', '.') }}</td>
                    <td>Rp
                        {{ number_format(($pemesanan->jadwal->harga ?? 0) * $pemesanan->total_penumpang, 0, ',', '.') }}
                    </td>
                </tr>
                @if(isset($pemesanan->biaya_tambahan) && $pemesanan->biaya_tambahan > 0)
                    <tr>
                        <td>Biaya Tambahan</td>
                        <td>1</td>
                        <td>Rp {{ number_format($pemesanan->biaya_tambahan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($pemesanan->biaya_tambahan, 0, ',', '.') }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Total -->
        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Subtotal:</div>
                <div class="total-value">
                    Rp {{ number_format(($pemesanan->jadwal->harga ?? 0) * $pemesanan->total_penumpang, 0, ',', '.') }}
                </div>
            </div>

            @if(isset($pemesanan->biaya_tambahan) && $pemesanan->biaya_tambahan > 0)
                <div class="total-row">
                    <div class="total-label">Biaya Tambahan:</div>
                    <div class="total-value">
                        Rp {{ number_format($pemesanan->biaya_tambahan, 0, ',', '.') }}
                    </div>
                </div>
            @endif

            @if(isset($pemesanan->diskon) && $pemesanan->diskon > 0)
                <div class="total-row">
                    <div class="total-label">Diskon:</div>
                    <div class="total-value" style="color: #10b981;">
                        - Rp {{ number_format($pemesanan->diskon, 0, ',', '.') }}
                    </div>
                </div>
            @endif

            <div class="total-row grand-total">
                <div class="total-label">TOTAL PEMBAYARAN:</div>
                <div class="total-value">
                    Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Notices -->
        <div class="notice">
            <strong>Catatan Penting:</strong><br>
            1. Tiket ini wajib dibawa saat keberangkatan<br>
            2. Check-in minimal 30 menit sebelum keberangkatan<br>
            3. Tidak ada pengembalian dana untuk pembatalan kurang dari 24 jam<br>
            4. Hubungi customer service untuk perubahan jadwal<br>
            5. Pastikan data penumpang sudah sesuai
        </div>

        <!-- QR Code Area -->
        <div class="qr-code">
            <div style="font-size: 10px; color: #666; margin-bottom: 10px;">
                Scan untuk verifikasi tiket
            </div>
            <div style="background: #f5f5f5; padding: 15px; display: inline-block; border-radius: 5px;">
                <!-- QR Code Placeholder -->
                <div
                    style="width: 120px; height: 120px; background: #ddd; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <div style="text-align: center; color: #666;">
                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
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
                Kode: {{ $pemesanan->kode_pemesanan }}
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
                Dokumen ini sah sebagai bukti pembayaran dan tiket perjalanan<br>
                Cetakan ini dibuat pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}
            </p>
            <p style="font-size: 10px; color: #999;">
                Terima kasih telah mempercayakan perjalanan Anda kepada kami
            </p>
        </div>
    </div>
</body>

</html>