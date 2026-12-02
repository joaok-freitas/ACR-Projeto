@extends('layouts.rentacar')

@section('title', 'Rent a Car - Página inicial')

@section('content')
    <div id="HighlightBox" class="page-card">
        <div id="HighlightText" class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h1 class="page-heading mb-3">Bem-vindo à Rent a Car</h1>
                <p class="highlight-intro mb-4">Alugue o carro dos seus sonhos com facilidade e conveniência. Explore nossa
                    ampla seleção de veículos e encontre o perfeito para sua próxima aventura.</p>

                @isset($car)
                    <div class="mb-4">
                        <h2 class="highlight-car-title">{{ $car->make }} {{ $car->model }} {{ $car->year }}</h2>
                        <h2 class="highlight-car-price">a partir de {{ (int) $car->price_per_day }}€</h2>
                    </div>
                @endisset

                <div class="d-flex flex-wrap gap-2">
                    @isset($car)
                        <a href="{{ route('cars.show', $car->id) }}" class="btn btn-rac-primary">
                            Alugar Agora
                        </a>
                    @endisset
                    <a href="{{ route('cars.index') }}" class="btn btn-rac-outline-primary">
                        Ver Todos os Carros
                    </a>
                    <a href="{{ route('vclass.index') }}" class="btn btn-rac-outline-primary">
                        Ver Classes
                    </a>
                </div>
            </div>

            @isset($car)
                <div class="col-lg-6">
                    <div class="highlight-media">
                        <img src="{{ $car->image }}" alt="{{ $car->make }} {{ $car->model }}">
                    </div>
                </div>
            @endisset
        </div>
    </div>
@endsection