<h2>Thông báo đăng ký mới</h2>
<p>Người dùng mới đã đăng ký:</p>
<ul>
    <li>Tên: {{ $data['user']->name }}</li>
    <li>Email: {{ $data['user']->email }}</li>
    <li>pass: {{ $data['user']->password }}</li>
</ul>
<p>Thời gian: {{ now() }}</p>
