@extends("Fe.layout_fe.index_lay2")
@section("content")





<style>
    table{
        border: solid 1px black;
    }
    .container{
         animation: tutu 3s infinite;
    }
    @keyframes tutu {
    0% { left: 0; top: 0; }
    25% { left: 50px; top: 0; }
    50% { left: 50px; top: 50px; }
    75% { left: 0; top: 50px; }
    100% { left: 0; top: 0; }
    
}
</style>
@if($purchases->count() > 0)
<div class="container mt-5">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle shadow-sm rounded">
            <thead class="table-dark text-center">
                <tr>
                    <th scope="col">Tên sản phẩm</th>
                    <th scope="col">Mật khẩu</th>
                    <th scope="col">Giá</th>
                    <th scope="col">Phương thức</th>
                    <th scope="col">Ngày mua</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach($purchases as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->account_name }}</td>
                    <td>{{ $item->account_password }}</td>
                    <td>{{ number_format($item->price,0,',','.') }} VND</td>
                    <td class="text-capitalize">{{ $item->payment_method }}</td>
                  <td>{{ $item->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<p class="text-center text-muted mt-5">Bạn chưa mua sản phẩm nào.</p>
@endif






@endsection