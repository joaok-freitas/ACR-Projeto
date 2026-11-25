@extends('layouts.rentacar')

@section('title', 'Rent a Car - Detalhes')

@section('content')
<div id="detailsBox">
    <div class="productDetailsImage">
        <img src="{{ $car->image }}">
    </div>
    <div class="productDetailsName">
        <h2>{{ $car->make }} {{ $car->model }} {{ $car->year }}</h2>
    </div>
    <div class="productDetailsCategory">
        <h2>Classe: {{ $car->vclass->name }}</h2>
    </div>
    <div class="productDetailsCost">
        <h2>{{ $car->price_per_day }}</h2>
    </div>

    <div class="productDetailsButtons">
        <a href="{{ route('cars.index') }}">
            <div class="button">
                Voltar
            </div>
        </a>
        <div class="button">
            Alugar
        </div>
        @auth
            @if( Auth::user()->isAdmin)
                <div class="deleteButton2" onclick="submitForm('destroy_{{ $car->id }}')"
                    title="Eliminar {{ $car->make }} {{ $car->model }}">
                    <img src="/img/delete.svg">
                    <form id="destroy_{{ $car->id }}" action="{{ route('cars.destroy',$car->id) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
                <a href="{{ route('cars.edit', $car->id) }}">
                    <div class="editButton2" title="Editar {{ $car->make }} {{ $car->model }}">
                        <img src="/img/edit.svg">
                    </div>
                </a>
            @endif
        @endauth
    </div>
</div>
@endsection
