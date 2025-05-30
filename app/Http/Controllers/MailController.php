<?php

namespace App\Http\Controllers;

use App\Mail\MailNotify;
use App\Mail\MailNotifyA;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
class MailController extends Controller
{
    //
    public function index(){
            $data = [
        'subject' => 'Thư thử nghiệm từ SBAY',
        'content' => 'Đây là nội dung email <strong>đầy đủ</strong> gửi từ hệ thống.',
    ];

    $nameUser =Auth::user();
     $email = $nameUser->email;
    //   dd(vars: $email);
    try{
            Mail::to($email)->send(new MailNotify($data));
              return redirect()->back()->with('success', __('gửi đon hàng thành công .'));
    }catch(Exception $th){
        return response()->json(['sory']);
    }

    }

   


}
