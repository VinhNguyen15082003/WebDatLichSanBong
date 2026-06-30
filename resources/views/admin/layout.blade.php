<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial;
        }

        /* TOPBAR */
        .topbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* MENU */
        .menu-tabs {
            display: flex;
            gap: 10px;
            background: white;
            padding: 10px;
            border-radius: 12px;
            margin: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .tab {
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            color: #333;
            background: #f1f3f5;
            font-weight: 500;
            transition: all 0.2s;
        }

        .tab:hover {
            background: #e2e6ea;
        }

        .tab.active {
            background: #0b0b2e;
            color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* MAIN */
        .main {
            padding: 20px;
        }

        /* CARD */
        .card-custom {
            border: none;
            border-radius: 15px;
            padding: 20px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: 0.2s;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .card-custom {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-dark {
            background: #000;
            border: none;
        }

        .btn-dark:hover {
            background: #333;
        }

        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>

</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div>
            <b>⚽ Admin Dashboard</b><br>
            <small class="text-muted">Quản lý hệ thống đặt sân</small>
        </div>

        <div>
            <span class="me-3">
                {{ session('admin')->Email ?? 'Admin' }}
            </span>
            <a href="/admin/logout" class="btn btn-danger btn-sm">Đăng xuất</a>
        </div>
    </div>

    <!-- MENU -->
    <div class="menu-tabs">

        <a href="/admin/dashboard" class="tab {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            📊 Tổng quan
        </a>

        <a href="/admin/qlsanbong" class="tab {{ request()->is('admin/qlsanbong') ? 'active' : '' }}">
            🏟 Sân bóng
        </a>

        <a href="/admin/datsan" class="tab {{ request()->is('admin/datsan') ? 'active' : '' }}">
            📅 Đặt chỗ
        </a>

        <a href="/admin/users" class="tab {{ request()->is('admin/users') ? 'active' : '' }}">
            👤 Người dùng
        </a>

    </div>

    <!-- CONTENT -->
    <div class="main">
        @yield('content')
    </div>

</body>

</html>