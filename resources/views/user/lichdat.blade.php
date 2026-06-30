@extends('user.layout')

@section('content')

    <h4 class="mb-4">📅 Lịch đặt sân của bạn</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-success">
            <tr>
                <th>Sân</th>
                <th>Ngày</th>
                <th>Khung giờ đặt sân</th>
                <th>Tổng tiền</th>
                <th>Phương thức thanh toán</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>

        <tbody>
            @foreach($lich as $item)
                <tr>
                    <td>{{ $item->TenSan }}</td>
                    <td>{{ $item->NgayDat }}</td>
                    <td>
                        @php
                            $start = strtotime($item->GioBatDau);
                            $end = strtotime($item->GioKetThuc);
                        @endphp
                        @for ($t = $start; $t < $end; $t += 3600)
                            <div>{{ date('H:i', $t) }} - {{ date('H:i', $t + 3600) }}</div>
                        @endfor
                    </td>
                    <td>{{ number_format($item->TongTien) }} VNĐ</td>
                    <td>{{ $item->PhuongThuc ?? 'Chưa xác định' }}</td>


                    {{-- TRẠNG THÁI --}}
                    <td>
                        @if($item->TrangThai == 'Đã đặt')
                            <span class="badge bg-success">Đã đặt</span>
                        @elseif($item->TrangThai == 'Đã hủy')
                            <span class="badge bg-danger">Đã hủy</span>
                        @else
                            <span class="badge bg-secondary">{{ $item->TrangThai }}</span>
                        @endif
                    </td>

                    {{-- HÀNH ĐỘNG --}}
                    <td>
                        @if($item->TrangThai == 'Đã đặt')
                            <a href="/huy-dat/{{ $item->MaDatSan }}" class="btn btn-danger btn-sm"
                                onclick="return confirm('Bạn có chắc muốn hủy lịch này?')">
                                ❌ Hủy
                            </a>

                        @elseif($item->TrangThai == 'Đã duyệt')
                            <span class="badge bg-success">✔ Đã duyệt</span>

                        @elseif($item->TrangThai == 'Đã hủy')
                            <span class="text-muted">--</span>

                        @else
                            <span class="text-secondary">Không xác định</span>
                        @endif
                    </td>

                </tr>
            @endforeach
        </tbody>

    </table>

@endsection