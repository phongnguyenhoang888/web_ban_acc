<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

use App\Models\product;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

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


        $data_img = [];

        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $value) {
                $img = Image::read($value);


                $anh_goc = $value->getClientOriginalName();
                $anh_goc2 = "hinh50_" . $value->getClientOriginalName();
                $anh_goc3 = "hinh200_" . $value->getClientOriginalName();

                $path = public_path('upload/product/' . $anh_goc);
                $path2 = public_path('upload/product/' . $anh_goc2);
                $path3 = public_path('upload/product/' . $anh_goc3);

                $img->save($path);
                $img->resize(85, 84)->save($path2);
                $img->resize(200, 300)->save($path3);

                $data_img[] = $anh_goc;

                // dd($data_img);


            }
        }


        // new my_product dai dien cho bang my_product trong DB
        $my_product = new product();

        $my_product->image = json_encode($data_img);
        //dd($my_product);
        //$my_product->id_user = auth()->id();
        $my_product->game = $request->input('game');
        $my_product->account_name = $request->input('accountName');
        $my_product->password = $request->input('pass');
        $my_product->price = $request->input('price');
        //filled('sale') kiểm tra xem trường sale có tồn tại và không rỗng (NULL, "" hoặc false).
        //Nếu sale không có giá trị, Laravel sẽ gán 0.
        $my_product->description = $request->input('description');

        $my_product->region = $request->input('region');
        $my_product->category = $request->input('loaiacc');
        $my_product->contact = $request->input('contact');
        $my_product->save();



        return redirect()->back()->with('success', __('them thanh cong '));

        // $laytt = [
        //     'game' => $request->input('game'),
        //     'account_name' => $request->input('accountName'),
        //     'password'=>$request->input('pass'),
        //     'price' => $request->input('price'),
        //     'description' => $request->input('description'),
        //     'region' => $request->input('region'),
        //     'contact' => $request->input('contact'),
        // ];

        // dd($laytt);
        // kiem tra file neu co file uploa thif dua vao data basse
        // $file = $request->file('image');
        // $laytt['image'] = $file->getClientOriginalName();



    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // dd($id);
        $data = product::where('id', $id)->first();

        $imglist = json_decode($data->image, true);
        //dd($data);
        //dd($imglist);
        return view('/Admin/XemProduct', compact('imglist', 'data'));
        // dd($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function delete(string $id)
    {
        $data_id_xoa = Product::find($id);

        if (!$data_id_xoa) {
            return redirect()->back()->withErrors('Sản phẩm không tồn tại');
        }

        // Giải mã chuỗi JSON thành mảng các tên ảnh
        $images = json_decode($data_id_xoa->image, true);
        if (is_array($images)) {
            foreach ($images as $image) {
                // Tạo đủ 3 tên ảnh cần xóa
                $delete_all = [
                    $image,
                    'hinh50_' . $image,
                    'hinh200_' . $image,
                ];

                foreach ($delete_all as $fileName) {
                    $duong_dan = public_path('upload/product/' . $fileName);
                    if (File::exists($duong_dan)) {
                        File::delete($duong_dan);
                    }
                }
            }
        }

        // Xóa bản ghi trong database
        $data_id_xoa->delete();

        return redirect()->back()->with('success', 'Xóa thành công');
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
