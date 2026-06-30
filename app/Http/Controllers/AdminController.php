<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\SanBong;
use App\Models\LoaiSan;
use App\Models\DatSan;
use App\Models\NguoiDung;
use App\Models\ThanhToan;

class AdminController extends Controller
{
    // ================= LOGIN =================

    public function login()
    {
        return view('admin.login');
    }

    public function checkLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('Email', $request->email)
                      ->where('MatKhau', $request->password)
                      ->first();

        if ($admin) {
            session(['admin' => $admin]);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Sai email hoặc mật khẩu');
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/admin/login');
    }

    // ================= DASHBOARD =================

    public function dashboard()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/login');
        }

        $tongSan = SanBong::count();
        $tongLoaiSan = LoaiSan::count();
        $tongDat = DatSan::count();
        $tongUser = NguoiDung::count();
        $doanhThu = ThanhToan::sum('SoTien');

        // Sân được đặt nhiều nhất
        $sanDatNhieuNhat = DatSan::select('MaSan', DB::raw('COUNT(*) as so_luot_dat'))
            ->groupBy('MaSan')
            ->orderBy('so_luot_dat', 'desc')
            ->first();

        $tenSanNhieuNhat = null;
        $soLuotDatNhieuNhat = 0;
        $doanhThuSanNhieuNhat = 0;

        if ($sanDatNhieuNhat) {
            $san = SanBong::find($sanDatNhieuNhat->MaSan);
            $tenSanNhieuNhat = $san ? $san->TenSan : 'Không xác định';
            $soLuotDatNhieuNhat = $sanDatNhieuNhat->so_luot_dat;

            // Tính doanh thu của sân này
            $doanhThuSanNhieuNhat = DatSan::where('MaSan', $sanDatNhieuNhat->MaSan)
                ->whereHas('thanhtoan', function($query) {
                    $query->where('TrangThai', 'Đã thanh toán');
                })
                ->sum('TongTien');
        }

        // Hoạt động hôm nay
        $today = now()->toDateString();
        $datHomNay = DatSan::whereDate('NgayDat', $today)->count();
        $doanhThuHomNay = ThanhToan::whereDate('NgayThanhToan', $today)->sum('SoTien');
        // $userDangKyHomNay = NguoiDung::whereDate('created_at', $today)->count(); // Bảng NguoiDung không có cột created_at

        return view('admin.dashboard', compact(
            'tongSan',
            'tongLoaiSan',
            'tongDat',
            'tongUser',
            'doanhThu',
            'tenSanNhieuNhat',
            'soLuotDatNhieuNhat',
            'doanhThuSanNhieuNhat',
            'datHomNay',
            'doanhThuHomNay'
            // 'userDangKyHomNay'
        ));
    }

    // ================= SÂN BÓNG =================

    // Danh sách 
    public function sanbong()
    {
        $data = SanBong::leftJoin('LoaiSan', 'SanBong.MaLoaiSan', '=', 'LoaiSan.MaLoaiSan')
            ->select(
                'SanBong.*',
                'LoaiSan.MaLoaiSan',
                'LoaiSan.TenLoaiSan'
            )
            ->get();

        return view('admin.sanbong.index', compact('data'));
    }

    // Form thêm
    public function createSan()
    {
        $loaiSan = LoaiSan::all();
        return view('admin.sanbong.create', compact('loaiSan'));
    }

    // Lưu thêm
    public function storeSan(Request $req)
    {
        $fileName = null;

        if ($req->hasFile('HinhAnh') && $req->file('HinhAnh')->isValid()) {
            $file = $req->file('HinhAnh');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/sanbong'), $fileName);
        }

        SanBong::create([
            'TenSan' => $req->TenSan,
            'DiaChi' => $req->DiaChi,
            'MaLoaiSan' => $req->MaLoaiSan,
            'MatSan' => $req->MatSan,
            'GiaThue' => $req->GiaThue,
            'GioMo' => $req->GioMo,
            'GioDong' => $req->GioDong,
            'MoTa' => $req->MoTa,
            'TienIch' => $req->TienIch,
            'TrangThai' => $req->TrangThai ? 'Hoạt động' : 'Bảo trì',
            'HinhAnh' => $fileName
        ]);

        return redirect('/admin/qlsanbong')->with('success', 'Thêm thành công');
    }

    // Form sửa
    public function editSan($id)
    {
        $san = SanBong::findOrFail($id);
        $loaiSan = LoaiSan::all();

        return view('admin.sanbong.edit', compact('san', 'loaiSan'));
    }

    // Cập nhật
    public function updateSan(Request $req, $id)
    {
        $san = SanBong::findOrFail($id);

        $fileName = $san->HinhAnh;

        if ($req->hasFile('HinhAnh') && $req->file('HinhAnh')->isValid()) {

            if ($san->HinhAnh && file_exists(public_path('uploads/sanbong/' . $san->HinhAnh))) {
                unlink(public_path('uploads/sanbong/' . $san->HinhAnh));
            }

            $file = $req->file('HinhAnh');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/sanbong'), $fileName);
        }

        $san->update([
            'TenSan' => $req->TenSan,
            'DiaChi' => $req->DiaChi,
            'MaLoaiSan' => $req->MaLoaiSan,
            'MatSan' => $req->MatSan,
            'GiaThue' => $req->GiaThue,
            'GioMo' => $req->GioMo,
            'GioDong' => $req->GioDong,
            'MoTa' => $req->MoTa,
            'TienIch' => $req->TienIch,
            'TrangThai' => $req->TrangThai ? 'Hoạt động' : 'Bảo trì',
            'HinhAnh' => $fileName
        ]);

        return redirect('/admin/qlsanbong')->with('success', 'Cập nhật thành công');
    }

    // Xóa
    public function deleteSan($id)
    {
        $san = SanBong::findOrFail($id);

        if ($san->HinhAnh && file_exists(public_path('uploads/sanbong/' . $san->HinhAnh))) {
            unlink(public_path('uploads/sanbong/' . $san->HinhAnh));
        }

        $san->delete();

        return redirect('/admin/qlsanbong')->with('success', 'Xóa thành công');
    }

    // Toggle trạng thái
    public function toggleTrangThai($id)
    {
        $san = SanBong::findOrFail($id);

        $san->TrangThai = ($san->TrangThai == 'Hoạt động') 
            ? 'Bảo trì' 
            : 'Hoạt động';

        $san->save();

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái');
    }

    // ================= NGƯỜI DÙNG =================

    public function users()
    {
        $users = NguoiDung::all();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $req)
    {
        NguoiDung::create([
            'TenNguoiDung' => $req->TenNguoiDung,
            'Email' => $req->Email,
            'MatKhau' => $req->MatKhau,
            'SoDienThoai' => $req->SoDienThoai,
            'TrangThai' => $req->TrangThai ?? 'Hoạt động'
        ]);

        return redirect('/admin/users')->with('success', 'Thêm thành công');
    }

    public function editUser($id)
    {
        $user = NguoiDung::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $req, $id)
    {
        $user = NguoiDung::findOrFail($id);

        $user->update([
            'TenNguoiDung' => $req->TenNguoiDung,
            'Email' => $req->Email,
            'SoDienThoai' => $req->SoDienThoai,
            'TrangThai' => $req->TrangThai ?? 'Hoạt động'
        ]);

        return redirect('/admin/users')->with('success', 'Cập nhật thành công');
    }

    public function deleteUser($id)
    {
        NguoiDung::destroy($id);
        return redirect('/admin/users')->with('success', 'Xóa thành công');
    }


    // ================= ĐẶT SÂN =================
