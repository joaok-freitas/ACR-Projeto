@extends('layouts.rentacar')

@section('title', 'Rent a Car - Classes')

@section('content')
<div id="categoryBox">
    @foreach($vclasses as $vclass)
        <div class="categoryItemBox">
            <div class="categoryName">
                <h2> {{ $vclass->name }} </h2>
            </div>
            <a href="{{ route('vclass.edit', $vclass->id) }}">
                <div class="editButton" title="Editar {{ $vclass->name }}">
                    <img src="/img/edit.svg">
                </div>
            </a>
            <div class="deleteButton" onclick="submitForm('destroy_{{ $vclass->id }}')"
                title="Eliminar {{ $vclass->name }}">
                <img src="/img/delete.svg">
                <form id="destroy_{{ $vclass->id }}" action="{{ route('vclass.destroy', $vclass->id) }}"
                    method="POST">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    @endforeach
</div>

@endsection
