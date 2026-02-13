<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f6f8; font-family: Arial, Helvetica, sans-serif; }
        h3 { font-weight: 600; }
        .card { border: none; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
        .card-header { background-color: #f1f3f5; font-weight: 600; border-bottom: 1px solid #dee2e6; }
        .btn { border-radius: 4px; font-size: 14px; }
        .btn-primary { background-color: #0d6efd; border: none; }
        .btn-success { background-color: #198754; border: none; }
        .btn-warning { background-color: #ffc107; border: none; color: #000; }
        .btn-secondary { background-color: #6c757d; border: none; }
        .btn-info { background-color: #0dcaf0; border: none; color: #000; }
        .table { font-size: 14px; text-align: center; }
        .table th { background-color: #e9ecef; color: #000; text-align: center; }
        .table td { vertical-align: middle; }
        .badge { padding: 6px 10px; font-size: 12px; border-radius: 4px; }
        .badge-masuk { background-color: #0dcaf0; color: #000; }
        .badge-keluar { background-color: #198754; color: #fff; }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Transaksi Parkir</h3>
        <a href="{{ route('dashboard.petugas') }}" class="btn btn-secondary">Kembali</a>
    </div>

    {{-- ALERT DATABASE KOSONG --}}
    @if($kendaraan->isEmpty() || $area->isEmpty())
        <div class="alert alert-warning">
            <strong>Perhatian:</strong><br>
            @if($kendaraan->isEmpty())
                Belum ada data kendaraan. Silakan tambah kendaraan dulu.
            @endif
            @if($area->isEmpty())
                @if(!$kendaraan->isEmpty())<br>@endif
                Belum ada data area parkir. Silakan tambah area parkir dulu.
            @endif
        </div>
    @endif

    {{-- FORM KENDARAAN MASUK --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header">Kendaraan Masuk</div>
        <div class="card-body">

            {{-- SESSION ALERTS --}}
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <b>Terjadi Kesalahan:</b>
                    <ul class="list-unstyled mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('petugas.transaksi.masuk') }}">
                @csrf
                <div class="row g-3">

                    {{-- SELECT KENDARAAN --}}
                    <div class="col-md-5">
                        <label class="form-label">Pilih Kendaraan</label>
                        <select name="id_kendaraan" class="form-select" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($kendaraan as $k)
                                <option value="{{ $k->id_kendaraan }}">
                                    {{ $k->plat_nomor }} - {{ $k->jenis_kendaraan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SELECT AREA --}}
                    <div class="col-md-5">
                        <label class="form-label">Pilih Area</label>
                        <select name="id_area" class="form-select" required>
                            <option value="">-- Pilih Area --</option>
                            @foreach($area as $a)
                                <option value="{{ $a->id_area }}">
                                    {{ $a->nama_area }} ({{ $a->terisi }}/{{ $a->kapasitas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- BUTTON SUBMIT --}}
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">Masuk</button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- FILTER & TABEL TRANSAKSI --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('petugas.transaksi.index') }}">
                <div class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari plat nomor...">
                    </div>
                    <div class="col-md-4">
                        <select name="sort" class="form-select">
                            <option value="">Urutkan</option>
                            <option value="terbaru" {{ request('sort')=='terbaru'?'selected':'' }}>Waktu Masuk Terbaru</option>
                            <option value="terlama" {{ request('sort')=='terlama'?'selected':'' }}>Waktu Masuk Terlama</option>
                            <option value="status" {{ request('sort')=='status'?'selected':'' }}>Status</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Plat</th>
                            <th>Jenis</th>
                            <th>Area</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $t)
                            <tr>
                                <td>{{ $t->kendaraan->plat_nomor }}</td>
                                <td>{{ $t->kendaraan->jenis_kendaraan }}</td>
                                <td>{{ $t->area->nama_area }}</td>
                                <td>{{ $t->waktu_masuk }}</td>
                                <td>{{ $t->waktu_keluar ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $t->status=='masuk'?'badge-masuk':'badge-keluar' }}">
                                        {{ ucfirst($t->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($t->status=='masuk')
                                        <form method="POST" action="{{ route('petugas.transaksi.keluar', $t->id_transaksi) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm w-100">Keluar</button>
                                        </form>
                                    @else
                                        <a href="{{ route('petugas.transaksi.struk', $t->id_transaksi) }}" class="btn btn-info btn-sm w-100 text-white">Cetak</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transaksi->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>

</body>
</html>
