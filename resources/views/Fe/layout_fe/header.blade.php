<header class="bg-white shadow">
    <div class="container mx-auto flex items-center justify-between py-4 px-6">
        <!-- Logo bên trái cố định -->
        <div class="text-2xl font-bold text-indigo-600 cursor-pointer flex-shrink-0">
            SBAY GameAcc
        </div>

        <!-- Phần giữa căn giữa toàn header -->
    <div class="max-w-7xl mx-auto px-4">
    
   
    <ul class="flex space-x-8 py-4">
         <li class="relative group">
        <a href="{{url('/Fe/home')}}" class="text-blue-700 font-semibold">HOME</a>        <!-- Submenu cấp 2 -->
      
      <li class="relative group">
        <a href="#" class="text-blue-700 font-semibold">Game</a>
        <!-- Submenu cấp 2 -->
        <ul class="absolute left-0 mt-2 w-40 bg-white  rounded shadow-lg opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto transition-opacity ">
          <li><a href="#" class="block px-4 py-2 hover:bg-blue-100">Liên Quân</a></li>
          <li><a href="#" class="block px-4 py-2 hover:bg-blue-100">Liên Minh Huyền Thoại</a></li>
          <li><a href="#" class="block px-4 py-2 hover:bg-blue-100">PUBG</a></li>
          <li><a href="#" class="block px-4 py-2 hover:bg-blue-100">Free Fire</a></li>
        </ul>
        
      </li>

      <li class="relative group">
        <a href="#" class="text-blue-700 font-semibold">Loại tài khoản</a>
        <ul class="absolute left-0 mt-2 w-40 bg-white border rounded shadow-lg opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto transition-opacity duration-200">
          <li><a href="#" class="block px-4 py-2 hover:bg-blue-100">Rank Cao</a></li>
          <li><a href="#" class="block px-4 py-2 hover:bg-blue-100">Skin VIP</a></li>
          <li><a href="#" class="block px-4 py-2 hover:bg-blue-100">Mới tạo</a></li>
        </ul>
      </li>

      <li><a href="#" class="text-blue-700 font-semibold">Khuyến mãi</a></li>
      <li><a href="hotro.html" class="text-blue-700 font-semibold">Support</a></li>
    </ul>
  </div>
        <!-- Nút đăng nhập + giỏ hàng bên phải -->
    <div class="flex items-center space-x-4 flex-shrink-0">
    @if (!Auth::check())
        <a href="{{ url('/user/login') }}">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Đăng nhập</button>
        </a>
        <a href="{{ url('/user/register') }}">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Đăng Ký</button>
        </a>
        
    @else
        <!-- Ví dụ: Hiển thị tên user và nút đăng xuất -->
      
        <a href="{{ url('/Fe/lich_su_mua') }}">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Lịch Sử Mua Hàng</button>
        </a>
         <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Giỏ hàng</button>
         <a href="{{ url('/Fe/mail/emails') }}"><button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">sendmail</button></a>
    
@if(Auth::check())
    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Số dư: {{ number_format(Auth::user()->so_du, 0, ',', '.') }} VND
    </button>
@endif
    <div class="d-flex align-items-center gap-2">
   
    
    <form action="{{ url('Fe/logout') }}" method="POST" class="d-inline">
        @csrf
        <button style="margin-top: 0px;"  type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Đăng xuất</button>
    </form>
     <span class="text-gray-700 fw-semibold">Xin chào, {{ Auth::user()->id }}</span>
    @endif
</div>

</div>

    </div>
</header>