<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Persewaan</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 15px;
        }

        h2,
        h3 {
            text-align: center;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        table th {
            background: #f0f0f0;
        }

        .total {
            margin-top: 10px;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align:center; margin-bottom:10px;">
        <button onclick="window.print()">🖨 Cetak / Save PDF</button>
    </div>

    <h2>DUTA OUTDOOR COLLECTION</h2>
    <h3>LAPORAN TRANSAKSI PERSEWAAN</h3>

    @if(request('tgl_dari'))
    <p style="text-align:center;">
        Periode:
        {{ request('tgl_dari') }} s/d {{ request('tgl_sampai') }}
    </p>
    @endif

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Penyewa</th>
            <th>Barang</th>
            <th>Total + Denda</th>
        </tr>

        @foreach($persewaan as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->tgl_sewa }}</td>
            <td>{{ $p->nama_penyewa }}</td>
            <td>
                @foreach($p->details as $d)
                {{ $d->nama_barang }} ({{ $d->qty }})<br>
                @endforeach
            </td>
            <td>
                Rp {{ number_format($p->total_harga + $p->denda) }}
            </td>

        </tr>
        @endforeach
    </table>

    <div class="total">
        Total Transaksi:
        Rp {{ number_format($totalRekap) }}
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>

</body>

</html>