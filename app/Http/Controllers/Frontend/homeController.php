<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\MailNotify;
use App\Mail\MailNotifyA;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class homeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('/Fe/home');
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function regmaikl(Request $request)
    {
        //
          
        $data = [
        'subject' => 'Thư thử nghiệm từ SBAY',
        'content' => 'Đây là nội dung email <strong>đầy đủ</strong> gửi từ hệ thống.',
    ];
          $email = $request->input('email');
        // dd($email);
         //   dd(vars: $email);
    try{
            Mail::to($email)->send(new MailNotifyA($data));
              return redirect()->back()->with('success', __('gửi mail thành công .'));
    }catch(Exception $th){
        return response()->json(['sory']);
    }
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
