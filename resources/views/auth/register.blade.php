@extends('layouts.rentacar')

@section('title', 'Rent a Car - Registar')

@section('content')
<div id="registerBox" class="page-card auth-card">
    <form id="registerForm" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input id="name" name="name" type="text" class="form-control" placeholder="Nome" value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Endereço de email</label>
            <input id="email" name="email" type="email" class="form-control" placeholder="Endereço de Email" value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input id="password" name="password" type="password" class="form-control" placeholder="Senha">
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirmar senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" placeholder="Confirmar senha">
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('cars.highlight') }}" class="btn btn-rac-secondary">
                    Voltar
                </a>
                <a href="{{ route('login') }}" class="btn btn-rac-outline-primary">
                    Entrar
                </a>
            </div>
            <button type="submit" class="btn btn-rac-primary">
                Registar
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
