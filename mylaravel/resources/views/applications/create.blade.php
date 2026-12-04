@extends('layout')
@section('title', 'Новая заявка')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3>Оформление заявки</h3>
                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Курс</label>
                        <select name="course_id" class="form-control" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Дата начала</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Способ оплаты</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="Карта">Карта</option>
                            <option value="СБП">СБП</option>
                            <option value="Наличные">Наличные</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Создать заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection