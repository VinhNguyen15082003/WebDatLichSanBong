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
        <div class="logo text-center text-white mb-3">
            <h4>⚽ Đặt Sân Bóng</h4>
            <small>Đặt sân dễ dàng - Chơi thoải mái</small>
        </div>
        <div class="login-box">

            <h4 class="text-center mb-4">⚽ Đăng nhập</h4>

            {{-- THÔNG BÁO --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="Email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Mật khẩu</label>
                    <input type="password" name="MatKhau" class="form-control" required>
                </div>

                <button class="btn btn-login w-100">Đăng nhập</button>

                <p class="text-center mt-3">
                    Chưa có tài khoản?
                    <a href="/register" class="text-success">Đăng ký</a>
                </p>

            </form>

        </div>
    </div>

</body>

</html>