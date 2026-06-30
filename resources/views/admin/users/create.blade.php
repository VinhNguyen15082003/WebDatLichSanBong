<form action="/admin/users/store" method="POST">
@csrf

<input name="TenNguoiDung" class="form-control mb-2" placeholder="Tên">

<input name="Email" class="form-control mb-2" placeholder="Email">

<input name="MatKhau" class="form-control mb-2" placeholder="Mật khẩu">
<input name="SoDienThoai" class="form-control mb-2" placeholder="SĐT">


<button class="btn btn-primary">Thêm</button>

</form>