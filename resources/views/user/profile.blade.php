@extends('user.layout')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">

        <div class="col-md-6">
            <div class="card shadow">

                <div class="card-header">
                    <h4>👤 Thông tin cá nhân</h4>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="/profile/update" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Họ tên</label>
                            <input type="text" name="TenNguoiDung" 
                                   class="form-control"
                                   value="{{ $user->TenNguoiDung }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="Email" 
                                   class="form-control"
                                   value="{{ $user->Email }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Số điện thoại</label>
                            <input type="text" name="SoDienThoai" 
                                   class="form-control"
                                   value="{{ $user->SoDienThoai }}">
                        </div>

                        <div class="mb-3">
                            <label>Mật khẩu mới (không bắt buộc)</label>
                            <input type="password" name="MatKhau" 
                                   class="form-control">
                        </div>

                        <button class="btn btn-primary w-100">
                            💾 Cập nhật
                        </button>

                    </form>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection