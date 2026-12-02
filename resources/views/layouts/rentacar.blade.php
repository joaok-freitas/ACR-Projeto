<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Rent a Car')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://upload-widget.cloudinary.com/global/all.js" type="text/javascript"></script>
</head>

<body class="d-flex flex-column min-vh-100">
    <header class="site-header sticky-top">
        <div class="container site-header-inner">
            <h1 class="site-title">
                <a href="{{ route('cars.highlight') }}">@yield('title', 'Rent a Car')</a>
            </h1>

            <div class="site-header-actions">
                @guest
                    @if(Route::currentRouteName() != 'login' && Route::currentRouteName() != 'register')
                        <a href="{{ route('login') }}" id="accessButton" class="btn btn-rac-header">
                            Entrar
                        </a>
                    @endif
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}" id="userGreet" class="user-greet-link">
                        Olá, {{ Auth::user()->name }}
                    </a>
                    <form id="logout" action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" id="accessButton" class="btn btn-rac-header">
                            Sair
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main id="content" class="site-main flex-grow-1 py-4 py-md-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    @if(Route::currentRouteName() !== 'cars.highlight' && isset($highlightCar))
        <section class="footer-highlight" aria-label="Veículo em destaque">
            <div class="container">
                <div class="footer-highlight-card">
                    <div class="footer-highlight-media">
                        <img src="{{ $highlightCar->image }}" alt="{{ $highlightCar->make }} {{ $highlightCar->model }}">
                    </div>

                    <div class="footer-highlight-info">
                        <span class="footer-highlight-badge">Em destaque</span>
                        <h2 class="footer-highlight-title">{{ $highlightCar->make }} {{ $highlightCar->model }} {{ $highlightCar->year }}</h2>
                        <p class="footer-highlight-price">a partir de {{ (int) $highlightCar->price_per_day }}&euro;</p>
                    </div>

                    <div class="footer-highlight-actions">
                        <a href="{{ route('cars.show', $highlightCar->id) }}" class="btn btn-rac-primary">
                            Alugar Agora
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <footer class="site-footer mt-auto py-3">
        <div class="container text-center text-md-end">
            <p><a href="{{ route('contact') }}">Contactos</a> - Todos os direitos reservados &copy; 2026</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    {{-- <script src="{{ asset('js/base.js') }}"></script> --}}
    @stack('scripts')
</body>

</html>
