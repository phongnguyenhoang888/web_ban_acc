<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\MailNotify;
use App\Mail\MailNotifyA;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Http;
use App\Models\product;
class homeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $Data = Product::where('status', 'available')
               ->orderBy('id', 'desc')
               ->paginate(6);

     
    foreach ($Data as $value) {
        $images = json_decode($value->image, true); // chuyển JSON sang mảng
        $value->image = $images[0] ?? 'default.jpg'; // lấy ảnh đầu tiên hoặc ảnh mặc định
    }
        return view('/Fe/home' ,compact('Data'));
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
        try {
            Mail::to($email)->send(new MailNotifyA($data));
            return redirect()->back()->with('success', __('gửi mail thành công .'));
        } catch (Exception $th) {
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
    public function sss_user()
    {
        //

        $data = User::all();
        // dd($data);


        return view('/Admin/quan-ly_user/user', compact('data'));
    }
}
