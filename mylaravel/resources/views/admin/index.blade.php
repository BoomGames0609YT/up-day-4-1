@extends('layout')
@section('title', 'Админ-панель')

@section('content')
<h3>Все заявки</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Пользователь</th>
            <th>Курс</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        @foreach($applications as $app)
            <tr>
                <td>{{ $app->user->fio }}<br><small>{{ $app->user->email }}</small></td>
                <td>{{ $app->course->name }}</td>
                <td>{{ $app->start_date }}</td>
                <td>{{ $app->payment_method }}</td>
                <td>
                    @if($app->status == 'Новая')
                        <span class="badge bg-info">{{ $app->status }}</span>
                    @elseif($app->status == 'Идет обучение')
                        <span class="badge bg-warning">{{ $app->status }}</span>
                    @else
                        <span class="badge bg-success">{{ $app->status }}</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.updateStatus', $app->id) }}">
                        @csrf
                        <select name="status" class="form-control form-control-sm">
                            <option value="Новая" {{ $app->status == 'Новая' ? 'selected' : '' }}>Новая</option>
                            <option value="Идет обучение" {{ $app->status == 'Идет обучение' ? 'selected' : '' }}>Идет обучение</option>
                            <option value="Обучение завершено" {{ $app->status == 'Обучение завершено' ? 'selected' : '' }}>Обучение завершено</option>
                        </select>
                        <button class="btn btn-primary btn-sm mt-1">Обновить</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection