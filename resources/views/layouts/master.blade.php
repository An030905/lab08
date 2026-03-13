<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        header { background: #333; color: #fff; padding: 10px; text-align: center; }
        footer { background: #eee; padding: 10px; text-align: center; position: fixed; bottom: 0; width: 100%; }
        nav a { color: white; margin: 0 15px; text-decoration: none; }
        .content { padding: 20px; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ url('/master-home') }}">Trang chủ</a>
            <a href="{{ url('/master-contact') }}">Liên hệ</a>
        </nav>
    </header>

    <div class="content">
        @yield('content')
    </div>

    <footer>
        <p>&copy; 2024 - Bản quyền thuộc về Laravel Lab</p>
    </footer>
</body>
</html>