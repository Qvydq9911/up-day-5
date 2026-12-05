@extends('welcome')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4">Регистрация</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/register">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Логин (лат. буквы и цифры, мин. 6 символов)</label>
                        <input type="text" class="form-control" id="login" name="login" value="{{ old('login') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль (мин. 8 символов)</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="fio" class="form-label">ФИО</label>
                        <input type="text" class="form-control" id="fio" name="fio" value="{{ old('fio') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Электронная почта</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Зарегистрироваться</button>

                    <div class="mt-3">
                        <a href="/login" class="text-decoration-none">Уже зарегистрированы? Войти</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
