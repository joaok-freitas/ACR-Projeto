@extends('layouts.rentacar')

@section('title', 'Rent a Car - Efetuar Reserva')

@section('content')
<div id="createRentalBox" class="page-card form-card-narrow">
    <form id="createRentalForm" method="POST" action="{{ route('rentals.store') }}">
        @csrf
        <div class="mb-4">
            <h1 class="page-heading mb-1">Carro a reservar</h1>
            <p class="fs-5 text-muted mb-0">{{ $car->make }} {{ $car->model }} {{ $car->year }}</p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label for="start_date" class="form-label">Dia de início</label>
                <input id="start_date" name="start_date" type="date" class="form-control" value="{{ old('start_date') }}">
            </div>

            <div class="col-sm-6">
                <label for="end_date" class="form-label">Dia de fim</label>
                <input id="end_date" name="end_date" type="date" class="form-control" value="{{ old('end_date') }}">
            </div>
        </div>

        <div class="rental-summary-box mb-4">
            <p class="mb-1">Preço por dia: {{ $car->price_per_day }}€</p>
            <p class="mb-0">Total: <span id="total-price" class="rental-total-value">—</span></p>
        </div>

        <input type="hidden" name="car_id" value="{{ $car->id }}">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ route('rentals.index') }}" class="btn btn-rac-secondary">
                Voltar
            </a>
            <button type="submit" class="btn btn-rac-primary">
                Gravar
            </button>
        </div>
    </form>

    @if(count($errors) > 0)
        <div class="alert alert-danger rac-errors" role="alert">
            @foreach ($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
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
@endpush
