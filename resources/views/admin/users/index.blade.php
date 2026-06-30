@extends('admin.layout')

@section('content')

<h4>👤 Quản lý người dùng</h4>

<a href="/admin/users/create" class="btn btn-success mb-3">+ Thêm</a>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Email</th>
            <th>Số Điện Thoại</th>
            
            <th></th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->MaNguoiDung }}</td>
            <td>{{ $u->TenNguoiDung }}</td>
            <td>{{ $u->Email }}</td>

            <td>
                {{ $u->SoDienThoai }}
            </td>

          

            <td>
                <a href="/admin/users/edit/{{ $u->MaNguoiDung }}" class="btn btn-warning btn-sm">Sửa</a>
                <a href="/admin/users/delete/{{ $u->MaNguoiDung }}"
                   onclick="return confirm('Xóa?')"
                   class="btn btn-danger btn-sm">Xóa</a>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>

@endsection