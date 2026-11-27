@extends('layouts.rentacar')

@section('title', 'Rent a Car - Carros')

@section('content')
<nav class="filter-nav" aria-label="Filtrar por classe de veículo">
    <a href="{{ route('cars.index') }}" @class(['filter-pill', 'is-active' => $idVclassAtiva == null])>
        Todos os veículos
    </a>
    @foreach ($vclasses as $vclass)
        <a href="{{ route('vclass.cars', $vclass->id) }}" @class(['filter-pill', 'is-active' => $vclass->id == $idVclassAtiva])>
            {{ $vclass->name }}
        </a>
    @endforeach
</nav>

<div id="contentBox" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach ($cars as $car)
        <div class="col">
            <article class="car-card">
                <div class="car-card-media">
                    <img src="{{ $car->image }}" alt="{{ $car->make }} {{ $car->model }}">

                    @auth
                        @if(Auth::user()->isAdmin)
                            <div class="car-card-admin">
                                <a href="{{ route('cars.edit', $car->id) }}" class="icon-action-btn" title="Editar {{ $car->model }}">
                                    <img src="/img/edit.svg" alt="Editar {{ $car->model }}">
                                </a>
                                <form id="destroy_{{ $car->id }}" action="{{ route('cars.destroy', $car->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-action-btn icon-action-btn-danger" title="Eliminar {{ $car->model }}">
                                        <img src="/img/delete.svg" alt="Eliminar {{ $car->model }}">
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>

                <div class="car-card-body">
                    <h2 class="car-card-title">{{ $car->make }} {{ $car->model }}</h2>
                    <p class="car-card-price">{{ $car->price_per_day }}</p>

                    <div class="car-card-actions">
                        <a href="{{ route('cars.show', $car->id) }}" class="btn btn-rac-secondary">
                            Detalhes
                        </a>
                        @if(!Auth::user() || !Auth::user()->isAdmin)
                            <a href="{{ route('rentals.create', $car->id) }}" class="btn btn-rac-primary">
                                Alugar
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        </div>
    @endforeach
</div>
@endsection
