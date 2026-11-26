@extends('layouts.rentacar')

@section('title', 'Rent a Car - Página inicial')

@section('content')
<div id="HighlightBox">
    <div id="HighlightText">
        <h1>Bem-vindo à Rent a Car</h1>
        <p>Alugue o carro dos seus sonhos com facilidade e conveniência. Explore nossa ampla seleção de veículos e encontre o perfeito para sua próxima aventura.</p>
        <h2>{{ $car->make }} {{ $car->model }} {{ $car->year }}</h2>
        <h2>a partir de {{ (int) $car->price_per_day }}€</h2>
        <img src="{{ $car->image }}">
        <a href="{{ route('cars.show', $car->id) }}">
            <div class="button">
                Alugar Agora
            </div>
        </a>
        <a href="{{ route('cars.index') }}">
            <div class="button">
                Ver Todos os Carros
            </div>
        </a>
    </div>
</div>
@endsection





