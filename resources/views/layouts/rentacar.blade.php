<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/base.js"></script>
    <script src="https://upload-widget.cloudinary.com/global/all.js" type="text/javascript"></script>
    <title>Rent a Car</title>
</head>
<body>
    @stack('scripts')
    <header>
        <h1>
            @yield('title', 'Rent a Car')
        </h1>
        @guest
            @if(Route::currentRouteName() != 'login' && Route::currentRouteName() != 'register')
                <a href="{{ route('login') }}">
                    <div id="accessButton">
                        Entrar
                    </div>
                </a>
            @endif
        @endguest
        @auth
            <div id="accessButton" onclick="submitForm('logout')">
                <form id="logout" action="{{ route('logout') }}" method="POST">@csrf</form>
                Sair
            </div>
            <div id="userGreet">
                <p>Olá, {{ Auth::user()->name }}</p>
            </div>
        @endauth
    </header>
    <div id="content">
        @yield('content')
    </div>
    <footer>
        <p><a href="{{ route('contact') }}">Contactos</a> - Todos os direitos reservados &copy; 2026</p>

    </footer>

</body>
</html>
