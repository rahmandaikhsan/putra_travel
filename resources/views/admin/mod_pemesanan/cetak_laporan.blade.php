<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pemesanan</title>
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
            width: 23%;
        }

        .stat-pending {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
        }

        .stat-completed {
            background: #dcfce7;
            border-left: 4px solid #10b981;
        }

        .stat-canceled {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
        }

        .stat-total {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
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

        .badge-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-completed {
            background: #dcfce7;
            color: #16a34a;
        }

        .badge-canceled {
            background: #fee2e2;
            color: #dc2626;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>LAPORAN PEMESANAN</h1>
        <p>Periode: {{ $bulan }} {{ $tahun }}</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>

    <div class="info-box">
        <div class="stats">
            <div class="stat-item stat-total">
                <div style="font-size: 14px; font-weight: bold;">Total Pemesanan</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalPemesanan }}</div>
            </div>
            <div class="stat-item stat-pending">
                <div style="font-size: 14px; font-weight: bold;">Pending</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalPending }}</div>
            </div>
            <div class="stat-item stat-completed">
                <div style="font-size: 14px; font-weight: bold;">Completed</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalCompleted }}</div>
            </div>
            <div class="stat-item stat-canceled">
                <div style="font-size: 14px; font-weight: bold;">Canceled</div>
                <div style="font-size: 20px; font-weight: bold;">{{ $totalCanceled }}</div>
            </div>
        </div>
        <div style="text-align: center; padding: 10px; background: #e0f2fe; border-radius: 5px; margin-top: 10px;">
            <strong>Total Pendapatan: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pemesanan</th>
                <th>Kode Booking</th>
                <th>Nama Pemesan</th>
                <th>Email</th>
                <th>No Telp</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Total Harga</th>
                <th>Metode Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemesanan as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $p->kode_pemesanan }}</td>
                    <td>{{ $p->kode_booking }}</td>
                    <td>{{ $p->nama_pemesan }}</td>
                    <td>{{ $p->email_pemesan }}</td>
                    <td>{{ $p->no_telp }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pemesanan)->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($p->status_pemesanan === 'pending')
                            <span class="badge badge-pending">PENDING</span>
                        @elseif($p->status_pemesanan === 'completed')
                            <span class="badge badge-completed">COMPLETED</span>
                        @else
                            <span class="badge badge-canceled">CANCELED</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $p->metode_pembayaran ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Data: {{ $totalPemesanan }} pemesanan</p>
        <p>Halaman 1 dari 1</p>
    </div>
</body>

</html>