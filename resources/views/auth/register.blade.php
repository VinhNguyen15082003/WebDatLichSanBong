<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f9b0f, #56ab2f);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 400px;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .logo {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo h4 {
            font-weight: bold;
            color: #ffffff;
        }

        .btn-login {
            background: #0f9b0f;
            color: white;
            border-radius: 10px;
        }

        .btn-login:hover {
            background: #0c7c0c;
        }
    </style>
</head>

<body>

    <div>
        {{-- LOGO --}}
        <div class="logo text-center text-white mb-3">
            <h4>⚽ Đặt Sân Bóng</h4>
            <small>Đặt sân dễ dàng - Chơi thoải mái</small>
        </div>

        {{-- FORM --}}
        <div class="login-box">

            <h5 class="text-center mb-3">Đăng Ký</h5>

            <form method="POST" action="/register">
                @csrf
                <div class="mb-3">
                    <label>Họ và tên</label>
                    <input type="text" name="TenNguoiDung" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="Email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Mật khẩu</label>
                    <input type="password" name="MatKhau" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Số điện thoại</label>
                    <input type="text" name="SoDienThoai" class="form-control" required>
                </div>

                <button class="btn btn-login w-100">Đăng ký</button>

                <p class="text-center mt-3">
                    Đã có tài khoản?
                    <a href="/login" class="text-success">Đăng nhập</a>
                </p>

            </form>
        </div>
    </div>

</body>

</html>