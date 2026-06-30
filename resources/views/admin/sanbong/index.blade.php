@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>🏟 Quản lý sân bóng</h4>

    <a href="/admin/qlsanbong/create" class="btn btn-dark">
        ➕ Thêm sân mới
    </a>
</div>

<div class="row">
    @foreach($data as $item)
        <div class="col-md-4 mb-4">

            <div class="card border-0 shadow rounded-4 overflow-hidden">

                
                <div class="position-relative bg-light d-flex align-items-center justify-content-center"
                     style="height:200px;">

                    @if($item->HinhAnh)
                        <img src="{{ asset('uploads/sanbong/' . $item->HinhAnh) }}"
                             style="width:100%; height:100%; object-fit:cover;">
                    @else
                        <i class="bi bi-image" style="font-size:60px; color:#ccc;"></i>
                    @endif

                   
                </div>

                <div class="card-body">

                    
                    <h5 class="fw-bold mb-3">
                        {{ $item->TenSan }}
                    </h5>

                    
                    <p class="mb-1 text-muted">
                        📍 {{ $item->DiaChi }}
                    </p>

                    
                    <p class="mb-1">
                        🌱 {{ $item->TenLoaiSan }}
                    </p>

                    
                    <p class="mb-1">
                        🕒 
                        @if($item->GioMo && $item->GioDong)
                            {{ $item->GioMo }} - {{ $item->GioDong }}
                        @else
                            Chưa cập nhật
                        @endif
                    </p>

                    
                    <p class="text-success fw-bold">
                        {{ number_format($item->GiaThue) }}đ/giờ
                    </p>

                    
                    <div class="mt-3">

                        <div class="d-flex gap-2 mb-2">
                            <a href="/admin/qlsanbong/edit/{{ $item->MaSan }}"
                               class="btn btn-outline-secondary w-50">
                                ✏️ Sửa
                            </a>

                            
                            <a 
                               class="btn {{ $item->TrangThai == 'Hoạt động' ? 'btn-success' : 'btn-warning' }} w-50">
                                {{ $item->TrangThai == 'Hoạt động' ? ' Hoạt động' : 'Bảo trì' }}
                            </a>
                        </div>

                        <a href="/admin/qlsanbong/delete/{{ $item->MaSan }}"
                           onclick="return confirm('Bạn có chắc muốn xóa?')"
                           class="btn btn-danger w-100">
                            🗑 Xóa
                        </a>

                    </div>

                </div>

            </div>

        </div>
    @endforeach
</div>

@endsection