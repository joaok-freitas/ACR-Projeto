@extends('layouts.rentacar')

@section('title', 'Rent a Car - Alugueres realizados')

@section('content')
<div id="salesBox">
    @foreach($rentals as $rental)
        <div class="userSale">
            <div class="userSaleDate">
                <h3> {{ $rental->start_date }} - {{ $rental->end_date }} </h3>
            </div>
            <div class="userSaleProductName">
                <h3> {{ $rental->car->make }} {{ $rental->car->model }} {{ $rental->car->year }} </h3>
            </div>
            <div class="userSaleProductImg">
                <img src="{{ $rental->car->image }}">
            </div>
            <div class="userSaleProductCost">
                <h3> {{ $rental->total_price }} </h3>
            </div>
        </div>
    @endforeach
</div>

@endsection
