<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #e6f0ec, #f8f9fa);
            font-family: 'Segoe UI', sans-serif;
        }

        .login-box {
            max-width: 420px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo span {
            font-size: 24px;
            font-weight: bold;
        }

        .btn-login {
            background: #0b0b2e;
            color: #fff;
            border-radius: 8px;
        }

        .btn-login:hover {
            background: #000;
        }

        .text-link {
            color: green;
            font-weight: 500;
        }

        .footer-text {
            font-size: 12px;
            text-align: center;
            margin-top: 20px;
            color: gray;
        }
    </style>
</head>
<body>

<div class="logo mt-5">
    <span>⚽ Đặt Sân Bóng</span>
    <div class="text-muted">Đặt sân dễ dàng - Chơi thoải mái</div>
</div>

<div class="login-box">

    <h4 class="text-center mb-3">Đăng nhập</h4>
    <p class="text-center text-muted">Đăng nhập để quản lý hệ thống</p>

    <!-- Hiển thị lỗi -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/admin/login">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
        </div>

        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="password" class="form-control" placeholder="********" required>
        </div>

        <button type="submit" class="btn btn-login w-100">
            → Đăng nhập
        </button>
        <hr>
        <div class="footer-text">
            Bằng việc đăng nhập, bạn đồng ý với điều khoản hệ thống
        </div>

    </form>

</div>

</body>
</html>