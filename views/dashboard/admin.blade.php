<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            background: #1e293b;
            color: white;
            min-height: 100vh;
        }

        .sidebar .nav-link {
            color: white;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .sidebar .nav-link:hover {
            background: #334155;
        }

     
        .header {
            background: #0f172a;
            color: white;
            padding: 15px;
        }

   
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }

        .logout-btn {
            background: #ef4444;
            border: none;
            color: white;
        }

        .logout-btn:hover {
            background: #dc2626;
        }
    </style>
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="sidebar p-3 col-2">
        <h4 class="text-center mb-4">Admin Panel</h4>
        <nav class="nav flex-column">
            <a href="{{ route('admin.kendaraan.index') }}" class="nav-link">Kelola Kendaraan</a>
            <a href="{{ route('admin.area.index') }}" class="nav-link"> Kelola Area Parkir</a>
            <a href="{{ route('admin.tarif.index') }}" class="nav-link"> Kelola Tarif</a>
            <a href="{{ route('admin.users.index') }}" class="nav-link"> Kelola Users</a>
            <a href="{{ route('admin.log.index') }}" class="nav-link"> Log Aktivitas</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn logout-btn w-100">Logout</button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <div class="header mb-4 rounded">
            <h2>Dashboard Admin</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.kendaraan.index') }}" class="text-decoration-none">
                    <div class="card p-4 text-center">
                        
                        <h5 class="card-title">Kelola Kendaraan</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.area.index') }}" class="text-decoration-none">
                    <div class="card p-4 text-center">
                       
                        <h5 class="card-title">Kelola Area Parkir</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.tarif.index') }}" class="text-decoration-none">
                    <div class="card p-4 text-center">
                        
                        <h5 class="card-title">Kelola Tarif</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.log.index') }}" class="text-decoration-none">
                    <div class="card p-4 text-center">
                        
                        <h5 class="card-title">Log Aktivitas</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                    <div class="card p-4 text-center">
                       
                        <h5 class="card-title"> Kelola Users</h5>
                    </div>
                </a>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
