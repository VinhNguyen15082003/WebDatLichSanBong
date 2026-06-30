@extends('user.layout')

@section('content')

    <h4 class="mb-4">Danh sách sân</h4>

    <div class="row">
        @foreach($sanbong as $item)
            <div class="col-md-4 mb-4">

                <div class="booking-card">

                    {{-- ẢNH --}}
                    <div class="booking-img">
                        <img src="{{ asset('uploads/sanbong/' . $item->HinhAnh) }}">

                        <span class="price">
                            {{ number_format($item->GiaThue) }}đ/giờ
                        </span>
                    </div>

                    {{-- NỘI DUNG --}}
                    <div class="booking-body">

                        <h5>{{ $item->TenSan }}</h5>

                        <p class="text-muted mb-1">
                            📍 {{ $item->DiaChi }}
                        </p>
                        <p class="text-muted mb-1">
                            ⏰ {{ $item->GioMo }} - {{ $item->GioDong }}
                        </p>

                        <p class="small">
                            ⚽ {{ $item->TenLoaiSan }} • {{ $item->SoNguoi }} người
                        </p>

                        <a href="/san/{{ $item->MaSan }}" class="btn btn-outline-success">
                            Xem chi tiết và đặt sân
                        </a>

                    </div>

                </div>

            </div>
        @endforeach
    </div>

@endsection