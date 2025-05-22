<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng nhập</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background: linear-gradient(135deg, #6e8efb, #a777e3);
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

    .btn-primary {
      background-color: #6e8efb;
      border: none;
      font-weight: bold;
    }

    .btn-primary:hover {
      background-color: #5a73d1;
    }
  </style>
</head>

<body>

  <div class="card bg-white">
    <h3 class="text-center mb-4">Đăng nhập</h3>
    @if(session('error'))
    <div class="alert alert-danger">
      {{ session('error') }}
    </div>
  @endif

    <form method="POST">
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" class="form-control" name="email" id="email" required>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Mật khẩu:</label>
        <input type="password" class="form-control" name="password" id="password" required>
      </div>
      <label>
        <input type="checkbox" name="rememberMe" /> Ghi nhớ đăng nhập
      </label>
      <div class="d-grid">
        <button type="submit" name="submit" class="btn btn-success btn-lg">Đăng nhập</button>
      </div>
      <div class="text-center mt-3">
        <a href="{{ route('register') }}" class="text-decoration-none">Chưa có tài khoản? Đăng ký</a>
      </div>
    </form>
  </div>

</body>

</html>