@extends('user.layout')

@section('content')

<style>
    .img-san {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 15px;
    }

    .booking-box {
        border: 1px solid #ddd;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .btn-book {
        background: #0f9b0f;
        color: white;
        border-radius: 10px;
    }

    .time-slot {
        border: 1px solid #ddd;
        padding: 10px;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: 0.2s;
    }

    .time-slot:hover {
        background: #e3f2fd;
    }

    .time-slot.active {
        background: #0d6efd;
        color: white;
    }

    .time-slot.booked {
        background: #ccc;
        color: #666;
        cursor: not-allowed;
        text-decoration: line-through;
    }

    .payment-option.active {
        border: 2px solid #0d6efd;
    }
</style>

<div class="row">

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

    {{-- LEFT --}}
    <div class="col-md-8">

        <img src="{{ asset('uploads/sanbong/' . $san->HinhAnh) }}" class="img-san mb-3">

        <h3 class="text-success">⚽ {{ $san->TenSan }}</h3>

        <p><b>Loại sân:</b> {{ $san->TenLoaiSan }}</p>
        <p><b>Số người:</b> {{ $san->SoNguoi }}</p>
        <p><b>Địa chỉ:</b> {{ $san->DiaChi ?? 'Chưa có' }}</p>
        <p><b>Giá:</b> {{ number_format($san->GiaThue ?? 0) }} VNĐ / giờ</p>
        <p><b>Giờ hoạt động:</b> {{ $san->GioMo }} - {{ $san->GioDong }}</p>
        <p><b>Mô tả:</b> {{ $san->MoTa ?? 'Chưa có' }}</p>

    </div>

    {{-- RIGHT --}}
    <div class="col-md-4">
        <div class="booking-box">

            <h5>📅 Đặt sân</h5>

            <form action="/luu-dat-san" method="POST">
                @csrf

                <input type="hidden" name="MaSan" value="{{ $san->MaSan }}">

                {{-- CHỌN NGÀY --}}
                <label>Chọn ngày</label>
                <input type="date" name="NgayDat" class="form-control mb-2" value="{{ old('NgayDat') }}" required>

                {{-- CHỌN KHUNG GIỜ --}}
                <label class="fw-bold mt-2">Chọn khung giờ</label>

                <div class="row">
                    @php
                        $start = strtotime($san->GioMo);
                        $end = strtotime($san->GioDong);
                    @endphp

                    @for ($time = $start; $time < $end; $time += 3600)
                        @php
                            $from = date('H:i', $time);
                            $to = date('H:i', $time + 3600);
                            $isBooked = in_array($from, $bookedSlots ?? []);
                        @endphp

                        <div class="col-6 mb-2">
                            <div class="time-slot {{ $isBooked ? 'booked' : '' }}"
                                 data-start="{{ $from }}"
                                 data-end="{{ $to }}">
                                {{ $from }} - {{ $to }}
                            </div>
                        </div>
                    @endfor
                </div>

                {{-- INPUT ẨN --}}
                <input type="hidden" name="GioBatDau" id="gioBatDau">
                <input type="hidden" name="GioKetThuc" id="gioKetThuc">

                {{-- INFO --}}
                <input type="text" name="TenNguoiDat"
                       value="{{ old('TenNguoiDat', session('nguoidung')->TenNguoiDung ?? '') }}"
                       class="form-control mb-2" placeholder="Họ tên" required>

                <input type="text" name="SoDienThoai"
                       value="{{ old('SoDienThoai', session('nguoidung')->SoDienThoai ?? '') }}"
                       class="form-control mb-2" placeholder="SĐT" required>

                <input type="text" id="tongTien" class="form-control mb-2" readonly placeholder="Tổng tiền">

                {{-- THANH TOÁN --}}
                <label class="fw-bold mb-2">Phương thức thanh toán</label>

                <div class="row">
                    <div class="col-6">
                        <label class="card p-2 text-center payment-option {{ old('PhuongThucThanhToan', 'Tại sân') == 'Tại sân' ? 'active' : '' }}">
                            <input type="radio" name="PhuongThucThanhToan" value="Tại sân" {{ old('PhuongThucThanhToan', 'Tại sân') == 'Tại sân' ? 'checked' : '' }}>
                            <div>🏟</div>
                            <small>Tại sân</small>
                        </label>
                    </div>

                    <div class="col-6">
                        <label class="card p-2 text-center payment-option {{ old('PhuongThucThanhToan') == 'Online' ? 'active' : '' }}">
                            <input type="radio" name="PhuongThucThanhToan" value="Online" {{ old('PhuongThucThanhToan') == 'Online' ? 'checked' : '' }}>
                            <div>💳</div>
                            <small>Online</small>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-book w-100 mt-3">⚡ Đặt ngay</button>

            </form>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
const gia = {{ $san->GiaThue ?? 0 }};
const slots = document.querySelectorAll('.time-slot');

let selected = [];

slots.forEach(slot => {
    if (slot.classList.contains('booked')) return;

    slot.addEventListener('click', () => {
        let start = slot.dataset.start;

        if (selected.includes(start)) {
            selected = selected.filter(s => s !== start);
            slot.classList.remove('active');
        } else {
            selected.push(start);
            slot.classList.add('active');
        }

        selected.sort();

        if (selected.length > 0) {
            document.getElementById('gioBatDau').value = selected[0];

            let last = selected[selected.length - 1];
            let endTime = new Date("1970-01-01T" + last);
            endTime.setHours(endTime.getHours() + 1);

            let end = endTime.toTimeString().slice(0,5);
            document.getElementById('gioKetThuc').value = end;

            let total = selected.length * gia;
            document.getElementById('tongTien').value = total.toLocaleString() + " VNĐ";
        } else {
            document.getElementById('gioBatDau').value = '';
            document.getElementById('gioKetThuc').value = '';
            document.getElementById('tongTien').value = '';
        }
    });
});

document.querySelector('form').addEventListener('submit', function (e) {
    if (!document.getElementById('gioBatDau').value) {
        alert("⛔ Vui lòng chọn khung giờ");
        e.preventDefault();
    }
});

const options = document.querySelectorAll('.payment-option');

options.forEach(option => {
    option.addEventListener('click', () => {
        options.forEach(o => o.classList.remove('active'));
        option.classList.add('active');
    });
});
</script>

@endsection