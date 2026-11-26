@extends('layouts.rentacar')

@section('title', 'Rent a Car - Painel de Controlo')

@section('content')
    <div id="dashboardBox">
        <a href="{{ route('cars.index') }}"><p>Ver carros</p></a>
        @if(Auth::user()->isAdmin)
            <a href="{{ route('cars.create') }}"><p>Criar carro</p></a>
            <a href="{{ route('vclasses.index') }}"><p>Ver Categorias</p></a>
            <a href="{{ route('vclasses.create') }}"><p>Criar Categoria</p></a>
        @else
            <a href="{{ route('rentals.index') }}"><p>As minhas reservas</p></a>
        @endif
    </div>
@endsection





