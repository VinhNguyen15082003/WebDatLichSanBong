<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {font-family: Arial; margin:0; background:#f5f6fa;}
        .header {
            background:white;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }
        .menu {
            margin:20px;
        }
        .menu a {
            margin-right:20px;
            text-decoration:none;
            padding:10px 15px;
            background:#eee;
            border-radius:10px;
        }
        .container {
            padding:20px;
        }
        .card {
            background:white;
            padding:20px;
            border-radius:15px;
            width:220px;
        }
        .flex {
            display:flex;
            gap:20px;
        }
    </style>
</head>
<body>

<div class="header">
    <div>
        <b>⚽ Admin Dashboard</b><br>
        <small>Quản lý hệ thống đặt sân</small>
    </div>

    <div>
        {{ session('admin')->Email }}
        <a href="/admin/logout" style="color:red; margin-left:10px">Đăng xuất</a>
    </div>
</div>

<div class="menu">
    <a href="#">Tổng quan</a>
    <a href="#">Sân bóng</a>
    <a href="#">Đặt chỗ</a>
    <a href="#">Người dùng</a>
</div>

<div class="container">
    @yield('content')
</div>

</body>
</html>