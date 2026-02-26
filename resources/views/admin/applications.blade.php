@extends('layout')

@section('title', 'Управление заявками')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Панель администратора</h1>

            <form method="GET" action="{{ route('admin.applications') }}" class="form-inline">
                <label for="status">Фильтр по статусу:</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Все заявки</option>
                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Новая</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Идет обучение</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Обучение завершено</option>
                </select>
                <button type="submit" class="btn btn-primary">Применить</button>
                @if(request()->has('status') && request('status') != '')
                    <a href="{{ route('admin.applications') }}" class="btn btn-secondary">Сбросить</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Курс</th>
                        <th>Дата начала</th>
                        <th>Способ оплаты</th>
                        <th>Статус</th>
                        <th>Дата заявки</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td>{{ $application->id }}</td>
                            <td>{{ $application->user->full_name }} ({{ $application->user->login }})</td>
                            <td>{{ $application->course->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($application->desired_date)->format('d.m.Y') }}</td>
                            <td>{{ $application->payment_method === 'cash' ? 'Наличные' : 'Перевод по телефону' }}</td>
                            <td>
                                @if($application->status == 'new')
                                    <span class="status-new">Новая</span>
                                @elseif($application->status == 'in_progress')
                                    <span class="status-in-progress">Идет обучение</span>
                                @else
                                    <span class="status-completed">Обучение завершено</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($application->created_at)->format('d.m.Y H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.applications.status', $application->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-control">
                                        <option value="new" {{ $application->status == 'new' ? 'selected' : '' }}>Новая</option>
                                        <option value="in_progress" {{ $application->status == 'in_progress' ? 'selected' : '' }}>Идет обучение</option>
                                        <option value="completed" {{ $application->status == 'completed' ? 'selected' : '' }}>Обучение завершено</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary ml-2">Обновить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Заявок не найдено</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $applications->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection
