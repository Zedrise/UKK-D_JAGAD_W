<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Transaksi</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, Helvetica, sans-serif;
        }

        h4 {
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 1px solid #dee2e6;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .btn-kembali {
            background-color: #495057;
            color: white;
            border: none;
        }

        .btn-kembali:hover {
            background-color: #343a40;
            color: white;
        }

        table {
            font-size: 14px;
            text-align: center;
        }

        table th {
            text-align: center;
            background-color: #f1f3f5;
        }

        table td {
            vertical-align: middle;
        }

        .summary-card {
            background-color: white;
            padding: 20px;
            border-radius: 6px;
            text-align: center;
        }

        .summary-card h6 {
            color: #6c757d;
            margin-bottom: 10px;
        }

        .summary-card h4 {
            font-weight: bold;
            margin: 0;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Rekap Transaksi Parkir</h4>
            <a href="{{ route('dashboard.owner') }}" class="btn btn-kembali">
                Kembali
            </a>
        </div>

        {{-- SUMMARY --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card summary-card">
                    <h6>Total Kendaraan Keluar</h6>
                    <h4>{{ $totalTransaksi }}</h4>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card summary-card">
                    <h6>Total Pendapatan</h6>
                    <h4>Rp {{ number_format($totalPendapatan,0,',','.') }}</h4>
                </div>
            </div>
        </div>

        {{-- FILTER TANGGAL --}}
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('owner.rekap.index') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" name="tanggal_awal"
                                value="{{ request('tanggal_awal') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir"
                                value="{{ request('tanggal_akhir') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                Filter
                            </button>

                            <a href="{{ route('owner.rekap.index') }}" class="btn btn-secondary">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- REKAP HARIAN --}}
        <div class="card mb-4">
            <div class="card-header">
                Rekap Pendapatan Per Hari
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jumlah Kendaraan</th>
                                <th>Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekapHarian as $r)
                            <tr>
                                <td>{{ $r->tanggal }}</td>
                                <td class="text-center">{{ $r->jumlah_transaksi }}</td>
                                <td>Rp {{ number_format($r->total_pendapatan,0,',','.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- DETAIL TRANSAKSI --}}
        <div class="card">
            <div class="card-header">
                Detail Transaksi
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Area</th>
                                <th>Waktu Masuk</th>
                                <th>Waktu Keluar</th>
                                <th>Durasi (Jam)</th>
                                <th>Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $key => $t)
                            <tr>
                                <td class="text-center">{{ $key+1 }}</td>
                                <td>{{ $t->id_area }}</td>
                                <td>{{ $t->waktu_masuk }}</td>
                                <td>{{ $t->waktu_keluar }}</td>
                                <td class="text-center">{{ $t->durasi_jam }}</td>
                                <td>Rp {{ number_format($t->biaya_total,0,',','.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada transaksi</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</body>

</html>