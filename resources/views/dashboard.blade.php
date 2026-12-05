@extends('welcome')
@section('content')
    <h2>Личный кабинет</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <h4 class="mt-4">Мои заявки</h4>
    <table class="table table-striped">
        <thead><tr>
            <th>ID</th>
            <th>Помещение</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Отзыв</th>
        </tr>
        </thead>
        <tbody>
        @forelse($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->venue->name }}</td>
                <td>{{ $o->start_date }}</td>
                <td>{{ $o->payment_method }}</td>
                <td><span class="badge bg-info">{{ $o->status }}</span></td>
                <td>
                    @if($o->reviews->count())
                        ★ {{ $o->reviews->first()->rating }} — {{ $o->reviews->first()->text }}
                    @else
                        <form method="POST" action="/review/{{ $o->id }}" class="d-flex gap-2">
                            @csrf
                            <input name="text" class="form-control form-control-sm" placeholder="Текст отзыва" required>
                            <select name="rating" class="form-select form-select-sm" style="width:80px">
                                @for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }}</option>@endfor
                            </select>
                            <button class="btn btn-sm btn-success">OK</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Заявок пока нет</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
