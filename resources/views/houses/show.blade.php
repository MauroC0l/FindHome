<!-- pagina per la casa selezionata tramite id -->
@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">
        <a href="{{ url()->previous() }}" class="col-3 btn btn-lg btn-delft-blue my-3"><i class="bi bi-arrow-left-circle"></i> Torna indietro</a>
    </div>

    <div class="row">
        <div class="text-center my-3">
            <h2 class=" fw-bold fst-italic text-delft-blue">Informazioni dettagliate sulla casa</h1>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 p-4 bg-air-sup-blue rounded-4 shadow-lg">
            <div class="row">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    @if ($house->housecarousels->count() > 0)

                        @foreach ($house->housecarousels as $index => $image)
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $index }}" @if($index == 0) class="active" @endif aria-current="true" aria-label="Slide {{ $index }}"></button>
                        @endforeach

                    @endif
                </div>
                <div class="carousel-inner">
                    @if ($house->housecarousels->count() > 0)

                        @foreach ($house->housecarousels as $index => $image)
                            <div class="carousel-item @if($index == 0) active @endif">
                                <img src="{{ asset($image->img_path) }}" class="" width="100%" height="500" alt="House Image">
                            </div>
                        @endforeach


                    @endif
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                </div>
            </div>
            
            <div class="row my-3">
                <h3 class="text-center">{{$house->indirizzo}}, {{$house->citta}}</h3>
                <p class="text-center">{{$house->descrizione}}</p>

                <div class="col-md">
                    <p class="fs-4">Costo: {{$house->prezzo}} €</p>
                    <p class="fs-4">Libera da: {{ date('d/m/Y', strtotime($house->libera_da)) }}</p>
                    <p class="fs-4 mb-1">Contatti</p>
                    <ul>
                        <li>Nome utente: {{$house->user->name}} {{$house->user->cognome}}</li>
                        <li>Numero di telefono: {{$house->user->telefono}}</li>
                        <li>Email: {{$house->user->email}}</li>
                    </ul>
                </div>
                <div class="col-md">
                    <p>Superficie: {{$house->mq}} m²</p>
                    <p>Numero di stanze: {{$house->n_stanze}}</p>
                    <p>Numero stanze libere: {{$house->n_stanze_libere}}</p>
                    <p>Numero di bagni: {{$house->n_bagni}}</p>

                    <div>
                    @if ($house->posto_auto == 1)
                        <div class="btn m-2 bg-orange-peel btn-small rounded-pill"><i class="bi bi-check-lg"></i> Posto auto</div>
                    @endif

                    @if ($house->giardino == 1)
                        <div class="btn m-2 bg-orange-peel btn-small rounded-pill"><i class="bi bi-check-lg"></i> Giardino</div>
                    @endif

                    @if ($house->cantina == 1)
                        <div class="btn m-2 bg-orange-peel btn-small rounded-pill"><i class="bi bi-check-lg"></i> Cantina</div>
                    @endif

                    @if ($house->soffitta == 1)
                        <div class="btn m-2 bg-orange-peel btn-small rounded-pill"><i class="bi bi-check-lg"></i> Soffitta</div>
                    @endif

                    @if ($house->terrazzo == 1)
                        <div class="btn m-2 bg-orange-peel btn-small rounded-pill"><i class="bi bi-check-lg"></i> Terrazzo</div>
                    @endif

                    @if ($house->ascensore == 1)
                        <div class="btn m-2 bg-orange-peel btn-small rounded-pill"><i class="bi bi-check-lg"></i> Ascensore</div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row justify-content-center">
    <a href="{{ url()->previous() }}" class="col-3 btn btn-lg btn-delft-blue my-3"><i class="bi bi-arrow-left-circle"></i> Torna indietro</a>
    </div>
@endsection

