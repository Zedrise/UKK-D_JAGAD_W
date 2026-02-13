<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tarif</title>
    <style>
        h1 { margin-top: 30px; margin-bottom: 20px; }
        .btn { padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; margin-right: 5px; }
        .btn-tambah { background: #28a745; color: white; }
        .btn-kembali { background: #286ea7; color: white; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-hapus { background: #dc3545; color: white; border: none; cursor: pointer; }
        table { margin-top: 20px; border-collapse: collapse; width: 100%; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: center; }
        th { background:#f5f5f5; }
        tr:hover { background:#f9f9f9; }
    </style>
</head>
<body>
    <h1>Data Tarif</h1>
    <a href="{{ route('admin.tarif.create') }}" class="btn btn-tambah">+ Tambah</a>
    <a href="{{ route('dashboard.admin') }}" class="btn btn-kembali">Kembali</a>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Jenis Kendaraan</th>
                <th>Tarif Per Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tarif as $no => $t)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ ucfirst($t->jenis_kendaraan) }}</td>
                <td>Rp {{ number_format($t->tarif_per_jam) }}</td>
                <td>
                    <a href="{{ route('admin.tarif.edit', $t) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('admin.tarif.destroy', $t) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" align="center">Belum ada data tarif</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
