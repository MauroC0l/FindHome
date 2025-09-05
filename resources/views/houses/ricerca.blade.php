@extends('layouts.app')

@section('content')

@if ($errors->any())
  <div class="alert alert-danger mt-3">
      @foreach ($errors->all() as $error)
        {{ $error }}
      @endforeach
  </div>
@endif

<div class="row my-3">
    <h1 class="m-0 display-5 fw-bold text-delft-blue text-body-emphasis">Risultati della ricerca</h1>
</div>

<div class="row">

    <div class="col-lg-3">
        <form method="post" class="rounded-4 border bg-hunyadi-yellow shadow p-3 mb-4" action="{{ route('houses.ricerca') }}">
            @csrf
            <div class="form-group">
                <label for="prezzo">Prezzo</label>
                <div class="row">
                    <div class="col">
                        <input type="number" class="form-control" name="prezzo_min" id="prezzo_min" value="{{ old('prezzo_min', $filters['prezzo_min'] ?? '') }}" placeholder="Min">
                    </div>
                    <div class="col">
                        <input type="number" class="form-control" name="prezzo_max" id="prezzo_max" value="{{ old('prezzo_max', $filters['prezzo_max'] ?? '') }}" placeholder="Max">
                    </div>
                </div>
                
                <label for="libera_da" class="mt-3">Libero da</label>
                <input type="date" class="form-control" name="libera_da" id="libera_da" value="{{ old('libera_da', $filters['libera_da'] ?? '') }}">

                <label for="n_stanze_libere" class="mt-3">Numero di stanze libere</label>
                <input type="number" class="form-control" id="n_stanze_libere" name="n_stanze_libere" value="{{ old('n_stanze_libere', $filters['n_stanze_libere'] ?? '') }}" placeholder="Num." required>

                <label for="n_bagni" class="mt-3">Numero di bagni</label>
                <input type="number" class="form-control" id="n_bagni" name="n_bagni" placeholder="Num.">

               
                    <div class="row my-3">
                        <div class="col d-flex">
                            <input type="checkbox" class="btn-check" id="btn-check-1" autocomplete="off" name="ascensore" value="1">
                            <label class="btn btn-outline-success btn-block w-100" for="btn-check-1">Ascensore</label>
                        </div>
                        <div class="col d-flex">
                            <input type="checkbox" class="btn-check ms-auto" id="btn-check-2" autocomplete="off" name="giardino" value="1">
                            <label class="btn btn-outline-success btn-block w-100" for="btn-check-2">Giardino</label>
                        </div>
                    </div>
                    <div class="row my-3">
                        <div class="col d-flex">
                            <input type="checkbox" class="btn-check" id="btn-check-3" autocomplete="off" name="posto_auto" value="1">
                            <label class="btn btn-outline-success btn-block w-100" for="btn-check-3">Posto auto</label>
                        </div>
                        <div class="col d-flex">
                            <input type="checkbox" class="btn-check" id="btn-check-4" autocomplete="off" name="cantina" value="1">
                            <label class="btn btn-outline-success btn-block w-100" for="btn-check-4">Cantina</label>
                        </div>
                    </div>
                    <div class="row my-3">
                        <div class="col d-flex">
                            <input type="checkbox" class="btn-check" id="btn-check-5" autocomplete="off" name="soffitta" value="1">
                            <label class="btn btn-outline-success btn-block w-100" for="btn-check-5">Soffitta</label>
                        </div>
                        <div class="col d-flex">
                            <input type="checkbox" class="btn-check" id="btn-check-6" autocomplete="off" name="terrazzo" value="1">
                            <label class="btn btn-outline-success btn-block w-100" for="btn-check-6">Terrazzo</label>
                        </div>
                    </div>
            </div>
            <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-delft-blue btn-lg rounded-2 w-50"><i class="bi bi-search"></i> Cerca</button>
            </div>
        </form>
    </div>

    <div class="col-lg-9 album" id="risultati">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 g-3">
            @foreach ($houses as $house)
            <div class="col">
                <div class="card bg-air-sup-blue shadow">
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
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-center">{{ $house->indirizzo }}, {{ $house->citta }}</h5>
                        <p class="text-center" >
                            <span class="fs-5">Prezzo: {{ $house->prezzo }} € </span><br>
                            @if (Auth::check() && Auth::user()->id == $house->user_id)
                            Sei il proprietario di questa casa.
                            @else
                            Libera da: {{ date('d/m/Y', strtotime($house->libera_da)) }} <br>
                            Numero di stanze libere: {{ $house->n_stanze_libere }} <br>
                            @endif
                        </p>
                        @guest
                        <div class="text-center">Fai il LOGIN per vedere i dettagli.</div>
                        @endguest
                        <div class="d-flex justify-content-center align-items-center">
                            @guest
                            <a href="{{ route('houses.show', $house->id) }}" class="btn btn-lg btn-delft-blue w-50 rounded-2 disabled"><i class="bi bi-journal-plus"></i> Dettagli</a>
                            @else
                                @if (Auth::user()->ruolo != 'nonstudente' || Auth::user()->id == $house->user_id)
                                    <a href="{{ route('houses.show', $house->id) }}" class="btn btn-lg btn-delft-blue w-50 rounded-2"><i class="bi bi-journal-plus"></i> Dettagli</a>
                                @endif
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<div class="row mt-2 p-4 d-flex justify-content-center">
    <a href="#" class="btn btn-lg btn-delft-blue col-sm-4 fs-4 text-nowrap"><i class="bi bi-arrow-up-circle"></i> Torna su</a>
</div>
@endsection
