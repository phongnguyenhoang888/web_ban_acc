<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserRegisteredMail;

use Illuminate\Support\Facades\Session;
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

    public function post_regis(RegisterRequest $request)
    {
      //  dd($request->all()); 
        
      $user =  User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password), // mã hóa mật khẩu\
            'role' => 1 
            // 1 la user 0 admin 
        ]);
        $_mail = [
        'subject' => 'Thông báo đăng ký mới',
        'user'    => $user
        ];
        // gửi mail khi đăng kí thành công
          Mail::to($user->email)->send(new UserRegisteredMail($_mail));
       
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
         $remember = false;

        if($request->rememberMe){
            $remember = true;
        }
        if (Auth::attempt($data_login, $remember)) {
            $user = Auth::user();
            
            // Session::put('user_name', $user->name);
            // Session::put('role', $user->role);

            $request->session()->regenerate(); // Ngăn session hijack

            if ($user->role == 0) {
                return redirect('/Admin/Dashcode');

            }if($user->role == 1 ){
                 return redirect('/Fe/home');
            }
             else {
                return redirect('/user/login')->with('error', 'Bạn không có quyền truy cập!');
            }
        }else{
            return redirect('/user/login')->with('error', 'Sai mk or Tai Khoan');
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
