@extends('layout')

@section('title', 'Мои заявки')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Мои заявки</h1>
            <a href="{{ route('applications.create') }}" class="btn btn-success mb-3">Новая заявка</a>
        </div>
    </div>

    <div class="row">
        @forelse($applications as $application)
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">
                        Заявка #{{ $application->id }} ({{ \Carbon\Carbon::parse($application->created_at)->format('d.m.Y') }})
                    </div>
                    <div class="card-body">
                        <p><strong>Курс:</strong> {{ $application->course->name }}</p>
                        <p><strong>Желаемая дата начала:</strong> {{ \Carbon\Carbon::parse($application->desired_date)->format('d.m.Y') }}</p>
                        <p><strong>Способ оплаты:</strong> {{ $application->payment_method === 'cash' ? 'Наличными' : 'Перевод по телефону' }}</p>
                        <p><strong>Статус:</strong>
                            @if($application->status == 'new')
                                <span class="status-new">Новая</span>
                            @elseif($application->status == 'in_progress')
                                <span class="status-in-progress">Идет обучение</span>
                            @elseif($application->status == 'completed')
                                <span class="status-completed">Обучение завершено</span>
                            @endif
                        </p>

                        @if($application->review)
                            <p><strong>Ваш отзыв:</strong> {{ $application->review }}</p>
                        @else
                            @if($application->status == 'completed')
                                <form method="POST" action="{{ route('applications.review', $application->id) }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="review-{{ $application->id }}" class="form-label">Оставьте отзыв</label>
                                        <textarea name="review" id="review-{{ $application->id }}" class="form-control" rows="3" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Отправить отзыв</button>
                                </form>
                            @else
                                <p><em>Отзыв можно оставить после завершения обучения.</em></p>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <p>У вас пока нет заявок.</p>
            </div>
        @endforelse
    </div>
@endsection
