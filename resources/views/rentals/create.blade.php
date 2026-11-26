@extends('layouts.rentacar')

@section('title', 'Rent a Car - Efetuar Reserva')
@section('content')
<div class="div" id="createRentalBox">
    <form id="createRentalForm" method="POST" action="{{ route('rentals.store') }}">
    @csrf
        <h1>Carro a reservar</h1>
            <p>{{ $car->make }} {{ $car->model }} {{ $car->year }}</p>

        <h1>Dia de início</h1>
        <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}">

        <h1>Dia de fim</h1>
        <input id="end_date" name="end_date" type="date" value="{{ old('end_date') }}">

        <p>Preço por dia: {{ $car->price_per_day }}€</p>
        <p>Total: <span id="total-price">—</span></p>

        <input type="hidden" name="car_id" value="{{ $car->id }}">
    </form>
    <div class="createRentalButtons">
        <a href="{{ route('rentals.index') }}">
            <div class="button">
                Voltar
            </div>
        </a>
        <div class="button" onclick="submitForm('createRentalForm')">
            Gravar
        </div>
    </div>
    @if(count($errors) > 0)
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif
</div>
<script>
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const totalDisplay = document.getElementById('total-price');
    const pricePerDay = Number(@json((float) $car->price_per_day));

    function updateTotal() {
        if (!startDate.value || !endDate.value) {
            totalDisplay.textContent = '—';
            return;
        }

        const days = Math.round(
            (Date.parse(endDate.value) - Date.parse(startDate.value)) / 86400000
        ) + 1;

        totalDisplay.textContent = days > 0
            ? new Intl.NumberFormat('pt-PT', {
                style: 'currency',
                currency: 'EUR'
            }).format(pricePerDay * days)
            : 'Check the dates';
    }

    startDate.addEventListener('change', updateTotal);
    endDate.addEventListener('change', updateTotal);
    updateTotal();
</script>
@endsection
