<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BeStudent</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    
</head>
<body>
    <div id="app">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light bg-body-sea-salt border-bottom">

                <a class="navbar-brand me-4" href="/">
                    <img src="/storage/images/logo.png" class="bi img-fluid" alt="Responsive image" width="140">
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto gap-1">
                        <li class="nav-item">
                            <a class="nav-link btn btn-delft-blue text-sea-salt px-3 rounded-2" href="/"><i class="bi bi-house"></i> Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-air-sup-blue text-dark px-3 rounded-2" href="{{ route('houses.index') }}"><i class="bi bi-house-door"></i> FindHome</a>
                        </li>
                        @if (!Auth::check() || Auth::check() && Auth::user()->ruolo != 'nonstudente')
                            <li class="nav-item">
                                <a class="nav-link btn btn-air-sup-blue text-sea-salt px-3 rounded-2" @auth href="{{ route('marketplace.index') }}" @endauth href="{{ route('login') }}"><i class="bi bi-book"></i> Marketplace</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link btn btn-air-sup-blue text-dark px-3 rounded-2" href="{{ route('board.index') }}"><i class="bi bi-megaphone"></i> Bacheca</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-air-sup-blue text-sea-salt px-3 rounded-2" href="{{ route('findplaces.index')}} "><i class="bi bi-pin-map"></i> FindPlaces</a>
                        </li>
                        @if (Auth::check() && Auth::user()->ruolo == 'admin')
                            <li class="nav-item">
                                <a class="nav-link btn btn-air-sup-blue text-dark px-3 rounded-2" href="{{ route('admin.index')}}"><i class="bi bi-gear"></i> Admin</a>
                            </li>
                        @endif
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav mt-1 ms-auto gap-1">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-orange-peel text-dark px-3 rounded-2" href="{{ route('auth.roleselect') }}"><i class="bi bi-person"></i> REGISTRATI</a>
                                </li>
                            @endif
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-hunyadi-yellow text-dark px-3 rounded-2" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> LOGIN</a>
                                </li>
                            @endif
                        @else
                            <!-- controlla se l'utente è loggato, se lo è e si è in /houses, mostra il bottone per gestire le case
                            altrimenti no -->

                            @if (Request::is('houses') || Request::is('houses/*'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-delft-blue text-sea-salt px-3 rounded-2" href="/houses/manage/{{auth()->user()->id}}"><i class="bi bi-house-gear"></i> Gestisci case</a>
                                </li>
                            @elseif (Request::is('marketplace') || Request::is('marketplace/*'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-delft-blue text-sea-salt px-3 rounded-2" href="/marketplace/manage/{{auth()->user()->id}}"><i class="bi bi-file-earmark-diff"></i> I tuoi annunci</a>
                                </li>
                            @elseif (Request::is('board') || Request::is('board/*'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-delft-blue text-sea-salt px-3 rounded-2" href="{{ route('board.create') }}"><i class="bi bi-plus-lg"></i> Crea un post</a>
                                </li>
                            @endif

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link btn btn-orange-peel text-dark px-3 rounded-2 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person"></i>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end bg-hunyadi-yellow rounded-2" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item bg-hunyadi-yellow" href="{{ route('settings') }}">
                                        <i class="bi bi-gear"></i>
                                        Impostazioni
                                    </a>
                                    <a class="dropdown-item bg-hunyadi-yellow" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right"></i>
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            
            </nav>
        </div>

        <main class="container">
            @yield('content')
        </main>

        <div class='container'>
            <!-- <div class="d-flex justify-content-center align-items-center mx-2 mt-4">
                <a class="d-flex align-items-center btn btn-delft-blue text-seasalt btn-lg px-4 rounded-4" href="#">
                Torna su
                </a>
            </div> -->
            <footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
                <p class="col-md-4 mb-0 text-body-secondary">© 2024 Progetto, MMC</p>
                
                <a href="/" class="col-md-2 d-flex align-items-center justify-content-center link-body-emphasis text-decoration-none">
                <img src="/storage/images/logo.png" class="bi img-fluid" alt="Responsive image">
                </a>

                <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
                <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">FAQs</a></li>
                <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Chi siamo</a></li>
                <li class="nav-item ms-4"><a class="fs-4 text-body-secondary" href="#"><i class="bi bi-twitter"></i></a></li>
                <li class="nav-item ms-4"><a class="fs-4 text-body-secondary" href="#"><i class="bi bi-instagram"></i></a></li>
                <li class="nav-item ms-4"><a class="fs-4 text-body-secondary" href="#"><i class="bi bi-facebook"></i></a></li>
                </ul>
            </footer>
        </div>

    </div>
</body>
</html>