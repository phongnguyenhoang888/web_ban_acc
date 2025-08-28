@extends("Fe.layout_fe.index")
@section("content")


<style>
  .button-group {
    display: flex;
    gap: 10px;
    /* khoảng cách giữa nút */
  }
</style>
<section class="w-3/4 pl-6">

  @if (session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  @if (session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif
  <h1 class="text-3xl font-bold mb-6 text-gray-800">Danh sách tài khoản game</h1>
  @if(isset($Data) && count($Data) > 0)
  <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
    <!-- Các thẻ tài khoản game -->

    @foreach ($Data as $value)

    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">

      <img src="{{ asset('upload/product/' . $value->image) }}" alt="Tài khoản LMHT" class="w-full h-44 object-cover" />
      <div class="p-4">
        <h2 class="font-semibold text-lg text-indigo-700 mb-1">Acc LMHT - Rank Challenger</h2>
        <p class="text-gray-600 mb-2">    {{ Str::limit(strip_tags($value->description), 8, '...') }}</p>
        <p class="text-red-600 font-bold text-xl mb-4">{{ number_format($value->price, 0, ',', '.') }} VND</p>
        <div class="button-group" style="display: flex; gap: 10px;">
          @if(Auth::check())

          <a href="{{ route('index', $value->id) }}" class="btn btn-primary">Mua hàng</a>
          <input type="hidden" name="product_id" value="{{ $value->id }}">
          <button type="submit" class="btn btn-primary">Add To Cart</button>

          @else
          <button class="btn btn-primary btn-login-alert">Mua hàng</button>
          <button class="btn btn-primary btn-login-alert">Add To Cart</button>
          @endif
        </div>






      </div>
    </div>
    @endforeach
<div class="mt-6">
    {{ $Data->links('pagination::bootstrap-4') }}

</div>

    @else
    <p>Không có sản phẩm nào để hiển thị.</p>
    @endif



    <!-- Thêm các card tương tự ở đây -->
  </div>
</section>



@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function() {
    // Khi trang web tải xong, gắn sự kiện click cho nút có class .btn-login-alert
    $(".btn-login-alert").click(function(e) {

      // Ngăn chặn hành vi mặc định (ví dụ như chuyển trang khi là thẻ <a>)
      e.preventDefault();

      // Hiển thị thông báo SweetAlert2
      Swal.fire({
        icon: 'warning', // Icon cảnh báo
        title: 'Vui lòng đăng nhập', // Tiêu đề
        text: 'Bạn cần đăng nhập để tiếp tục!', // Nội dung
        confirmButtonText: 'Đăng nhập ngay' // Nút xác nhận
      });
    });
  });
</script>