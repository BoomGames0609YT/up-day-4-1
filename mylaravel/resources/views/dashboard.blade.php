@extends('layout')
@section('title', 'Личный кабинет')

@section('content')
<h3>Мои заявки</h3>

@if($applications->isEmpty())
    <p>У вас пока нет заявок. <a href="{{ route('applications.create') }}">Создать первую</a></p>
@endif

@foreach($applications as $app)
    <div class="card mb-3">
        <div class="card-body">
            <h5>{{ $app->course->name }} <span class="badge bg-secondary">{{ $app->course->type }}</span></h5>
            <p>Статус: <strong>{{ $app->status }}</strong></p>
            <p>Дата начала: {{ $app->start_date }} | Оплата: {{ $app->payment_method }}</p>

            @if($app->review)
                <div class="alert alert-info">Ваш отзыв: {{ $app->review->text }}</div>
            @else
                <form method="POST" action="{{ route('reviews.store', $app->id) }}" class="mt-2">
                    @csrf
                    <textarea name="text" class="form-control mb-2" placeholder="Ваш отзыв" required></textarea>
                    <button class="btn btn-primary btn-sm">Добавить отзыв</button>
                </form>
            @endif
        </div>
    </div>
@endforeach
@endsection