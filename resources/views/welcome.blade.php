<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Конференции.РФ</title>
    <link href="{{ asset('bootstrap-5.3.9-dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('bootstrap-5.3.9-dist/js/bootstrap.bundle.min.js') }}" defer></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Конференции.РФ</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/">Главная</a></li>
                @if(session('user_id'))
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Личный кабинет</a></li>
                    <li class="nav-item"><a class="nav-link" href="/order/create">Новая заявка</a></li>
                    @if(session('user_login') === 'Admin26')
                        <li class="nav-item"><a class="nav-link" href="/admin">Админ-панель</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="/logout">Выход ({{ session('user_login') }})</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="/login">Вход</a></li>
                    <li class="nav-item"><a class="nav-link" href="/register">Регистрация</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>
</body>
</html>
