<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jilan Express')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f8f9fe;
        }

        /* Sidebar Styling - ARGON THEME */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #172b4d 0%, #1a3a5c 100%);
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .sidebar .logo {
            padding: 25px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar .logo h3 {
            color: white;
            font-weight: 700;
            margin: 0;
        }

        .sidebar .logo h3 i {
            color: #5e72e4;
        }

        .sidebar .logo p {
            color: #a0aec0;
            font-size: 12px;
            margin: 0;
        }

        .sidebar .nav-link {
            color: #cbd5e0;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(94, 114, 228, 0.2);
            transform: translateX(5px);
            color: white;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(94, 114, 228, 0.4);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 25px;
        }

        hr.text-white-50 {
            border-color: rgba(255,255,255,0.1);
            margin: 15px 20px;
        }

        /* Navbar Styling - ARGON THEME */
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 25px;
        }

        .user-info {
            background: #f8f9fe;
            padding: 8px 15px;
            border-radius: 50px;
        }

        .user-info i {
            color: #5e72e4;
            margin-right: 8px;
        }

        .user-info .badge {
            background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%);
        }

        /* Card Styling - ARGON THEME */
        .card-custom {
            background: white;
            border-radius: 1rem;
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .stat-card {
            background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%);
            color: white;
            border-radius: 1rem;
            padding: 20px;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(94, 114, 228, 0.3);
        }

        .stat-card h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 10px 0 0;
        }

        /* Button Styling - ARGON THEME */
        .btn-primary-custom {
            background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%);
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
        }

        .btn-primary-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(94, 114, 228, 0.4);
            color: white;
        }

        /* Table Styling - ARGON THEME */
        .table-custom {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
        }

        .table-custom thead {
            background: #172b4d;
            color: white;
        }

        .table-custom th {
            padding: 15px;
            font-weight: 600;
        }

        .table-custom td {
            padding: 12px 15px;
            vertical-align: middle;
        }

        /* Badge Styling - ARGON THEME */
        .badge-custom {
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        .badge-delivered { background: #2dce89; color: white; }
        .badge-transit { background: #fb6340; color: white; }
        .badge-pending { background: #ced4da; color: #5e5e5e; }
        .badge-picked { background: #11cdef; color: white; }

        /* Tracking Timeline */
        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            position: relative;
        }

        .timeline-icon {
            width: 50px;
            height: 50px;
            background: #f8f9fe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
            position: relative;
        }

        .timeline-icon.completed {
            background: #5e72e4;
            color: white;
        }

        .timeline-line {
            position: absolute;
            left: 25px;
            top: 50px;
            width: 2px;
            height: calc(100% - 30px);
            background: #ddd;
        }

        /* Footer */
        .footer {
            background: white;
            padding: 20px;
            text-align: center;
            margin-top: 30px;
            border-radius: 1rem;
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar">
                <div class="logo text-center">
                    <h3><i class="fas fa-truck-fast me-2"></i>JilanExpress</h3>
                    <p>Trusted Delivery Service</p>
                </div>

                <nav class="nav flex-column mt-4">
                    @php
                        $user = Auth::user();
                    @endphp

                    @if(in_array($user->role, ['admin', 'manager']))
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    @endif

                    <a href="{{ route('shipments.index') }}" class="nav-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Pengiriman
                    </a>

                    @if(in_array($user->role, ['admin', 'customer']))
                    <a href="{{ route('shipments.create') }}" class="nav-link">
                        <i class="fas fa-plus-circle"></i> Buat Pengiriman
                    </a>
                    @endif

                    <!-- Menu untuk Manager (Laporan) -->
                    @if($user->role == 'manager')
                    <a href="{{ route('manager.laporan') }}" class="nav-link {{ request()->routeIs('manager.laporan*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i> Laporan Keuangan
                    </a>
                    @endif

                    <!-- Menu untuk Admin Stok (Orang Dalam) -->
                    {{-- @if(in_array($user->role, ['admin', 'manager']))
                    <a href="{{ route('admin.stok') }}" class="nav-link {{ request()->routeIs('admin.stok*') ? 'active' : '' }}">
                        <i class="fas fa-warehouse"></i> Kelola Stok
                    </a>
                    @endif --}}

                    <a href="{{ route('tracking.index') }}" class="nav-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                        <i class="fas fa-map-marker-alt"></i> Lacak Paket
                    </a>

                    <hr class="text-white-50 mx-3">

                    <form action="{{ route('logout') }}" method="POST" class="d-block">
                        @csrf
                        <button type="submit" class="nav-link" style="background: none; border: none; width: 100%; text-align: left;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <nav class="navbar-custom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0" style="color: #5e72e4;">
                            <i class="fas fa-truck me-2"></i>
                            @yield('page-title', 'Dashboard')
                        </h5>
                    </div>
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span class="fw-semibold">{{ Auth::user()->name }}</span>
                        <span class="badge ms-2" style="background: #5e72e4;">{{ ucfirst(Auth::user()->role) }}</span>
                    </div>
                </nav>

                <div class="p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert" data-aos="fade-down">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert" data-aos="fade-down">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>

                <div class="footer">
                    <p class="mb-0 text-muted">&copy; {{ date('Y') }} Jilan Express - Solusi Pengiriman Terpercaya</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
    @stack('scripts')
</body>
</html>
