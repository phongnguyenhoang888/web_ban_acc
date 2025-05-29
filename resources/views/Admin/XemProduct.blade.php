@extends("Admin.layouts_admin.index_admin")
@section("content")
  <title>Chi tiết tài khoản</title>
 


  <title>Chi tiết tài khoản LOL</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f5f5;
      margin: 0;
      padding: 40px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background-color: white;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      display: flex;
      flex-wrap: wrap;
    }

    .image-side {
      flex: 1 1 300px;
      background: #1e293b;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .image-side img {
      width: 100%;
      max-width: 300px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .info-side {
      flex: 2 1 400px;
      padding: 30px;
    }

    .info-side h2 {
      margin-bottom: 10px;
      font-size: 26px;
      color: #111827;
    }

    .info-group {
      margin-bottom: 12px;
    }

    .label {
      font-weight: bold;
      color: #374151;
      display: inline-block;
      width: 160px;
    }

    .value {
      color: #111827;
    }

    .price {
      font-size: 24px;
      color: #dc2626;
      font-weight: bold;
      margin-top: 20px;
    }

    .status {
      display: inline-block;
      padding: 5px 12px;
      border-radius: 8px;
      background-color: #d1fae5;
      color: #047857;
      font-weight: bold;
      font-size: 14px;
      margin-top: 10px;
    }

    .actions {
      margin-top: 25px;
    }

    .actions button {
      padding: 10px 18px;
      font-size: 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-right: 10px;
    }

    .btn-edit {
      background-color: #3b82f6;
      color: white;
    }

    .btn-delete {
      background-color: #ef4444;
      color: white;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }
      .image-side, .info-side {
        width: 100%;
      }
    }
  </style>


  <div class="container">
    <!-- Cột hình ảnh -->
    <div class="image-side">
      <img src="https://source.unsplash.com/400x300/?leagueoflegends" alt="Hình ACC">
    </div>

    <!-- Cột thông tin -->
    <div class="info-side">
      <h2>ACC Liên Minh - Kim Cương IV</h2>
      <div class="status">Còn hàng</div>

      <div class="info-group"><span class="label">Tài khoản:</span> <span class="value">lol_acc_001</span></div>
      <div class="info-group"><span class="label">Mật khẩu:</span> <span class="value">********</span></div>
      <div class="info-group"><span class="label">Rank:</span> <span class="value">Kim Cương IV</span></div>
      <div class="info-group"><span class="label">Số tướng:</span> <span class="value">132/165</span></div>
      <div class="info-group"><span class="label">Trang phục hiếm:</span> <span class="value">Ahri Huyết Nguyệt, Yasuo Phản Diện</span></div>
      <div class="info-group"><span class="label">Ngày đăng:</span> <span class="value">26/05/2025</span></div>
      <div class="info-group"><span class="label">Người đăng:</span> <span class="value">admin@sbay.vn</span></div>

      <div class="price">799.000₫</div>

      <div class="actions">
        <button class="btn-edit">🖊 Sửa</button>
        <button class="btn-delete">🗑 Xoá</button>
      </div>
    </div>
  </div>



@endsection
