@extends('layouts.app')

@section('content')

<div class="row">
    <div class="text-center">
        <img src="/storage/images/logo.png" class="bi mt-4 mb-3 img-fluid" alt="Responsive image">
        <h1 class="display-5 fw-bold text-body-emphasis">La piattaforma pensata per gli studenti</h1>
        <p class="col-lg-8 mt-4 mx-auto fs-4 text-dark">
            Sei alla ricerca di una nuova casa in città? Cerchi appunti relativi ad un corso specifico?
            Vuoi vendere un libro? Hai bisogno di aiuto e vorresti chiedere ad altri studenti?
        </p>
        <div class="d-inline-flex gap-2 mb-5">
            
            @guest
                <a class="d-inline-flex align-items-center btn btn-delft-blue text-seasalt btn-lg px-4 rounded-4" href="{{ route('register') }}">
                Registrati
                </a>
                <a class="d-inline-flex align-items-center btn btn-air-sup-blue text-dark btn-lg px-4 rounded-4" href="{{ route('login') }}">
                Login
                </a>
            @endguest

            <a class="btn btn-orange-peel text-dark btn-lg px-4 rounded-4" href="#first">
            Esplora le funzionalità
            </a>
        </div>
    </div>
</div>


<div class="row p-4 pb-0 pe-lg-0 pt-lg-5 align-items-center rounded-5 border bg-hunyadi-yellow shadow-lg" id="first">
    <div class="col-lg-7 p-3 p-lg-5 pt-lg-3">
            <h1 class="d-flex gap-4 align-items-center display-6 fw-bold text-body-emphasis">
                <i class="bi bi-house-door"></i>
                FindHome
            </h1>
        <p class="mt-3 mb-4 fs-4 text-dark fst-italic">
            Esplora gli annunci relativi a case e camere disponibili per l'affitto.
            Filtra e ordina per prezzo, data di disponibilità e tante altre caratteristiche.
        </p>
        <div class="d-grid gap-2 d-flex justify-content-start mb-4 mb-lg-3">
            <a class="d-inline-flex align-items-center btn btn-delft-blue text-seasalt btn-lg px-4 rounded-4" href="{{ route('houses.index') }}">
                Trova una casa
            </a>
        </div>
    </div>
    <div class="col-lg-4 offset-lg-1 p-0 rounded-5 overflow-hidden shadow">
        <img class="img-fluid rounded-5" src="/storage/images/pexels-findhome.jpg" alt="Responsive image" width="100%" height="auto">
    </div>
</div>

<div class="row mt-4 p-4 pb-0 ps-lg-0 pt-lg-5 align-items-center rounded-5 border bg-air-sup-blue shadow-lg">
    <div class="col-lg-4 p-0 rounded-5 overflow-hidden shadow">
        <img class="img-fluid rounded-5" src="/storage/images/pexels-marketplace.jpg" alt="Responsive image" width="100%" height="auto">
    </div>
    <div class="col-lg-8 p-3 p-lg-5 pt-lg-3">
        <h1 class="d-flex gap-4 align-items-center justify-content-end display-6 fw-bold text-body-emphasis">
            Marketplace
            <i class="bi bi-book"></i>
        </h1>
        <p class="mt-3 mb-4 fs-4 text-end text-dark fst-italic">
            Cerca i libri o gli appunti che ti servono e comprali direttamente da altri studenti.
            Contatta il proprietario o sfrutta la nostra funzione di pagamento.
        </p>
        <div class="d-grid gap-2 d-flex justify-content-end mb-4 mb-lg-3">
            <a class="d-inline-flex align-items-center btn btn-orange-peel text-dark btn-lg px-4 rounded-4" @auth href="{{ route('marketplace.index') }}" @endauth href="{{ route('login') }}">
                Cerca materiale
            </a>
        </div>
    </div>
</div>

<div class="row mt-4 p-4 pb-0 pe-lg-0 pt-lg-5 align-items-center rounded-5 border bg-hunyadi-yellow shadow-lg">
    <div class="col-lg-7 p-3 p-lg-5 pt-lg-3">
            <h1 class="d-flex gap-4 align-items-center display-6 fw-bold text-body-emphasis">
                <i class="bi bi-megaphone"></i>
                Bacheca
            </h1>
        <p class="mt-3 mb-4 fs-4 text-dark fst-italic">
            Crea un post ed entra in contatto con altri studenti della tua comunità universitaria.
            Puoi chiedere qualsiasi cosa e chiunque potrà darti una mano.
        </p>
        <div class="d-grid gap-2 d-flex justify-content-start mb-4 mb-lg-3">
            <a class="d-inline-flex align-items-center btn btn-delft-blue text-seasalt btn-lg px-4 rounded-4" href="{{ route('board.index') }}">
                Usa lo strumento
            </a>
        </div>
    </div>
    <div class="col-lg-4 offset-lg-1 p-0 rounded-5 overflow-hidden shadow">
        <img class="img-fluid rounded-5" src="/storage/images/pexels-bacheca.jpg" alt="Responsive image" width="100%" height="auto">
    </div>
</div>

<div class="row mt-4 p-4 pb-0 ps-lg-0 pt-lg-5 align-items-center rounded-5 border bg-air-sup-blue shadow-lg">
    <div class="col-lg-4 p-0 rounded-5 overflow-hidden shadow">
        <img class="img-fluid rounded-5" src="/storage/images/pexels-luoghi.jpg" alt="Responsive image" width="100%" height="auto">
    </div>
    <div class="col-lg-8 p-3 p-lg-5 pt-lg-3">
        <h1 class="d-flex gap-4 align-items-center justify-content-end display-6 fw-bold text-body-emphasis">
            FindPlaces
            <i class="bi bi-pin-map"></i>
        </h1>
        <p class="mt-3 mb-4 fs-4 text-end text-dark fst-italic">
            Mappa dei luoghi d'interesse della tua comunità universitaria.
        </p>
        <div class="d-grid gap-2 d-flex justify-content-end mb-4 mb-lg-3">
            <a class="d-inline-flex align-items-center btn btn-orange-peel text-dark btn-lg px-4 rounded-4" href="{{ route('findplaces.index') }}">
                Esplora
            </a>
        </div>
    </div>
</div>
  

@endsection
