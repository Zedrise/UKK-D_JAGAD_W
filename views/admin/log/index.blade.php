<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas</title>
    <style>
        body { background: #f4f6f9; font-family: Arial, sans-serif; }
        .container { width: 80%; margin: 30px auto; }
        h3 { margin-bottom: 15px; }
        .btn { padding: 8px 12px; text-decoration: none; border-radius: 4px; font-size: 14px; display: inline-block; }
        .btn-kembali { background: #286ea7; color: white; margin-bottom: 15px; }
        .btn-kembali:hover { background: #1f5785; }
        .btn-filter { background: #28a745; color: white; margin-left: 10px; }
        .btn-filter:hover { background: #218838; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.15); }
        table { width: 100%; border-collapse: collapse; text-align: center; }
        table th { background: #343a40; color: white; padding: 10px; font-size: 14px; }
        table td { padding: 8px; border-bottom: 1px solid #ddd; font-size: 14px; }
        table tr:hover { background: #f2f2f2; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; color: white; }
        .bg-danger { background: #dc3545; }
        .bg-success { background: #28a745; }
        .bg-warning { background: #ffc107; color: black; }
        .text-center { text-align: center; }
        .filter-form { margin-bottom: 15px; }
        .filter-form input { padding: 5px; margin-right: 5px; }
    </style>
</head>
<body>

<div class="container">

    <h3>Log Aktivitas User</h3>

    <a href="{{ route('dashboard.admin') }}" class="btn btn-kembali">Kembali</a>

    <!-- Form Filter Tanggal -->
    <form method="GET" action="{{ route('admin.log.index') }}" class="filter-form">
        <label>Tanggal Awal: <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}"></label>
        <label>Tanggal Akhir: <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"></label>
        <button type="submit" class="btn btn-filter">Filter</button>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Role</th>
                    <th>Aktivitas</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $key => $log)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $log->user->name ?? '-' }}</td>
                    <td>
                        <span class="badge
                            @if($log->user->role == 'admin') bg-danger
                            @elseif($log->user->role == 'owner') bg-success
                            @elseif($log->user->role == 'petugas') bg-warning
                            @endif">
                            {{ ucfirst($log->user->role ?? '-') }}
                        </span>
                    </td>
                    <td>{{ $log->aktivitas }}</td>
                    <td>{{ $log->waktu_aktivitas->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada aktivitas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
