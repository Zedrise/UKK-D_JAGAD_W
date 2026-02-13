<!DOCTYPE html>
<html>
<head>
    <title>Edit Kendaraan</title>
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
        <h2>Edit Kendaraan</h2>

        @if($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:6px;">
                <ul style="margin:0; padding-left:0; list-style:none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kendaraan.update', $kendaraan) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Nomor Plat</label>
            <input type="text" name="plat_nomor"
                   value="{{ $kendaraan->plat_nomor }}" required>

            <label>Jenis Kendaraan</label>
            <input type="text" name="jenis_kendaraan"
                   value="{{ $kendaraan->jenis_kendaraan }}" required>

            <label>Warna</label>
            <input type="text" name="warna"
                   value="{{ $kendaraan->warna }}" required>

            <label>Pemilik</label>
            <input type="text" name="pemilik"
                   value="{{ $kendaraan->pemilik }}" required>

            <label>Gambar (kosongkan jika tidak ganti)</label>
            <input type="file" name="gambar">

            <br><br>
            <button type="submit" class="btn btn-simpan">Update</button>
            <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-kembali">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
