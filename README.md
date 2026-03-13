Họ và tên :Nguyễn Trọng An-23810310263

Laravel Lab 07: Controller, Blade & Master Layout
Dự án này được xây dựng nhằm mục đích thực hành các kiến thức cơ bản về Laravel Framework, bao gồm: Routing, Controller, Blade Template Engine, và cấu trúc Master Layout.

🛠 Cài đặt
Clone dự án hoặc di chuyển vào thư mục:

Cài đặt các thư viện phụ thuộc:

Khởi chạy Server:

Truy cập: http://127.0.0.1:8000

🚀 Nội dung bài tập
Bài 1: Controller & Truyền dữ liệu
Controller: HomeController@index

Nội dung: Truyền mảng $data (Tên, tuổi, trường học) từ Controller sang view welcome.blade.php.

Kỹ thuật: Sử dụng cú pháp {{ $variable }} để hiển thị dữ liệu.

Bài 2: Vòng lặp & Điều kiện (Danh sách sản phẩm)
URL: /products

Logic: Hiển thị danh sách sản phẩm dưới dạng bảng.

Kỹ thuật: \* Sử dụng @foreach để duyệt mảng.

Sử dụng @if để kiểm tra giá: Nếu giá > 10,000,000, hiển thị màu đỏ kèm nhãn (Vip).

Bài 3: Master Layout
Khung chung: layouts/master.blade.php (Gồm Header, Footer và @yield('content')).

Trang con: home.blade.php và contact.blade.php sử dụng @extends và @section.

Lợi ích: Tái sử dụng giao diện, không cần viết lại mã Header/Footer cho từng trang.

Bài 4: Bảng cửu chương
URL: /bang-cuu-chuong/{n}

Logic: \* Kiểm tra đầu vào {n} bằng is_numeric.

Nếu hợp lệ: Dùng vòng lặp @for trong Blade để in bảng cửu chương.

Nếu không hợp lệ: Hiển thị thông báo lỗi (Alert Bootstrap).

📂 Cấu trúc thư mục quan trọng
app/Http/Controllers/: Nơi chứa logic xử lý (HomeController, ProductController).

resources/views/: Nơi chứa giao diện (Blade templates).

routes/web.php: Nơi định nghĩa các đường dẫn (Routes).
