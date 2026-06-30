@extends('admin.layout')

@section('content')

<h4 class="mb-1">Quản lý sân bóng</h4>
<p class="text-muted">Thêm, sửa, xóa các sân bóng</p>

<div class="card-custom p-4">

    <h5 class="mb-4">Thêm sân mới</h5>

    <form action="/admin/qlsanbong/store" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Tên sân *</label>
                <input type="text" name="TenSan" class="form-control" placeholder="Sân bóng ABC" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Địa điểm *</label>
                <input type="text" name="DiaChi" class="form-control" placeholder="Quận 1, TP.HCM" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Loại sân</label>
                <select name="MaLoaiSan" class="form-control">
                    <option value="">-- Chọn loại sân --</option>
                    @foreach($loaiSan as $ls)
                        <option value="{{ $ls->MaLoaiSan }}">
                            {{ $ls->TenLoaiSan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Mặt sân</label>
                <input type="text" name="MatSan" class="form-control" placeholder="Cỏ nhân tạo">
            </div>

            <div class="col-md-6">
                <label class="form-label">Giá thuê/giờ (VNĐ) *</label>
                <input type="number" name="GiaThue" class="form-control" placeholder="250000" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Hình ảnh</label>
                <input type="file" name="HinhAnh" class="form-control" accept="image/*" onchange="previewImage(event)">
                
                <img id="preview" src="" 
                     style="margin-top:10px; max-width:150px; display:none; border-radius:8px;">
            </div>

            <div class="col-md-6">
                <label class="form-label">Giờ mở cửa</label>
                <input type="time" name="GioMo" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Giờ đóng cửa</label>
                <input type="time" name="GioDong" class="form-control">
            </div>

            
            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="MoTa" class="form-control" rows="3" placeholder="Mô tả chi tiết..."></textarea>
            </div>

           
            <div class="col-12">
                <label class="form-label">Tiện ích</label>
                <input type="text" name="TienIch" class="form-control" placeholder="Đèn, WC, bãi xe...">
            </div>

            
            <div class="col-12">
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="TrangThai" checked>
                    <label class="form-check-label">Sân đang hoạt động</label>
                </div>
            </div>

        </div>

        
        <div class="mt-4 text-end">
            <a href="/admin/qlsanbong" class="btn btn-light">Hủy</a>
            <button class="btn btn-dark px-4">Thêm sân</button>
        </div>

    </form>

</div>


<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>



@endsection