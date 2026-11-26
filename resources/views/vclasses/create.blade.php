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
<div class="div" id="createCategoryBox">
    <form id="createVclassForm" method="POST"
        @isset($vclass)
            action="{{ route('vclass.update', $vclass->id) }}"
        @else
            action="{{ route('vclass.store') }}"
        @endisset
        >
    @csrf
    @isset($vclass)
        @method('PUT')
    @endisset
        <h1>Nome da Classe</h1>
        <input id="name" name="name" type="text" placeholder="Nome da Classe"
            value="{{ old('name')==null && isset($vclass)?$vclass->name:old('name') }}">
        <h1>Descrição da Classe</h1>
        <input id="description" name="description" type="text" placeholder="Descrição da Classe"
            value="{{ old('description')==null && isset($vclass)?$vclass->description:old('description') }}">
    </form>
    <div class="createCategoryButtons">
        <a href="{{ route('dashboard') }}">
            <div class="button">
                Voltar
            </div>
        </a>
        <div class="button" onclick="submitForm('createVclassForm')">
            Gravar
        </div>
    </div>
    @if(count($errors) > 0)
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif
</div>
@endsection
