@extends('welcome')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2>Оформление заявки</h2>
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>
                                {{ $e }}
                            </li>
                        @endforeach</ul>
                </div>
            @endif
            <form method="POST" action="/order">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Помещение</label>
                    <select name="venue_id" class="form-select" required>
                        <option value="">Выберите зал</option>
                        @foreach($venues as $v)
                            <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->type }}, до {{ $v->capacity }} чел.)</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Дата и время начала</label>
                    <input type="datetime-local" name="start_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Способ оплаты</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="Наличные">Наличные</option>
                        <option value="Банковская карта">Банковская карта</option>
                        <option value="Расчётный счёт">Расчётный счёт</option>
                    </select>
                </div>
                <button class="btn btn-primary">Отправить заявку</button>
            </form>
        </div>
    </div>
@endsection
