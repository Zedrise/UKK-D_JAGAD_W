<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h1 {
            margin-top: 30px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            margin-right: 5px;
        }

        .btn-tambah {
            background: #28a745;
            color: white;
        }

        .btn-kembali {
            background: #286ea7;
            color: white;
        }

        table {
            margin-top: 20px;
        }

        td {
            text-align: center;
        }

        .btn-edit {
            background: #ffc107;
            color: black;
        }

        .btn-hapus {
            background: #dc3545;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <h1>Data Area Parkir</h1>
                <a href="{{ route('admin.area.create') }}" class="btn btn-tambah">+ Tambah</a>
                <a href="{{ route('dashboard.admin') }}" class="btn btn-kembali">Kembali</a>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <thead style="background:#f5f5f5">
                    <tr>
                        <th>No.</th>
                        <th>Nama Area</th>
                        <th>Kapasitas</th>
                        <th>Terisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($area as $no => $a)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $a->nama_area }}</td>
                        <td>{{ $a->kapasitas }}</td>
                        <td>{{ $a->terisi }}</td>
                        <td><a href="{{ route('admin.area.edit', $a) }}" class="btn btn-edit">Edit</a>

                            <form action="{{ route('admin.area.destroy', $a) }}"
                                method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-hapus">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" align="center">Belum ada data barang</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>