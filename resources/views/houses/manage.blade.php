<!-- pagina di gestione delle proprie case -->
@extends('layouts.app')

@section('content')

    <div class="row mt-3">
        <div class="col-12 d-flex justify-content-between align-items-center"> <!-- Aggiungiamo align-items-center per centrare verticalmente -->
            <h1 class="m-0 display-5 fw-bold text-delft-blue text-body-emphasis">Le tue case</h1> <!-- Aggiungiamo m-0 per rimuovere i margini -->
            <a href="{{ route('houses.create') }}" class="btn btn-lg btn-delft-blue align-items-center rounded-2">Aggiungi casa <i class="bi bi-house-add"></i></a> <!-- Aggiungiamo align-items-center anche qui -->
        </div>
    </div>



    <div class="row">
    @foreach ($houses as $house)
    
        <div class="col-md-4 mt-3"> <!-- Utilizziamo col-md-4 per visualizzare tre card per riga su schermi medi e più grandi -->
            <div class="card shadow-sm">

                @if ($house->housecarousels->count() > 0)
                    <!-- con questo codice vedo solo la prima immagine salvata -->
                    @php
                        $firstImage = $house->housecarousels->where('position', 1)->first();
                    @endphp
                    <div>
                        <img src="{{ asset($firstImage->img_path) }}" class="card-img-top w-100" height="250" alt="House Image">
                    </div>
                @else
                    <p>No images available.</p>
                @endif
                <div class="card-body bg-hunyadi-yellow">
                    <a class="text-decoration-none" href="{{ route('houses.show', $house->id) }}">
                        <h5 class="card-title text-delft-blue text-body-emphasis">{{ $house->indirizzo }}, {{ $house->citta }}</h5>
                    </a>

                    <button class="btn btn-orange-peel rounded-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $house->id }}" aria-expanded="false" aria-controls="collapse{{ $house->id }}">
                        Mostra dettagli
                    </button>

                    <a href="{{ route('houses.edit', $house->id) }}" class="btn btn-delft-blue rounded-2"><i class="bi bi-pencil"></i> Modifica</a>
                    <a href='{{ url("houses/$house->id/destroy") }}' class="btn btn-danger rounded-2"><i class="bi bi-x-lg"></i> Elimina</a>

                    <div class="collapse mt-3" id="collapse{{ $house->id }}">
                        <div class="bg-hunyadi-yellow">
                            <p>Numero di stanze: {{ $house->n_stanze }}</p>
                            <p>Superficie: {{ $house->mq }} m²</p>
                            <p>Prezzo: {{ $house->prezzo }} €</p>
                            <p>Libera da: {{ date('d/m/Y', strtotime($house->libera_da)) }}</p> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    </div>

@endsection
