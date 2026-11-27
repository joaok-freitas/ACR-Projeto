@extends('layouts.rentacar')

@section('title', 'Rent a Car - Painel de Controlo')

@section('content')
<div id="dashboardBox" class="page-card list-card-narrow">
    <div class="row row-cols-1 row-cols-sm-2 g-3">
        <div class="col">
            <a href="{{ route('cars.index') }}" class="dashboard-tile">
                <p>Ver carros</p>
            </a>
        </div>

        @if(Auth::user()->isAdmin)
            <div class="col">
                <a href="{{ route('cars.create') }}" class="dashboard-tile">
                    <p>Criar carro</p>
                </a>
            </div>
            <div class="col">
                <a href="{{ route('vclass.index') }}" class="dashboard-tile">
                    <p>Ver Categorias</p>
                </a>
            </div>
            <div class="col">
                <a href="{{ route('vclass.create') }}" class="dashboard-tile">
                    <p>Criar Categoria</p>
                </a>
            </div>
        @else
            <div class="col">
                <a href="{{ route('rentals.index') }}" class="dashboard-tile">
                    <p>As minhas reservas</p>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
