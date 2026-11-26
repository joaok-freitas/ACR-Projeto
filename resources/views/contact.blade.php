@extends('layouts.rentacar')

@section('title', 'Rent a Car - Contactos')

@section('content')
    <div id="ContactBox">
        <section>
            <h2>Contactos</h2>
            <p>Tem dúvidas ou precisa de ajuda? Entre em contacto connosco.</p>
            <p>
                <strong>Email:</strong> info@rentacar.pt
            </p>
            <p>
                <strong>Telefone:</strong> +351 000 000 000
            </p>
        </section>

        <section>
            <h2>Envie-nos uma mensagem</h2>
            <form method="POST" action="">
                @csrf
                <label for="name">Nome</label>
                <input id="name" name="name" type="text" placeholder="O seu nome" required>

                <label for="email">Endereço de email</label>
                <input id="email" name="email" type="email" placeholder="O seu email" required>

                <label for="message">Mensagem</label>
                <textarea id="message" name="message" rows="5" placeholder="Escreva a sua mensagem" required></textarea>

                <button type="submit" class="button">Enviar mensagem</button>
            </form>
        </section>
    </div>
@endsection
