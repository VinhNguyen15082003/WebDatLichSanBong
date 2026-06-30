<?php

namespace App\Http\Controllers;

use App\Models\NguoiDung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    // Trang chủ
    public function index()
    {
        $sanbong = DB::table('SanBong')
            ->leftJoin('LoaiSan', 'SanBong.MaLoaiSan', '=', 'LoaiSan.MaLoaiSan')
            ->select(
                'SanBong.*',
                'LoaiSan.TenLoaiSan',
                'LoaiSan.SoNguoi'
            )
            ->where('SanBong.TrangThai', 'Hoạt động')
            ->get();

        return view('user.home', compact('sanbong'));
    }

    // Trang chi tiết sân
    public function detail($id)
    {
        $san = DB::table('SanBong')
            ->leftJoin('LoaiSan', 'SanBong.MaLoaiSan', '=', 'LoaiSan.MaLoaiSan')
            ->select(
                'SanBong.*',
                'LoaiSan.TenLoaiSan',
                'LoaiSan.SoNguoi'
            )
            ->where('SanBong.MaSan', $id)
            ->first();

        if (!$san) {
            return redirect('/')->with('error', 'Không tìm thấy sân');
        }

        return view('user.detail', compact('san'));
    }

    // Tìm kiếm
    public function search(Request $request)
    {
        $keyword = $request->keyword;

        $sanbong = DB::table('SanBong')
            ->leftJoin('LoaiSan', 'SanBong.MaLoaiSan', '=', 'LoaiSan.MaLoaiSan')
            ->select(
                'SanBong.*',
                'LoaiSan.TenLoaiSan',
                'LoaiSan.SoNguoi'
            )
            ->where('SanBong.TrangThai', 'Hoạt động')
            ->where(function ($query) use ($keyword) {
                $query->where('SanBong.TenSan', 'like', "%$keyword%")
                      ->orWhere('SanBong.DiaChi', 'like', "%$keyword%");
            })
            ->get();

        return view('user.home', compact('sanbong'));
    }

    // Form đặt sân
    public function formDatSan($id)
    {
        $san = DB::table('SanBong')->where('MaSan', $id)->first();
        return view('user.datsan', compact('san'));
    }

    // LƯU ĐẶT SÂN 
 public function luuDatSan(Request $request)
{
    // Chuẩn hóa format giờ
    $request->merge([
        'GioBatDau' => date('H:i', strtotime($request->GioBatDau)),
        'GioKetThuc' => date('H:i', strtotime($request->GioKetThuc)),
    ]);

    //   Check login
    if (!session()->has('nguoidung')) {
        return redirect('/login')->with('error', 'Vui lòng đăng nhập');
    }

    $user = session('nguoidung');

    //   Lấy sân
    $san = DB::table('SanBong')
        ->where('MaSan', $request->MaSan)
        ->first();

    if (!$san) {
        return back()->with('error', 'Sân không tồn tại');
    }
    // Chuẩn hóa giờ sân
    $san->GioMo = date('H:i', strtotime($san->GioMo));
    $san->GioDong = date('H:i', strtotime($san->GioDong));   
    $today = date('Y-m-d');
    if ($request->NgayDat < $today) {
        return back()->with('error', 'Không thể đặt sân cho ngày trong quá khứ')->withInput();
    }
    //  Check trùng giờ
    $trung = DB::table('datsan')
        ->where('MaSan', $request->MaSan)
        ->where('NgayDat', $request->NgayDat)
        ->where(function ($q) use ($request) {
            $q->whereBetween('GioBatDau', [$request->GioBatDau, $request->GioKetThuc])
              ->orWhereBetween('GioKetThuc', [$request->GioBatDau, $request->GioKetThuc])
              ->orWhere(function ($q2) use ($request) {
                  $q2->where('GioBatDau', '<=', $request->GioBatDau)
                     ->where('GioKetThuc', '>=', $request->GioKetThuc);
              });
        })
        ->exists();

    if ($trung) {
        return back()->with('error', 'Khung giờ đã có người đặt');
    }

    // Check giờ hợp lệ
    if ($request->GioBatDau >= $request->GioKetThuc) {
        return back()->with('error', 'Giờ không hợp lệ');
    }

    if ($request->GioBatDau < $san->GioMo || $request->GioKetThuc > $san->GioDong) {
        return back()->with('error', 'Giờ vượt quá giờ hoạt động');
    }

    //  Tính tiền
    $gioBD = strtotime($request->GioBatDau);
    $gioKT = strtotime($request->GioKetThuc);

    if ($gioBD === false || $gioKT === false) {
        return back()->with('error', 'Giờ đặt không hợp lệ');
    }

    $soGio = max(0, ($gioKT - $gioBD) / 3600);

    if ($soGio <= 0) {
        return back()->with('error', 'Thời gian không hợp lệ');
    }

    $giaThue = is_numeric($san->GiaThue) ? (float) $san->GiaThue : 0;
    $tongTien = $soGio * $giaThue;

    // =====================================================
    //  6. NẾU ONLINE → LƯU TẠM TRÊN DB RỒI ĐI VNPAY
    // =====================================================
    if ($request->PhuongThucThanhToan == 'Online') {

        $maDatSan = DB::table('datsan')->insertGetId([
            'MaNguoiDung' => $user->MaNguoiDung,
            'MaSan' => $request->MaSan,
            'NgayDat' => $request->NgayDat,
            'GioBatDau' => $request->GioBatDau,
            'GioKetThuc' => $request->GioKetThuc,
            'TenNguoiDat' => $request->TenNguoiDat,
            'SoDienThoai' => $request->SoDienThoai,
            'TongTien' => $tongTien,
            'TrangThai' => 'Chưa thanh toán',
        ]);

        DB::table('thanhtoan')->insert([
            'MaDatSan' => $maDatSan,
            'SoTien' => $tongTien,
            'PhuongThuc' => 'Online',
            'TrangThai' => 'Chưa thanh toán',
            'NgayThanhToan' => null,
        ]);

        session(['booking_temp' => [
            'MaDatSan' => $maDatSan,
            'TongTien' => $tongTien,
        ]]);

        Log::info('Chuyen sang VNPay cho MaDatSan: ' . $maDatSan);

        return redirect('/vnpay-payment');
    }

    // =====================================================
    // 👉 7. NẾU TẠI SÂN → LƯU LUÔN
    // =====================================================
    $maDatSan = DB::table('datsan')->insertGetId([
        'MaNguoiDung' => $user->MaNguoiDung,
        'MaSan' => $request->MaSan,
        'NgayDat' => $request->NgayDat,
        'GioBatDau' => $request->GioBatDau,
        'GioKetThuc' => $request->GioKetThuc,
        'TenNguoiDat' => $request->TenNguoiDat,
        'SoDienThoai' => $request->SoDienThoai,
        'TongTien' => $tongTien,
        'TrangThai' => 'Đã đặt'
    ]);

    DB::table('thanhtoan')->insert([
        'MaDatSan' => $maDatSan,
        'SoTien' => $tongTien,
        'PhuongThuc' => 'Tại sân',
        'TrangThai' => 'Chưa thanh toán',
        'NgayThanhToan' => null
    ]);

    Log::info('Dat san thanh cong cho user: ' . $user->MaNguoiDung);

    return redirect('/lich-dat')->with('success', 'Đặt sân thành công!');
}
//thanh toán vnpay
public function vnpay_payment()
{
    $data = session('booking_temp');

    if (!$data) {
        return redirect('/')->with('error', 'Không có dữ liệu thanh toán');
    }

    $vnp_TmnCode = "E7IWFLBW";
    $vnp_HashSecret = "CAWVEVUQ1BM3LTW5JJB1JHFL3427UC3T";
    $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";

    $vnp_Returnurl = url('/vnpay-return');

    $vnp_TxnRef = (string) $data['MaDatSan'];
    $tongTienValue = is_numeric($data['TongTien']) ? (int) $data['TongTien'] : 0;
    $vnp_Amount = $tongTienValue * 100;

    $inputData = [
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => $vnp_TmnCode,
        "vnp_Amount" => $vnp_Amount,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => request()->ip(),
        "vnp_Locale" => "vn",
        "vnp_OrderInfo" => "Thanh toan dat san",
        "vnp_OrderType" => "billpayment",
        "vnp_ReturnUrl" => $vnp_Returnurl,
        "vnp_TxnRef" => $vnp_TxnRef,
    ];

    ksort($inputData);

    $query = "";
    $hashData = "";

    foreach ($inputData as $key => $value) {
        if ($value != "") {
            $hashData .= $key . "=" . urlencode($value) . "&";
            $query .= urlencode($key) . "=" . urlencode($value) . "&";
        }
    }

    // bỏ dấu &
    $hashData = rtrim($hashData, '&');
    $query = rtrim($query, '&');
   
    // 👉 HASH CHUẨN
    $vnp_SecureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

    // 👉 URL
    $vnp_Url = $vnp_Url . "?" . $query . "&vnp_SecureHashType=SHA512&vnp_SecureHash=" . $vnp_SecureHash;
   
    return redirect($vnp_Url);
    
   
}
public function vnpayReturn(Request $request)
{
    $vnp_HashSecret = "CAWVEVUQ1BM3LTW5JJB1JHFL3427UC3T";

    Log::info('VNPAY return payload', [
        'all' => $request->all(),
        'txn_ref' => $request->vnp_TxnRef,
        'response_code' => $request->vnp_ResponseCode,
    ]);

    $inputData = $request->all();

    $vnp_SecureHash = $inputData['vnp_SecureHash'];
    unset($inputData['vnp_SecureHash']);
    unset($inputData['vnp_SecureHashType']);

    ksort($inputData);

    $hashData = "";

    foreach ($inputData as $key => $value) {
        if ($value != "") {
            $hashData .= $key . "=" . urlencode($value) . "&";
        }
    }

    $hashData = rtrim($hashData, '&');

    $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

    // ✅ CHECK CHỮ KÝ
    if ($secureHash !== $vnp_SecureHash) {
        return redirect('/')
            ->with('error', 'Sai chữ ký VNPay');
    }

    // ✅ CHECK KẾT QUẢ
    if ($request->vnp_ResponseCode != '00') {
        return redirect('/')
            ->with('error', 'Thanh toán thất bại');
    }

    $maDatSan = $request->vnp_TxnRef;
    $booking = DB::table('datsan')->where('MaDatSan', $maDatSan)->first();

    if (!$booking) {
        return redirect('/')
            ->with('error', 'Đơn đặt sân không tồn tại');
    }

    DB::table('datsan')
        ->where('MaDatSan', $maDatSan)
        ->update(['TrangThai' => 'Đã đặt']);

    DB::table('thanhtoan')
        ->where('MaDatSan', $maDatSan)
        ->update([
            'TrangThai' => 'Đã thanh toán',
            'NgayThanhToan' => date('Y-m-d H:i:s'),
        ]);

    session()->forget('booking_temp');

    return redirect('/lich-dat')
        ->with('success', 'Thanh toán thành công và đã lưu lịch đặt sân');
}
    // Lịch đặt sân
    public function lichDat()
    {
        if (!session()->has('nguoidung')) {
            return redirect('/login');
        }

        $user = session('nguoidung');

        $lich = DB::table('datsan')
            ->join('SanBong', 'datsan.MaSan', '=', 'SanBong.MaSan')
            ->leftJoin('thanhtoan', 'datsan.MaDatSan', '=', 'thanhtoan.MaDatSan')
            ->where('datsan.MaNguoiDung', $user->MaNguoiDung)
            ->select('datsan.*', 'SanBong.TenSan', 'thanhtoan.PhuongThuc')
            ->orderBy('NgayDat', 'desc')
            ->get();

        return view('user.lichdat', compact('lich'));
    }

    // Hủy lịch
    public function huyDat($id)
    {
        if (!session()->has('nguoidung')) {
            return redirect('/login');
        }

        $user = session('nguoidung');

        DB::table('datsan')
            ->where('MaDatSan', $id)
            ->where('MaNguoiDung', $user->MaNguoiDung)
            ->update([
                'TrangThai' => 'Đã hủy'
            ]);

        return back()->with('success', '✅ Đã hủy lịch thành công');
    }

    // Chi tiết sân
    public function chiTietSan($id)
    {
        $san = DB::table('SanBong')
            ->leftJoin('LoaiSan', 'SanBong.MaLoaiSan', '=', 'LoaiSan.MaLoaiSan')
            ->where('SanBong.MaSan', $id)
            ->select('SanBong.*', 'LoaiSan.TenLoaiSan', 'LoaiSan.SoNguoi')
            ->first();

        return view('user.chitietsan', compact('san'));
    }

    // Profile
    public function profile()
{
    $user = session('nguoidung');

    return view('user.profile', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = NguoiDung::find(session('nguoidung')->MaNguoiDung);

    $user->TenNguoiDung = $request->TenNguoiDung;
    $user->Email = $request->Email;
    $user->SoDienThoai = $request->SoDienThoai;

    // nếu có nhập mật khẩu mới
    if ($request->MatKhau) {
        $user->MatKhau = Hash::make($request->MatKhau);
    }

    $user->save();

    // cập nhật lại session
    session(['nguoidung' => $user]);

    return back()->with('success', 'Cập nhật thành công');
}

    
}