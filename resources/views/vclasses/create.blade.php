@extends('layouts.rentacar')

@section('title')
Rent a Car -
    @isset($vclass)
        Editar {{ $vclass->name }}
    @else
        Criar Classe
    @endisset
@endsection

@section('content')
<div id="createCategoryBox" class="page-card form-card-narrow">
    <form id="createVclassForm" method="POST"
        action="{{ isset($vclass) ? route('vclass.update', $vclass->id) : route('vclass.store') }}">
        @csrf
        @isset($vclass)
            @method('PUT')
        @endisset

        <div class="mb-3">
            <label for="name" class="form-label">Nome da Classe</label>
            <input id="name" name="name" type="text" class="form-control" placeholder="Nome da Classe"
                value="{{ old('name') == null && isset($vclass) ? $vclass->name : old('name') }}">
        </div>

        <div class="mb-4">
            <label for="description" class="form-label">Descrição da Classe</label>
            <input id="description" name="description" type="text" class="form-control" placeholder="Descrição da Classe"
                value="{{ old('description') == null && isset($vclass) ? $vclass->description : old('description') }}">
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-rac-secondary">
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
