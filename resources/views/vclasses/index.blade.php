@extends('layouts.rentacar')

@section('title', 'Rent a Car - Classes')

@section('content')
<div id="vclassesBox" class="page-card list-card-narrow">
    <div class="d-flex flex-column gap-3">
        @foreach($vclasses as $vclass)
            <div class="vclass-item">
                <h2 class="vclass-name">{{ $vclass->name }}</h2>

                <div class="d-flex gap-2 flex-shrink-0">
                    <a href="{{ route('vclass.edit', $vclass->id) }}" class="icon-action-btn" title="Editar {{ $vclass->name }}">
                        <img src="/img/edit.svg" alt="Editar {{ $vclass->name }}">
                    </a>
                    <form id="destroy_{{ $vclass->id }}" action="{{ route('vclass.destroy', $vclass->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="icon-action-btn icon-action-btn-danger" title="Eliminar {{ $vclass->name }}">
                            <img src="/img/delete.svg" alt="Eliminar {{ $vclass->name }}">
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
