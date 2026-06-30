@extends('admin.layout')

@section('content')

<h4 class="mb-1">Quản lý sân bóng</h4>
<p class="text-muted">Chỉnh sửa thông tin sân bóng</p>

<div class="card-custom p-4">

    <h5 class="mb-4">Cập nhật sân</h5>

    <form action="/admin/qlsanbong/update/{{ $san->MaSan }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            
            <div class="col-md-6">
                <label class="form-label">Tên sân *</label>
                <input type="text" name="TenSan" class="form-control"
                       value="{{ $san->TenSan }}" required>
            </div>

            
            <div class="col-md-6">
                <label class="form-label">Địa điểm *</label>
                <input type="text" name="DiaChi" class="form-control"
                       value="{{ $san->DiaChi }}" required>
            </div>

            
            <div class="col-md-6">
                <label class="form-label">Loại sân</label>
                <select name="MaLoaiSan" class="form-control">
                    @foreach($loaiSan as $ls)
                        <option value="{{ $ls->MaLoaiSan }}"
                            {{ $san->MaLoaiSan == $ls->MaLoaiSan ? 'selected' : '' }}>
                            {{ $ls->TenLoaiSan }}
                        </option>
                    @endforeach
                </select>
            </div>

            
            <div class="col-md-6">
                <label class="form-label">Mặt sân</label>
                <input type="text" name="MatSan" class="form-control"
                       value="{{ $san->MatSan }}">
            </div>

            
            <div class="col-md-6">
                <label class="form-label">Giá thuê/giờ</label>
                <input type="number" name="GiaThue" class="form-control"
                       value="{{ $san->GiaThue }}">
            </div>

            
            <div class="col-md-6">
                <label class="form-label">Hình ảnh</label>
                <input type="file" name="HinhAnh" class="form-control" onchange="previewImage(event)">

                
                @if($san->HinhAnh)
                    <img id="preview"
                         src="{{ asset('images/' . $san->HinhAnh) }}"
                         style="margin-top:10px; max-width:150px; border-radius:8px;">
                @else
                    <img id="preview"
                         style="margin-top:10px; max-width:150px; display:none;">
                @endif
            </div>

            
            <div class="col-md-6">
                <label class="form-label">Giờ mở cửa</label>
                <input type="time" name="GioMo" class="form-control"
                       value="{{ $san->GioMo }}">
            </div>

            
            <div class="col-md-6">
                <label class="form-label">Giờ đóng cửa</label>
                <input type="time" name="GioDong" class="form-control"
                       value="{{ $san->GioDong }}">
            </div>

            
            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="MoTa" class="form-control" rows="3">{{ $san->MoTa }}</textarea>
            </div>

            
            <div class="col-12">
                <label class="form-label">Tiện ích</label>
                <input type="text" name="TienIch" class="form-control"
                       value="{{ $san->TienIch }}">
            </div>

            <div class="col-12">
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="TrangThai"
                        {{ $san->TrangThai == 'Hoạt động' ? 'checked' : '' }}>
                    <label class="form-check-label">Sân đang hoạt động</label>
                </div>
            </div>

        </div>

        
        <div class="mt-4 text-end">
            <a href="/admin/qlsanbong" class="btn btn-light">Hủy</a>
            <button class="btn btn-dark px-4">Cập nhật</button>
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


<style>
.card-custom {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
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
</style>

@endsection