    @extends('admin.layout')

    @section('content')

    <h4 class="mb-1">Tổng quan hệ thống</h4>
    <p class="text-muted">Thống kê và số liệu quan trọng</p>

   <div class="row mt-4 g-4">

   
    <div class="col-md-3">
        <a href="/admin/qlsanbong" style="text-decoration: none; color: inherit;">
            <div class="card-custom">
                <div class="d-flex justify-content-between">
                    <span>Tổng số sân</span>
                    <span>🏟</span>
                </div>
                <h2 class="mt-3">{{ $tongSan }}</h2>
                <small class="text-muted">Quản lý sân bóng</small>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="/admin/qldatcho" style="text-decoration: none; color: inherit;">
            <div class="card-custom">
                <div class="d-flex justify-content-between">
                    <span>Tổng đặt chỗ</span>
                    <span>📅</span>
                </div>
                <h2 class="mt-3">{{ $tongDat }}</h2>
                <small class="text-muted">Lịch đặt sân</small>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="/admin/users" style="text-decoration: none; color: inherit;">
            <div class="card-custom">
                <div class="d-flex justify-content-between">
                    <span>Tổng người dùng</span>
                    <span>👤</span>
                </div>
                <h2 class="mt-3">{{ $tongUser }}</h2>
                <small class="text-muted">Quản lý user</small>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <div class="card-custom">
            <div class="d-flex justify-content-between">
                <span>Doanh thu</span>
                <span>💰</span>
            </div>
            <h2 class="mt-3 text-success">
                {{ number_format($doanhThu) }}đ
            </h2>
            <small class="text-muted">Tổng doanh thu</small>
        </div>
    </div>

</div>

    <div class="row mt-4 g-4">

        <div class="col-md-6">
            <div class="card-custom">
                <h6>🏆 Sân được đặt nhiều nhất</h6>

                <div class="mt-3">
                    <b>{{ $tenSanNhieuNhat ?? 'Chưa có dữ liệu' }}</b>
                    <div class="text-muted">{{ $soLuotDatNhieuNhat ?? 0 }} lượt đặt</div>
                </div>

                <div class="text-end text-success mt-3">
                    {{ number_format($doanhThuSanNhieuNhat ?? 0) }}đ
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-custom">
                <h6>📊 Hoạt động hôm nay</h6>

                <div class="d-flex justify-content-between mt-3">
                    <span>Số lượt đặt hôm nay</span>
                    <b>{{ $datHomNay ?? 0 }}</b>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <span>Doanh thu hôm nay</span>
                    <b class="text-success">{{ number_format($doanhThuHomNay ?? 0) }}đ</b>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <span>Trạng thái hệ thống</span>
                    <span class="badge bg-success">Hoạt động tốt</span>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <span>Trạng thái hệ thống</span>
                    <span class="badge bg-success">Hoạt động tốt</span>
                </div>
            </div>
        </div>

    </div>

    @endsection