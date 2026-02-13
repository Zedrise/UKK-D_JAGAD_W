<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Kendaraan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f4f6f9;
            margin:0;
            padding:30px;
        }
        .container{ max-width:1100px; margin:auto; }
        .card{
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }
        h1{ margin-top:0; }

        .btn{
            display:inline-block;
            padding:8px 14px;
            text-decoration:none;
            border-radius:6px;
            font-size:14px;
            margin-right:5px;
        }

        .btn-tambah{ background:#28a745; color:white; }
        .btn-kembali{ background:#286ea7; color:white; }
        .btn-edit{ background:#ffc107; color:black; }
        .btn-hapus{
            background:#dc3545;
            color:white;
            border:none;
            cursor:pointer;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        th, td{
            padding:10px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }
        th{ background:#f1f1f1; }
        tr:hover{ background:#f9f9f9; }

        img{
            border-radius:6px;
            border:1px solid #ccc;
        }

        .alert-success{
            background:#d4edda;
            color:#155724;
            padding:10px;
            border-radius:6px;
            margin-bottom:15px;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">
        <h1>Data Kendaraan</h1>

        
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('admin.kendaraan.create') }}" class="btn btn-tambah">+ Tambah</a>
        <a href="{{ route('dashboard.admin') }}" class="btn btn-kembali">Kembali</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Plat Nomor</th>
                    <th>Jenis Kendaraan</th>
                    <th>Warna</th>
                    <th>Pemilik</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($kendaraan as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if($k->gambar)
                            <img src="{{ asset('storage/'.$k->gambar) }}" width="80">
                        @else
                            <img src="{{ asset('img/no-image.png') }}" width="80">
                        @endif
                    </td>

                    <td>{{ $k->plat_nomor }}</td>
                    <td>{{ $k->jenis_kendaraan }}</td>
                    <td>{{ $k->warna }}</td>
                    <td>{{ $k->pemilik }}</td>

                    <td>
                       
                        <a href="{{ route('admin.kendaraan.edit', $k) }}"
                           class="btn btn-edit">
                            Edit
                        </a>

                        
                        <form action="{{ route('admin.kendaraan.destroy', $k) }}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-hapus">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data kendaraan</td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>
</div>
</body>
</html>
