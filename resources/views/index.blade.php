@extends('layout')

@section('title', 'Главная')

@section('content')
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="display-4">Добро пожаловать на учебный портал</h1>
            <p class="lead">Оставляйте заявки на курсы и отслеживайте их выполнение</p>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">

            <div class="slider" id="mainSlider">
                <div class="slider-track">
                    <div class="slide active">
                        <img src="https://i.pinimg.com/originals/d6/03/70/d603702ff765932dd1b5e10213c5689c.gif" alt="Слайд 1">
                    </div>
                    <div class="slide">
                        <img src="https://i.pinimg.com/1200x/b2/0e/52/b20e522541c06c0374c50ded4a2dbd09.jpg" alt="Слайд 2">
                    </div>
                    <div class="slide">
                        <img src="https://i.pinimg.com/originals/d6/03/70/d603702ff765932dd1b5e10213c5689c.gif" alt="Слайд 3">
                    </div>
                    <div class="slide">
                        <img src="https://i.pinimg.com/1200x/b2/0e/52/b20e522541c06c0374c50ded4a2dbd09.jpg" alt="Слайд 4">
                    </div>
                </div>

                <button class="slider-btn prev" id="prevSlide">❮</button>
                <button class="slider-btn next" id="nextSlide">❯</button>

                <div class="slider-dots">
                    <span class="dot active" data-index="0"></span>
                    <span class="dot" data-index="1"></span>
                    <span class="dot" data-index="2"></span>
                    <span class="dot" data-index="3"></span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/script.js') }}"></script>
@endpush
