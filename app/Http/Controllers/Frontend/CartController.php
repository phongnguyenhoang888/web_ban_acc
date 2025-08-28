<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\product;
use Illuminate\Http\Request;
use App\Models\Purchase;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        //

        // dd($id);
        $data = product::where('id', $id)->first();
        //dd($data);
        return view('/Fe/thanh_toan', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function buy_cart(Request $request)
    {
        //
        $product = product::findOrFail($request->product_id);
        //dd($product);
    }

    /**
     * Display the specified resource.
     */
    public function checkout(Request $request, $id)
    {
        $user = Auth()->User();
        $product = Product::findOrFail($id);
        //dd($product);
        // Thanh toán bằng số dư
        if ($request->payment_method == 'so_du') {
            if ($user->so_du < $product->price) {
                return back()->with('error', 'Số dư không đủ, vui lòng nạp thêm.');
            }
            $user->so_du -= $product->price;
            $user->save();
        }
        // Tạo đơn hàng / lưu lịch sử mua
       Purchase::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'account_name' => $product->account_name,
            'payment_method' => $request->payment_method,
            'account_password' => $product->password,
            'price' => $product->price, 
        ]);
        //dd($kiemtra);

        // Cập nhật trạng thái sản phẩm
        $product->status = 'sold';
        $product->save();

        return redirect()->back()->with('success', 'Thanh Toán thành công!');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function lich_su_mua_acc()
    {
         $user = auth()->user(); // user hiện tại
        $purchases = Purchase::where('user_id', $user->id)
                         ->with('product') // nếu muốn lấy thông tin product
                         ->orderBy('created_at', 'desc')
                         ->get();

   
        return view('/Fe/lich_su_mua', compact('purchases'));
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
