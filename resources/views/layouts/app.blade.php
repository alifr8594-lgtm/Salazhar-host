<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121826;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(to right, #1abc9c, #16a085);
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 10px 15px;
        }
        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        .card {
            background-color: #1e293b;
            border-radius: 15px;
            border: none;
            margin-bottom: 20px;
            color: #e0e0e0;
        }
        .card-header {
            background: linear-gradient(to right, #1abc9c, #16a085);
            border-radius: 15px 15px 0 0 !important;
            padding: 15px;
        }
        .btn-primary {
            background: linear-gradient(to right, #1abc9c, #16a085);
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0,0,0,0.15);
        }
        .calendar-day {
            height: 60px;
            width: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .calendar-day.today {
            background-color: #1abc9c;
            color: white;
            font-weight: bold;
        }
        .calendar-day.selected {
            background-color: #16a085;
            color: white;
        }
        .calendar-day.not-today {
            color: #8892b0;
        }
        .attendance-status {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .status-present {
            background-color: #2ecc71;
        }
        .status-late {
            background-color: #f39c12;
        }
        .status-absent {
            background-color: #e74c3c;
        }
        .app-footer {
            background: linear-gradient(to right, #1abc9c, #16a085);
            padding: 15px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 1000;
        }
        .footer-nav {
            display: flex;
            justify-content: space-around;
            max-width: 600px;
            margin: 0 auto;
        }
        .footer-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 0.8rem;
        }
        .footer-item.active {
            color: #fff;
            font-weight: bold;
        }
        .footer-icon {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        @yield('content')
    </div>

    <div class="app-footer">
        <div class="footer-nav">
            <a href="{{ route('home') }}" class="footer-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="footer-icon">🏠</i>
                <span>Home</span>
            </a>
            <a href="{{ route('jadwal') }}" class="footer-item {{ request()->routeIs('jadwal') ? 'active' : '' }}">
                <i class="footer-icon">📅</i>
                <span>Jadwal</span>
            </a>
            <a href="{{ route('riwayat') }}" class="footer-item {{ request()->routeIs('riwayat') ? 'active' : '' }}">
                <i class="footer-icon">📄</i>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('rekap') }}" class="footer-item {{ request()->routeIs('rekap') ? 'active' : '' }}">
                <i class="footer-icon">📊</i>
                <span>Rekap</span>
            </a>
            <a href="{{ route('profile') }}" class="footer-item {{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="footer-icon">👤</i>
                <span>Profile</span>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>