@extends('layouts.rentacar')

@section('title', 'Rent a Car - Classes')

@section('content')
    <div id="vclassesBox" class="page-card list-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1 class="page-heading mb-0">Classes de Veículos</h1>
            @if(Auth::user()?->isAdmin)
                <a href="{{ route('vclass.create') }}" class="btn btn-rac-primary">
                    Criar Classe
                </a>
            @endif
        </div>

        <div class="d-flex flex-column gap-3">
            @foreach($vclasses as $vclass)
                <div class="vclass-item">
                    <div class="vclass-info">
                        <h2 class="vclass-name">
                            <a href="{{ route('vclass.cars', $vclass->id) }}" class="vclass-link">
                                {{ $vclass->name }}
                            </a>
                        </h2>
                        @if($vclass->description)
                            <p class="vclass-description">{{ $vclass->description }}</p>
                        @endif
                    </div>

                    @if(Auth::user()?->isAdmin)
                        <div class="d-flex gap-2 flex-shrink-0">
                            <a href="{{ route('vclass.edit', $vclass->id) }}" class="icon-action-btn"
                                title="Editar {{ $vclass->name }}">
                                <img src="/img/edit.svg" alt="Editar {{ $vclass->name }}">
                            </a>
                            <form id="destroy_{{ $vclass->id }}" action="{{ route('vclass.destroy', $vclass->id) }}" method="POST"
                                class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-action-btn icon-action-btn-danger"
                                    title="Eliminar {{ $vclass->name }}">
                                    <img src="/img/delete.svg" alt="Eliminar {{ $vclass->name }}">
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection