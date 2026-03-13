<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm từ Database</title>
    <style>
        table { width: 80%; margin: 30px auto; border-collapse: collapse; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .vip { color: red; font-weight: bold; }
        .status-on { color: green; }
        .status-off { color: gray; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">DANH SÁCH SẢN PHẨM (DATABASE)</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá (VNĐ)</th>
                <th>Số lượng</th>
                <th>Lượt xem</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>
                    {{-- Logic hiển thị: Giá > 10 triệu thì thêm class vip --}}
                    @if($p->price > 10000000)
                        <span class="vip">{{ number_format($p->price) }} (Vip)</span>
                    @else
                        {{ number_format($p->price) }}
                    @endif
                </td>
                <td>{{ $p->quantity }}</td>
                <td>{{ $p->views }} lượt xem</td>
                <td>
                    @if($p->is_active)
                        <span class="status-on">● Đang bán</span>
                    @else
                        <span class="status-off">○ Ngừng bán</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>