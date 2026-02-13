<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir</title>

    <style>
        body {
            font-family: monospace;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .struk {
            width: 280px;
            background: white;
            padding: 15px;
            border: 1px solid #ddd;
        }

        h3 {
            text-align: center;
            margin: 0;
            font-size: 18px;
        }

        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        p {
            margin: 4px 0;
            font-size: 14px;
        }

        .text-center {
            text-align: center;
        }

        .total {
            font-weight: bold;
            font-size: 15px;
        }

        .btn-kembali {
            display: inline-block;
            margin-top: 15px;
            padding: 6px 10px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        @media print {
            body {
                background: white;
            }

            .btn-kembali {
                display: none;
            }

            .struk {
                border: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="struk">
        <h3>STRUK PARKIR</h3>
        <hr>

        <p>Plat : {{ $transaksi->kendaraan->plat_nomor }}</p>
        <p>Area : {{ $transaksi->area->nama_area }}</p>
        <p>Masuk : {{ $transaksi->waktu_masuk }}</p>
        <p>Keluar : {{ $transaksi->waktu_keluar }}</p>
        <p>Durasi : {{ $transaksi->durasi_jam }} jam</p>

        <hr>

        <p class="total">Total : Rp {{ number_format($transaksi->biaya_total,0,',','.') }}</p>

        <hr>
        <p class="text-center">Terima Kasih</p>
    </div>

    <div class="text-center">
        <a href="{{ route('petugas.transaksi.index') }}" class="btn-kembali">
            Kembali
        </a>
    </div>

</body>
</html>
