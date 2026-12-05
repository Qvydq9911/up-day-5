@extends('welcome')
@section('content')
    <h2>Панель администратора</h2>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Помещение</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
        </thead>
        <tbody>
        @foreach($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->user->fio }} ({{ $o->user->login }})</td>
                <td>{{ $o->venue->name }}</td>
                <td>{{ $o->start_date }}</td>
                <td>{{ $o->payment_method }}</td>
                <td><span class="badge bg-warning text-dark">{{ $o->status }}</span></td>
                <td>
                    <form method="POST" action="/admin/order/{{ $o->id }}" class="d-flex gap-2">
                        @csrf
                        <select name="status" class="form-select form-select-sm">
                            <option value="Новая" @if($o->status=='Новая') selected @endif>Новая</option>
                            <option value="Мероприятие назначено" @if($o->status=='Мероприятие назначено') selected @endif>Мероприятие назначено</option>
                            <option value="Мероприятие завершено" @if($o->status=='Мероприятие завершено') selected @endif>Мероприятие завершено</option>
                        </select>
                        <button class="btn btn-sm btn-primary">Сохранить</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
