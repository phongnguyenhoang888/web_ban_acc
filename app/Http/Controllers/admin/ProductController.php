<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function create()
    {
        //
        return view('/Admin/Create_Product');
    }

    /**
     * Show the form for creating a new resource.
     */
   public function index(Request $request)
{
    $query = Product::query();

    // Tìm kiếm theo tên tài khoản (account_name)
    if ($request->filled('search')) {
        $query->where('account_name', 'like', '%' . $request->search . '%');
    }

    // Thêm filter khác nếu muốn (ví dụ game, region)
    if ($request->filled('game')) {
        $query->where('game', $request->game);
    }

    // if ($request->filled('region')) {
    //     $query->where('region', $request->region);
    // }

    // Lấy kết quả phân trang
    $data_acc = $query->orderBy('created_at', 'desc')->paginate(10);

    // Giữ các tham số khi phân trang

    return view('Admin/index_product', compact('data_acc'));
}


    /**
     * Store a newly created resource in storage.
     */
    public function insert(Request $request)
    {
        //
        $laytt = [
            'game' => $request->input('game'),
            'account_name' => $request->input('accountName'),
            'password'=>$request->input('pass'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'region' => $request->input('region'),
            'contact' => $request->input('contact'),
        ];

        // dd($laytt);
        // kiem tra file neu co file uploa thif dua vao data basse
        $file = $request->file('image');
        $laytt['image'] = $file->getClientOriginalName();

        if (product::create($laytt)) {
            if (!empty($file)) {
                $file->move('upload/product', $file->getClientOriginalName());
            }
            return redirect()->back()->with('success', __('them acc thanh cong '));
            // return redirect('/Admin/Country');
        } else {
            return redirect()->back()->withErrors(' that bai');

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // dd($id);
        $data = product::where('id', $id)->first();
        return view('/Admin/XemProduct');
        // dd($data);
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
