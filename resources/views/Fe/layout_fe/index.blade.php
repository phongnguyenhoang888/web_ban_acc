<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SHOP ACC - Bán Tài Khoản Game</title>
  <script src="https://cdn.tailwindcss.com"></script>
<style>
    main {
      background: linear-gradient(135deg, #6e8efb, #a777e3);
     
    }
    body{
  
    }
    </style>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body class="bg-gray-100 min-h-screen flex flex-col">


  <!-- Header -->

@include('Fe.layout_fe.header')

  <!-- Main content -->
<main class="container mx-auto px-6 py-8 flex max-w-6xl min-h-[500px]">
  <!-- Menu trái: chiếm khoảng 1/4 chiều rộng -->
   

        @include('Fe.layout_fe.aside_left')

        @yield('content')
       

  <!-- Nội dung chính bên phải: chiếm 3/4 chiều rộng -->
  
  
</main>
  @include('Fe.layout_fe.uudai')
  @include('Fe.layout_fe.tintuc')
 @include('Fe.layout_fe.footer')

</body>
</html>
