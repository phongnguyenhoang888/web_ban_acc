<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
    background-image: url('/FE/image/banner.png');
 background-repeat: no-repeat;
   background-size: cover;
      /* background: linear-gradient(135deg, #16e8efb, #a777e3); */
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      padding: 40px;
      max-width: 400px;
      width: 100%;
    }
    .btn-success {
      background-color: #0d41eeff;
      border: none;
      font-weight: bold;
    }
    #main_ko {
        border-radius: 40px;
        margin-right: 800px;
        background: linear-gradient(to right, #85dbf3ff, #80b2eeff); /* Chuyển màu xanh */
    }
    .btn-success:hover {
      color: #0abcf1ff;
      background-color: #003366;
    }
  </style>
</head>
<body>

<!-- @if ($errors->any())
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif -->

<div id="main_ko" class="yuhs card bg-white">
  <h3 class="text-center mb-4">Đăng ký</h3>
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

  <form class="" method="POST" action="{{ route('register') }}">
    @csrf 
    <div class="mb-3">
      <label for="name" class="form-label">Họ và tên:</label>
      <input type="text" class="form-control" name="name" id="name" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email:</label>
      <input type="email" class="form-control" name="email" id="email" required>
      @error('email')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
    </div>
    <div class="mb-4">
      <label for="password" class="form-label">Mật khẩu:</label>
      <input type="password" class="form-control" name="password" id="password" required>
    </div>
    <div class="d-grid">
      <button type="submit" name="submit" class="btn btn-success btn-lg">Đăng ký</button>
    </div>
    <div class="text-center mt-3">
      <a href="{{ Route('login') }}" class="text-decoration-none">Đã có tài khoản? Đăng nhập</a>
    </div>
  </form>
</div>

</body>
</html>
