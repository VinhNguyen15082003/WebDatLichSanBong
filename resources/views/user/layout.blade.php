{{-- NAVBAR --}}
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt sân bóng</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success py-3">
        <div class="container-fluid px-4">

            {{-- LOGO --}}
            <a class="navbar-brand fw-bold" href="/">⚽ Đặt Sân Bóng</a>

            {{-- USER --}}
            <div class="d-flex align-items-center gap-3">

                @if(session('nguoidung'))

                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                            👤 {{ session('nguoidung')->TenNguoiDung }}
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/profile">🧾 Thông tin cá nhân</a></li>
                            <li><a class="dropdown-item" href="/lich-dat">📅 Lịch đặt sân</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="/logout">🚪 Đăng xuất</a></li>
                        </ul>
                    </div>

                @else

                    <a href="/login" class="btn btn-light btn-sm">Đăng nhập</a>
                    <a href="/register" class="btn btn-outline-light btn-sm">Đăng ký</a>

                @endif

            </div>

        </div>
    </nav>
    {{-- HERO + SEARCH --}}
    <div class="hero">
        <div class="container text-center text-white">
            <h1 class="fw-bold">Tìm Sân Bóng Hoàn Hảo</h1>
            <p>Đặt sân dễ dàng - Chơi thoải mái</p>

            <form action="/search" method="GET" class="search-box">
                <input type="text" name="keyword" placeholder="🔍 Tìm theo tên sân hoặc địa điểm...">
                <button>Tìm</button>
            </form>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="container mt-5">
        @yield('content')
    </div>

</body>

</html>