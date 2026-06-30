<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   
    public function showLogin()
    {
        return view('auth.login');
    }

   
    public function showRegister()
    {
        return view('auth.register');
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        DB::table('nguoidung')->insert([
            'TenNguoiDung' => $request->TenNguoiDung,
            'Email' => $request->Email,
            'MatKhau' => Hash::make($request->MatKhau),
            'SoDienThoai' => $request->SoDienThoai,
        ]);

        return redirect('/login')->with('success', 'Đăng ký thành công');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
       

        $user = DB::table('nguoidung')
            ->where('Email', $request->Email)
            ->first();

        if ($user && Hash::check($request->MatKhau, $user->MatKhau)) {
            
            session(['nguoidung' => $user]);

            
            return redirect('/');
        }

        return back()->with('error', 'Sai email hoặc mật khẩu');
    }

    
    public function logout()
    {
        session()->forget('nguoidung');
        return redirect('/');
    }
}