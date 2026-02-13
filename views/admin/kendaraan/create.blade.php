<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kendaraan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f4f6f9;
            margin:0;
            padding:30px;
        }

        .container{
            max-width:600px;
            margin:auto;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        label{
            font-weight:bold;
            margin-top:15px;
            display:block;
        }

        input{
            width:100%;
            padding:10px;
            margin-top:6px;
            border:1px solid #ccc;
            border-radius:6px;
        }

        .btn{
            padding:8px 14px;
            border-radius:6px;
            text-decoration:none;
            font-size:14px;
        }

        .btn-simpan{
            background:#28a745;
            color:white;
            border:none;
            cursor:pointer;
        }

        .btn-kembali{
            background:#286ea7;
            color:white;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">
        <h2>Tambah Kendaraan</h2>

        @if($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:6px;">
                <ul style="margin:0; padding-left:0; list-style:none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kendaraan.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <label>Plat Nomor</label>
            <input type="text" name="plat_nomor" required>

            <label>Jenis Kendaraan</label>
            <input type="text" name="jenis_kendaraan" required>

            <label>Warna</label>
            <input type="text" name="warna" required>

            <label>Pemilik</label>
            <input type="text" name="pemilik" required>

            <label>Gambar</label>
            <input type="file" name="gambar" required>

            <br><br>
            <button type="submit" class="btn btn-simpan">Simpan</button>
            <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-kembali">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
