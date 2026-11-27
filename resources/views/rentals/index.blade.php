@extends('layouts.rentacar')

@section('title', 'Rent a Car - Alugueres realizados')

@section('content')
<div id="rentalsBox" class="page-card list-card">
    <div class="d-flex flex-column gap-3">
        @foreach($rentals as $rental)
            <article class="rental-item">
                <div class="rental-thumb">
                    <img src="{{ $rental->car->image }}" alt="{{ $rental->car->make }} {{ $rental->car->model }}">
                </div>

                <div class="rental-info">
                    <h3 class="rental-car-name">{{ $rental->car->make }} {{ $rental->car->model }} {{ $rental->car->year }}</h3>
                    <p class="rental-dates">{{ $rental->start_date }} - {{ $rental->end_date }}</p>
                </div>

                <p class="rental-cost">{{ $rental->total_price }}</p>
            </article>
        @endforeach
    </div>
</div>
@endsection
