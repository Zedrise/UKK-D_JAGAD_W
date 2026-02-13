<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tarif</title>
    <style>
        .container { width: 60%; margin: 30px auto; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0px 4px 8px rgba(0,0,0,0.2); }
        h2 { text-align: center; }
        label { font-weight: bold; display: block; margin-top: 15px; }
        input, select { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
        .btn { padding: 6px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; margin-right: 5px; }
        .btn-simpan { background: #28a745; color: white; border: none; cursor: pointer; }
        .btn-kembali { background: #286ea7; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Tambah Tarif</h2>

            @if($errors->any())
            <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:6px; margin-bottom:15px;">
                <ul style="margin:0; padding-left:0; list-style:none;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.tarif.store') }}" method="POST">
                @csrf

                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan" required>
                    <option value="">--Pilih Jenis Kendaraan--</option>
                    <option value="motor">Motor</option>
                    <option value="mobil">Mobil</option>
                    <option value="sepeda">Sepeda</option>
                    <option value="truck">Truck</option>
                </select>

                <label>Tarif Per Jam</label>
                <input type="text" name="tarif_per_jam" required>

                <button type="submit" class="btn btn-simpan">Simpan</button>
                <a href="{{ route('admin.tarif.index') }}" class="btn btn-kembali">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>
