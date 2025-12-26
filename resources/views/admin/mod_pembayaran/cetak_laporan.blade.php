<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pembayaran</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        .info-box {
            margin-bottom: 20px;
            padding: 10px;
            background: #f5f5f5;
            border-radius: 5px;
        }

        .stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .stat-item {
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            width: 18%;
        }

        .stat-total {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
        }

        .stat-menunggu {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
        }

        .stat-dikonfirmasi {
            background: #dcfce7;
            border-left: 4px solid #10b981;
        }

        .stat-kadaluarsa {
            background: #e5e7eb;
            border-left: 4px solid #6b7280;
        }

        .stat-dibatalkan {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #f8f9fa;
            padding: 8px;
            text-align: left;
            border-bottom: 2px solid #ddd;
            font-weight: bold;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-menunggu {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-dikonfirmasi {
            background: #dcfce7;
            color: #16a34a;
        }

        .badge-kadaluarsa {
            background: #e5e7eb;
            color: #4b5563;
        }

        .badge-dibatalkan {
            background: #fee2e2;
            color: #dc2626;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-pendapatan {
            background: #e0f2fe;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>LAPORAN PEMBAYARAN</h1>
        <p>Periode: {{ $bulan }} {{ $tahun }}</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>

    <div class="info-box">
        <div class="stats">
            <div class="stat-item stat-total">
                <div style="font-size: 14px; font-weight: bold;">Total Pembayaran</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalPembayaran }}</div>
            </div>
            <div class="stat-item stat-menunggu">
                <div style="font-size: 14px; font-weight: bold;">Menunggu</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalMenunggu }}</div>
            </div>
            <div class="stat-item stat-dikonfirmasi">
                <div style="font-size: 14px; font-weight: bold;">Dikonfirmasi</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalDikonfirmasi }}</div>
            </div>
            <div class="stat-item stat-kadaluarsa">
                <div style="font-size: 14px; font-weight: bold;">Kadaluarsa</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalKadaluarsa }}</div>
            </div>
            <div class="stat-item stat-dibatalkan">
                <div style="font-size: 14px; font-weight: bold;">Dibatalkan</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalDibatalkan }}</div>
            </div>
        </div>
        <div class="total-pendapatan">
            <strong>Total Pendapatan Dikonfirmasi: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pembayaran</th>
                <th>Kode Pemesanan</th>
                <th>Nama Pemesan</th>
                <th>Tanggal Pembayaran</th>
                <th>Metode</th>
                <th>Status</th>
                <th class="text-right">Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayaran as $key => $pb)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $pb->kode_pembayaran }}</td>
                    <td>{{ $pb->pemesanan->kode_pemesanan ?? '-' }}</td>
                    <td>{{ $pb->pemesanan->nama_pemesan ?? '-' }}</td>
                    <td>
                        @if($pb->tanggal_pembayaran)
                            {{ \Carbon\Carbon::parse($pb->tanggal_pembayaran)->format('d/m/Y H:i') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($pb->metode_pembayaran === 'transfer_bank')
                            Transfer Bank
                        @else
                            E-Wallet
                        @endif
                    </td>
                    <td>
                        @if($pb->status_pembayaran === 'menunggu')
                            <span class="badge badge-menunggu">MENUNGGU</span>
                        @elseif($pb->status_pembayaran === 'dikonfirmasi')
                            <span class="badge badge-dikonfirmasi">DIKONFIRMASI</span>
                        @elseif($pb->status_pembayaran === 'kadaluarsa')
                            <span class="badge badge-kadaluarsa">KADALUARSA</span>
                        @else
                            <span class="badge badge-dibatalkan">DIBATALKAN</span>
                        @endif
                    </td>
                    <td class="text-right">Rp {{ number_format($pb->tot_bayar, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        @if($totalPendapatan > 0)
            <tfoot>
                <tr>
                    <td colspan="6"></td>
                    <td style="font-weight: bold; text-align: right;">Total Pendapatan:</td>
                    <td class="text-right" style="font-weight: bold; border-top: 2px solid #333;">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>Total Data: {{ $totalPembayaran }} pembayaran</p>
        <p>Total Pendapatan Dikonfirmasi: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        <p>Halaman 1 dari 1</p>
    </div>
</body>

</html>