@extends('layouts.rentacar')

@section('title', 'Rent a Car - Detalhes')

@section('content')
<div id="detailsBox" class="page-card">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <div class="car-detail-media">
                <img src="{{ $car->image }}" alt="{{ $car->make }} {{ $car->model }}">
            </div>
        </div>

        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <h2 class="page-heading mb-0">{{ $car->make }} {{ $car->model }} {{ $car->year }}</h2>

                @auth
                    @if(Auth::user()->isAdmin)
                        <div class="d-flex gap-2 flex-shrink-0">
                            <a href="{{ route('cars.edit', $car->id) }}" class="icon-action-btn" title="Editar {{ $car->make }} {{ $car->model }}">
                                <img src="/img/edit.svg" alt="Editar {{ $car->make }} {{ $car->model }}">
                            </a>
                            <form id="destroy_{{ $car->id }}" action="{{ route('cars.destroy', $car->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-action-btn icon-action-btn-danger" title="Eliminar {{ $car->make }} {{ $car->model }}">
                                    <img src="/img/delete.svg" alt="Eliminar {{ $car->make }} {{ $car->model }}">
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>

            <div class="spec-list">
                <div class="spec-row">
                    <h2>Classe: {{ $car->vclass->name }}</h2>
                </div>
                <div class="spec-row">
                    <h2>Cor: {{ $car->color }}</h2>
                </div>
                <div class="spec-row">
                    <h2>Matricula: {{ $car->license_plate }}</h2>
                </div>
                <div class="spec-row spec-row-price">
                    <h2>Preço por dia: {{ $car->price_per_day }}</h2>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('cars.index') }}" class="btn btn-rac-secondary">
                    Voltar
                </a>
                    @if(!Auth::user() || !Auth::user()->isAdmin)
                        <a href="{{ route('rentals.create', $car->id) }}" class="btn btn-rac-primary">
                            Alugar
                        </a>
                    @endif
            </div>
        </div>
    </div>
</div>
@endsection
