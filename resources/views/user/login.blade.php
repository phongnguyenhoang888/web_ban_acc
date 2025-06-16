<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login UI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-page {
      display: flex;
      height: 100vh;
    }

    .left-panel {
      flex: 1;
      background-color: #0047ab;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-box {
      background-color: #fff;
      border-radius: 15px;
      padding: 2.5rem;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .right-panel {
      flex: 1;
      background-color: #f4f4f4;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 2rem;
      text-align: center;
      position: relative;
    }

    .right-panel img {
      max-width: 300px;
      height: auto;
      margin-bottom: 20px;
      transition: opacity 1s ease-in-out;
      opacity: 1;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-login {
      background-color: #0047ab;
      color: white;
      border-radius: 10px;
    }

    .btn-google {
      border: 1px solid #dc3545;
      color: #dc3545;
      border-radius: 10px;
    }

    .btn-google:hover {
      background-color: #dc3545;
      color: white;
    }

    .form-link {
      font-size: 0.9rem;
      color: #666;
    }
  </style>
</head>
<body>
  <div class="login-page">
    <div class="left-panel">
      <div class="login-box">
        <div class="text-center mb-4">
          <img src="https://cdn-icons-png.flaticon.com/512/545/545705.png" alt="icon" width="40">
          <h5 class="mt-2 fw-bold">LOGIN TO YOUR ACCOUNT</h5>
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
        </div>
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3 text-end">
            <a href="#" class="form-link">Forgot password?</a>
          </div>
          <button class="btn btn-login w-100 mb-2">Sign in</button>
          <div class="text-center mb-2">or</div>
          <button type="button" class="btn btn-google w-100 mb-3">
            <img src="https://cdn-icons-png.flaticon.com/512/281/281764.png" alt="Google" width="20" class="me-2">
            Sign in with Google
          </button>
          <div class="text-center form-link">
            Don't have account yet? <a href="{{ route('register') }}">Sign up</a>
          </div>
        </form>
      </div>
    </div>
    <div class="right-panel">
      <img id="slide-img" src="https://hr.sbaygroup.com/assets/images/slider1.svg" alt="Login illustration">
      <h4 class="fw-bold">Fully Responsive</h4>
      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
    </div>
  </div>

  <script>
    const images = [
      "https://hr.sbaygroup.com/assets/images/slider1.svg",
      "https://hr.sbaygroup.com/assets/images/slider2.svg"
    ];
    let current = 0;
    const img = document.getElementById("slide-img");

    setInterval(() => {
      // Fade out
      img.style.opacity = 0;

      setTimeout(() => {
        // Đổi ảnh
        current = (current + 1) % images.length;
        img.src = images[current];

        // Fade in
        img.style.opacity = 1;
      }, 500); // chờ 0.5s cho fade out
    }, 3000); // mỗi 3 giây đổi 1 lần
  </script>
</body>
</html>
