@extends('layouts.rentacar')

@section('title', 'Rent a Car - Carros')

@section('content')
<h3>
    <a href="{{ route('cars.index') }}"
        @if($idVclassAtiva == null)
            class="selected"
        @endif
        >Todos os veículos</a>
    @foreach ($vclasses as $vclass)
        <a href="{{ route('vclass.cars', $vclass->id) }}"
            @if($vclass->id == $idVclassAtiva)
                class="selected"
            @endif
            >{{ $vclass->name }}</a>
    @endforeach
</h3>
<div id="contentBox">
    @foreach ($cars as $car)
        <div class="productBox">
            <div class="productImage">
                <img src="{{  $car->image }}">
            </div>
            <div class="productName">
                <h2>{{  $car->Model }} {{ $car->make }}</h2>
            </div>
            <div class="productCost">
                <h2>{{  $car->price_per_day }}</h2>
            </div>

            <div class="productButtons">
                <a href="{{ route('cars.show', $car->id) }}">
                    <div class="button">
                        Detalhes
                    </div>
                </a>
                <a href="{{ route('rentals.create', $car->id) }}">
                    <div class="button">
                        Alugar
                    </div>
                </a>
            </div>
            @auth
                @if( Auth::user()->isAdmin)
                    <div class="deleteButton" onclick="submitForm('destroy_{{ $car->id }}')"
                        title="Eliminar {{ $car->model }}">
                        <img src="/img/delete.svg">
                        <form id="destroy_{{ $car->id }}" action="{{ route('cars.destroy',$car->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                    <a href="{{ route('cars.edit', $car->id) }}">
                        <div class="editButton" title="Editar {{ $car->model }}">
                            <img src="/img/edit.svg">
                        </div>
                    </a>
                @endif
            @endauth
        </div>

    @endforeach
</div>
@endsection





