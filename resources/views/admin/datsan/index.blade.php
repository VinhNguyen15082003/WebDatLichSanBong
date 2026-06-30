@extends('admin.layout')

@section('content')


    <h3 class="mb-4">Quản lý đặt sân</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Sân</th>
                        <th>Người đặt</th>
                        <th>Email</th>
                        <th>SĐT</th>
                        <th>Ngày</th>
                        <th>Giờ đặt</th>
                        <th>Giờ</th>
                        <th>Khung giờ đặt sân</th>
                        <th>Tiền</th>
                        <th>Phương thức thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($datsan as $ds)
                        <tr>
                            <td>{{ $ds->MaDatSan }}</td>

                            <td>{{ $ds->san?->TenSan }}</td>

                            <td>{{ $ds->TenNguoiDat }}</td>

                            <td>{{ $ds->nguoiDung?->Email ?? '---' }}</td>

                            <td>{{ $ds->SoDienThoai }}</td>

                            <td>{{ $ds->NgayDat }}</td>
                            <td>{{ $ds->GIoDat }}</td>

                            <td>
                                @php
                                    $start = strtotime($ds->GioBatDau);
                                    $end = strtotime($ds->GioKetThuc);
                                @endphp
                                @for ($t = $start; $t < $end; $t += 3600)
                                    <div>{{ date('H:i', $t) }} - {{ date('H:i', $t + 3600) }}</div>
                                @endfor
                            </td>

                            <td>{{ number_format($ds->TongTien) }} VNĐ</td>

                            <td>{{ $ds->thanhtoan?->PhuongThuc ?? 'Chưa xác định' }}</td>

                            <td>
                                @if($ds->TrangThai == 'Đã đặt')
                                    <span class="badge bg-success">Đã đặt</span>
                                @elseif($ds->TrangThai == 'Đã duyệt')
                                    <span class="badge bg-primary">Đã duyệt</span>
                                @else
                                    <span class="badge bg-danger">Đã hủy</span>
                                @endif
                            </td>

                            <td>
                                @if($ds->TrangThai == 'Đã đặt')

                                    
                                    <form action="/admin/datsan/update/{{ $ds->MaDatSan }}" method="POST" class="d-inline">
                                        @csrf
                                        <button name="TrangThai" value="Đã duyệt" class="btn btn-warning btn-sm">Duyệt</button>
                                    </form>

                                    
                                    <form action="/admin/datsan/update/{{ $ds->MaDatSan }}" method="POST" class="d-inline">
                                        @csrf
                                        <button name="TrangThai" value="Đã hủy" class="btn btn-danger btn-sm">Hủy</button>
                                    </form>

                                

                                @endif

                                
                                <a href="/admin/datsan/delete/{{ $ds->MaDatSan }}" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Xóa?')">
                                    Xóa
                                </a>
                            </td>
                    @endforeach
                </tbody>

            </table>

            {{ $datsan->links() }}

        </div>
    </div>



@endsection