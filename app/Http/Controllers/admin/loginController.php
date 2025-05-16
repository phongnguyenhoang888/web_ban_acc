<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

use function Laravel\Prompts\alert;

class loginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showLoginForm()
    {
        //
        return view('/user/login');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function showRegisterForm()
    {
        return view('/user/register'); // Blade file: resources/views/user/register.blade.php
    }

    public function post_regis(Request $request)
    {


        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password), // mã hóa mật khẩu\
            'role' => 1
        ]);
        // 3. Redirect hoặc thông báo
        return redirect('/user/register')->with('success', 'Đăng ký thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function loginform(Request $request)
    {
        //

        $data_login = [
            'email' => $request->email,
            'password' => $request->password,
        ];
        if (Auth::attempt($data_login)) {
            $user = Auth::user();
            $request->session()->regenerate(); // Ngăn session hijack

            if ($user->role == 0) {
                return redirect('/Admin/Dashcode');
            } else {
                return redirect('/user/login')->with('error', 'Bạn không có quyền truy cập!');
            }
        }
        //dd($request);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
