@extends('layout')

@section('title', 'Новая заявка')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">Создание заявки на обучение</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('applications.store') }}">
                        @csrf


                        <div class="form-group">
                            <label for="course_id" class="form-label">Курс</label>
                            <select name="course_id" id="course_id" class="form-control @error('course_id') is-invalid @enderror" >
                                <option value="">Выберите курс</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="desired_date" class="form-label">Желаемая дата начала</label>
                            <input type="text" class="form-control @error('desired_date') is-invalid @enderror" id="desired_date" name="desired_date" value="{{ old('desired_date') }}" placeholder="ДД.ММ.ГГГГ" >
                            @error('desired_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <small class="form-text">Введите дату в формате ДД.ММ.ГГГГ</small>
                                @enderror
                        </div>


                        <div class="form-group">
                            <label class="form-label">Способ оплаты</label>
                            <div>
                                <label style="display: block; margin-bottom: 5px;">
                                    <input type="radio" name="payment_method" value="cash" {{ old('payment_method') == 'cash' ? 'checked' : '' }} > Наличными
                                </label>
                                <label style="display: block;">
                                    <input type="radio" name="payment_method" value="phone_transfer" {{ old('payment_method') == 'phone_transfer' ? 'checked' : '' }} > Перевод по номеру телефона
                                </label>
                            </div>
                            @error('payment_method')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group" style="margin-top: 20px;">
                            <button type="submit" class="btn btn-primary">Отправить заявку</button>
                            <a href="{{ route('applications.index') }}" class="btn btn-secondary" style="background-color: #6c757d; color: #fff; margin-left: 10px;">Отмена</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
