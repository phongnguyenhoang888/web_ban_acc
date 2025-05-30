@extends("Fe.layout_fe.index")
@section("content")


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

    <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3">
      <!-- Các thẻ tài khoản game -->
      <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <img src="https://via.placeholder.com/400x220?text=LMHT+Rank+Challenger" alt="Tài khoản LMHT" class="w-full h-44 object-cover" />
        <div class="p-4">
          <h2 class="font-semibold text-lg text-indigo-700 mb-1">Acc LMHT - Rank Challenger</h2>
          <p class="text-gray-600 mb-2">Level 200 - 150+ Skin</p>
          <p class="text-red-600 font-bold text-xl mb-4">1.200.000₫</p>
          <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition-colors">Mua ngay</button>
        </div>
      </div>

       <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <img src="https://via.placeholder.com/400x220?text=LMHT+Rank+Challenger" alt="Tài khoản LMHT" class="w-full h-44 object-cover" />
        <div class="p-4">
          <h2 class="font-semibold text-lg text-indigo-700 mb-1">Acc LMHT - Rank Challenger</h2>
          <p class="text-gray-600 mb-2">Level 200 - 150+ Skin</p>
          <p class="text-red-600 font-bold text-xl mb-4">1.200.000₫</p>
          <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition-colors">Mua ngay</button>
        </div>
      </div>


       <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <img src="https://via.placeholder.com/400x220?text=LMHT+Rank+Challenger" alt="Tài khoản LMHT" class="w-full h-44 object-cover" />
        <div class="p-4">
          <h2 class="font-semibold text-lg text-indigo-700 mb-1">Acc LMHT - Rank Challenger</h2>
          <p class="text-gray-600 mb-2">Level 200 - 150+ Skin</p>
          <p class="text-red-600 font-bold text-xl mb-4">1.200.000₫</p>
          <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition-colors">Mua ngay</button>
        </div>
      </div>

       <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <img src="https://via.placeholder.com/400x220?text=LMHT+Rank+Challenger" alt="Tài khoản LMHT" class="w-full h-44 object-cover" />
        <div class="p-4">
          <h2 class="font-semibold text-lg text-indigo-700 mb-1">Acc LMHT - Rank Challenger</h2>
          <p class="text-gray-600 mb-2">Level 200 - 150+ Skin</p>
          <p class="text-red-600 font-bold text-xl mb-4">1.200.000₫</p>
          <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition-colors">Mua ngay</button>
        </div>
      </div>
      
       <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <img src="https://via.placeholder.com/400x220?text=LMHT+Rank+Challenger" alt="Tài khoản LMHT" class="w-full h-44 object-cover" />
        <div class="p-4">
          <h2 class="font-semibold text-lg text-indigo-700 mb-1">Acc LMHT - Rank Challenger</h2>
          <p class="text-gray-600 mb-2">Level 200 - 150+ Skin</p>
          <p class="text-red-600 font-bold text-xl mb-4">1.200.000₫</p>
          <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition-colors">Mua ngay</button>
        </div>
      </div>
      
       <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <img src="https://via.placeholder.com/400x220?text=LMHT+Rank+Challenger" alt="Tài khoản LMHT" class="w-full h-44 object-cover" />
        <div class="p-4">
          <h2 class="font-semibold text-lg text-indigo-700 mb-1">Acc LMHT - Rank Challenger</h2>
          <p class="text-gray-600 mb-2">Level 200 - 150+ Skin</p>
          <p class="text-red-600 font-bold text-xl mb-4">1.200.000₫</p>
          <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition-colors">Mua ngay</button>
        </div>
      </div>

      <!-- Thêm các card tương tự ở đây -->
    </div>
  </section>

@endsection