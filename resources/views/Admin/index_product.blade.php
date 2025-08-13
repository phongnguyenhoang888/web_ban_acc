@extends("Admin.layouts_admin.index_admin")
@section("content")


    <title>Admin - Quản lý tài khoản game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            width: 110%;
        }

        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #222;
            font-weight: 700;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead tr {
            background-color: #1e90ff;
            color: #fff;
            text-align: left;
        }

        th,
        td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }

        tbody tr:hover {
            background-color: #f1f7ff;
        }

        .actions button {
            margin-right: 8px;
            padding: 6px 14px;
            font-size: 13px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            transition: background-color 0.3s;
        }

        .btn-view {
            background-color: #17a2b8;
        }

        .btn-view:hover {
            background-color: #138496;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-edit:hover {
            background-color: #e0a800;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .btn-delete:hover {
            background-color: #bd2130;
        }

        .filter-section {
            margin-bottom: 25px;
            display: flex;
            justify-content: flex-start;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-section select,
        .filter-section input[type="search"] {
            padding: 7px 12px;
            font-size: 14px;
            border-radius: 4px;
            border: 1px solid #ccc;
            min-width: 180px;
        }

        .filter-section button {
            background-color: #1e90ff;
            color: white;
            padding: 8px 22px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .filter-section button:hover {
            background-color: #0c74d3;
        }
    </style>

    <div class="admin-container">
        <h2>Quản lý tài khoản game đăng bán</h2>

        <form class="filter-section" method="GET" action="{{ route('product') }}">
            <select name="game" id="filterGame">
                <option value="">-- Lọc theo game --</option>
                <option value="pubg" {{ request('game') == 'pubg' ? 'selected' : '' }}>PUBG Mobile</option>
                <option value="lol" {{ request('game') == 'lol' ? 'selected' : '' }}>Liên Minh Huyền Thoại</option>
                <option value="freefire" {{ request('game') == 'freefire' ? 'selected' : '' }}>Free Fire</option>
                <option value="lienquan" {{ request('game') == 'lienquan' ? 'selected' : '' }}>Lien Quan</option>
            </select>

            <input type="search" name="search" placeholder="Tìm theo tên tài khoản" />

            <button type="submit" name="submit">Lọc</button>
            <a href="{{ route('create.product') }}" class="btn btn-primary">Create ACC</a>

        </form>


        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Game</th>
                    <th>Tên tài khoản</th>
                    <th>Mật Khẩu</th>
                    <th>Giá bán (VNĐ)</th>
                    <th>Khu vực</th>
                    <th>Liên hệ</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_acc as $value)


                    <tr>
                        <td>{{ $value->id }}</td>
                        <td>{{ $value->game }}</td>
                        <td>{{ $value->account_name }}</td>
                        <td>{{ $value->password }}</td>
                        <td>{{ $value->price }} VND</td>
                        <td>{{ $value->region }}</td>

                        <td>{{ $value->contact }}</td>
                        <td>{{ $value->created_at->format('d/m/Y') }}</td>

                        <td class="actions">
                            <a href="{{ url('/Admin/XemProduct', $value->id) }}"><button class="btn-view" title="Xem">Xem</button></a>
                            <button class="btn-edit" title="Sửa">Sửa</button>
                           <a href="{{ url('/Admin/xoaproduct', $value->id) }}"> <button  class="btn-delete" title="Xóa"
                                onclick="if(confirm('Bạn có chắc muốn xóa?')) alert('Xóa thành công');">Xóa</button></a>
                        </td>
                    </tr>
                @endforeach

              
                <!-- Thêm các dòng dữ liệu khác ở đây -->
            </tbody>
        </table> 
          <style>
      .pagination-wrapper nav>div:first-child {
      display: none;
      }
    </style>
    
    <div class="pagination-wrapper">
      {{ $data_acc->links('pagination::bootstrap-5') }}
    </div>
    </div>

 

@endsection