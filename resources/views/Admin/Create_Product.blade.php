@extends("Admin.layouts_admin.index_admin")
@section("content")



  <style>
    body {
    font-family: Arial, sans-serif;
    background: #f9fafb;

    /* Flexbox căn giữa */
    display: flex;
    justify-content: center;
    /* canh giữa ngang */
    align-items: center;
    /* canh giữa dọc */

    min-height: 100vh;
    margin: 0;
    /* bỏ margin để canh chuẩn */
    padding: 0;
    }

    .container {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    margin-left: 500px;
    padding: 30px 40px;
    width: 700px;
    /* tăng từ 450px lên 700px */
    max-width: 95vw;
    /* đảm bảo responsive trên màn hình nhỏ */
    box-sizing: border-box;
    }

    h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #222;
    font-weight: 600;
    }

    form {
    display: flex;
    flex-direction: column;
    }

    label {
    margin-bottom: 6px;
    font-weight: 600;
    color: #444;
    }

    input[type="text"],
    input[type="number"],
    input[type="url"],
    textarea,
    select {
    padding: 10px;
    margin-bottom: 15px;
    border: 1.5px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    resize: vertical;
    transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="url"]:focus,
    textarea:focus,
    select:focus {
    border-color: #1e90ff;
    outline: none;
    }

    textarea {
    min-height: 80px;
    }

    button {
    background-color: #1e90ff;
    color: white;
    font-weight: 700;
    padding: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s;
    }

    button:hover {
    background-color: #0c74d3;
    }
  </style>
  <div class="container">
    <h2>Đăng tài khoản game để bán</h2>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
    {{session('success')}}
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
    <ul>
      @foreach($errors->all() as $error)
      <li>{{$error}}</li>
    @endforeach
    </ul>
    </div>
    @endif
    <form method="POST" enctype="multipart/form-data" >
    @csrf
    <label for="game">Game</label>
    <select id="game" name="game" required>
      <option value="" disabled selected>-- Chọn game --</option>
      <option value="PUBG">PUBG Mobile</option>
      <option value="LOL">Liên Minh Huyền Thoại</option>
      <option value="Free Fire">Free Fire</option>
      <option value="Liên Quân">Lien Quan</option>
    </select>

    <label for="accountName">Tên tài khoản (Acc ID / Username)</label>
    <input type="text" id="accountName" name="accountName" placeholder="Nhập tên tài khoản" required />

    <label for="pass"> PASS tài khoản (Acc ID / Username)</label>
    <input type="text" id="pass" name="pass" placeholder="Nhập Pass" required />

    <label for="price">Giá bán (VNĐ)</label>
    <input type="number" id="price" name="price" placeholder="Giá bán" required min="1000" />

    <label for="description">Mô tả chi tiết tài khoản</label>
    <textarea id="demo" name="description" placeholder="Ví dụ: Rank, skin, level, vật phẩm..." required></textarea>

    <label for="region">Khu vực máy chủ</label>
    <select id="region" name="region" required>
      <option value="" disabled selected>-- Chọn khu vực --</option>
      <option value="viet nam">Việt Nam</option>
      <option value="asia">Châu Á</option>
      <option value="eu">Châu Âu</option>
      <option value="us">Mỹ</option>
    </select>
    
    <label for="loaiacc">Phân Loại ACC</label>
     <select id="loaiacc" name="loaiacc" required>
      <option value="" disabled selected>-- Chọn Loại Acc--</option>
      <option value="REG">REG</option>
      <option value="LOG">LOG</option>
      <option value="VIP">VIP</option>
      <option value="LUXURY">LUXURY</option>
    </select>

    <label for="contact">Thông tin liên hệ (SĐT hoặc Zalo)</label>
    <input type="text" id="contact" name="contact" placeholder="Số điện thoại hoặc Zalo" required />

    <label for="imageUrl">Link hình ảnh minh họa (avatar, skin, vật phẩm)</label>
    <input type="file" id="imageUrl" name="image[]" multiple  placeholder="https://example.com/image.jpg" />

    <button type="submit" name="submit">Đăng bán tài khoản</button>
    </form>
  </div>





@endsection