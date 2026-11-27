@extends('layouts.rentacar')

@section('title', 'Rent a Car - Contactos')

@section('content')
<div id="ContactBox" class="row g-4">
    <div class="col-lg-5">
        <section class="page-card h-100">
            <h2 class="page-heading mb-3">Contactos</h2>
            <p class="contact-description mb-4">Tem dúvidas ou precisa de ajuda? Entre em contacto connosco.</p>
            <p class="mb-2">
                <strong>Email:</strong> info@rentacar.pt
            </p>
            <p class="mb-0">
                <strong>Telefone:</strong> +351 000 000 000
            </p>
        </section>
    </div>

    <div class="col-lg-7">
        <section class="page-card h-100">
            <h2 class="page-heading mb-3">Envie-nos uma mensagem</h2>
            <form method="POST" action="">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nome</label>
                    <input id="name" name="name" type="text" class="form-control" placeholder="O seu nome" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Endereço de email</label>
                    <input id="email" name="email" type="email" class="form-control" placeholder="O seu email" required>
                </div>

                <div class="mb-4">
                    <label for="message" class="form-label">Mensagem</label>
                    <textarea id="message" name="message" rows="5" class="form-control" placeholder="Escreva a sua mensagem" required></textarea>
                </div>

                <button type="submit" class="btn btn-rac-primary">Enviar mensagem</button>
            </form>
        </section>
    </div>
</div>
@endsection
