@extends("Fe.layout_fe.index_lay2")
@section("content")

    <title>Thanh Toán Account</title>
    <style>
       
      
        h2 {
            font-size: 20px;
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .product {
            margin-left: 400px;
           /* // display: flex;      */
            gap: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .product img {
            
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
        }
        .product-info {
            flex: 2;
            font-size: 20px;
            font-weight: bold;
           
        }
        .product-info h3 {
            margin: 5;
            color: #222;
        }
        .product-info p {
            color: #555;
            margin: 5px 0;
        }
        .price {
            color: red;
            font-weight: bold;
            font-size: 18px;
            margin-top: 10px;
        }
        label {
  font-weight: bold;
  color: #333;
  display: block;
  margin-bottom: 8px;
}

select {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-bottom: 20px;
  font-size: 14px;
}
        .checkout-btn {
            margin-left: 500px;
            display: block;
            width: 50%;
            background: #16a34a;
            color: white;
            border: none;
            padding: 15px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .checkout-btn:hover {
            background: #15803d;
        }
        /* Label & Select */


    </style>
</head>
<body>

<div class="container">
    <h2>Thanh Toán Account</h2>
@if(session('success'))
    <div class="bg-green-500 text-white p-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-500 text-white p-2 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

   <form action="{{ route('out_product', $data->id) }}" method="POST">
    @csrf
    <div class="product">
        @php
            $images = json_decode($data->image, true); // Chuyển JSON thành mảng
            $getArrImage = $images[0]; // Lấy ảnh đầu tiên
        @endphp
        <img style="width: 80%; height: 100%;" src="{{ asset('upload/product/' . $getArrImage) }}" alt="Account">
        <div class="product-info">
            <h3>Acc: {{ $data->game }}</h3>
            <p>Thông Tin Acc: {!! str_replace(['<p>', '</p>', '<br>', '<br/>'], '', $data->category) !!}</p>
            <p>Skin Vip: {!! str_replace(['<p>', '</p>', '<br>', '<br/>'], '', $data->description) !!}</p>
            <p class="price">Giá Bán: {{ number_format($data->price, 0, ',', '.') }} VND</p>
        </div>

        <label class="block mb-2">Phương thức thanh toán</label>
        <select name="payment_method" class="border rounded w-full p-2 mb-4">
            <option value="cod">Thanh toán Qua FB/Zalo</option>
            <option value="momo">Ví MoMo</option>
            <option value="vnpay">VNPay</option>
            <option value="so_du">Thanh Toán Bằng Số Dư Hiện Tại</option>
        </select>
    </div>

    <button class="checkout-btn" type="submit">Xác nhận thanh toán</button>
</form>

@endsection