public function adminDatSan(Request $request)
    {
        $query = DatSan::with(['san', 'nguoiDung', 'thanhtoan']);

        
        if ($request->filled('ngay')) {
            $query->whereDate('NgayDat', $request->ngay);
        }

         
        if ($request->filled('trangthai')) {
            $query->where('TrangThai', $request->trangthai);
        }
         if ($request->filled('giodat')) {
            $query->where('GIoDat', $request->giodat);
        }

        
        $datsan = $query->orderBy('NgayDat', 'desc')
                        ->orderBy('GioBatDau', 'desc')
                        ->paginate(10);

        
        return view('admin.datsan.index', compact('datsan'));
    }

    
    public function updateTrangThai(Request $request, $id)
    {
        $request->validate([
            'TrangThai' => 'required'
        ]);

        $datsan = DatSan::findOrFail($id);

        $datsan->TrangThai = $request->TrangThai;
        $datsan->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công');
    }

  
    public function deleteDatSan($id)
    {
        $datsan = DatSan::findOrFail($id);
        $datsan->delete();

        return redirect()->back()->with('success', 'Đã xóa lịch đặt');
    }

 
    public function showDatSan($id)
    {
        $datsan = DatSan::with(['san', 'nguoiDung'])->findOrFail($id);

        return view('admin.datsan.show', compact('datsan'));
    }

}