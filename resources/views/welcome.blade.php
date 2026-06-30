<h1>Danh sách sân bóng</h1>

@foreach($sanbong as $san)

<div>
    <h3>{{ $san->ten_san }}</h3>
    <p>Giá: {{ $san->gia }}</p>

    <a href="/dat-san/{{ $san->id }}">
        Đặt sân
    </a>
</div>

@endforeach