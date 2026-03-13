<!DOCTYPE html>
<html>
<head>
    <title>Bảng cửu chương</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    @if(isset($error))
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @else
        <h2 class="mb-4">Bảng cửu chương số {{ $n }}</h2>
        <ul class="list-group w-25">
            @for ($i = 1; $i <= 10; $i++)
                <li class="list-group-item">
                    {{ $n }} x {{ $i }} = {{ $n * $i }}
                </li>
            @endfor
        </ul>
    @endif

    <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Quay lại</a>
</body>
</html>