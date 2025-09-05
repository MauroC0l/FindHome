@extends('layouts.app')

@section('content')

<!-- Pagina riccerca case (primaria) -->

@if ($errors->any())
  <div class="alert alert-danger mt-3">
      @foreach ($errors->all() as $error)
        {{ $error }}
      @endforeach
  </div>
@endif

<div class="row">
    <div class="text-center mt-3">
        <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">FindHome</h1>
        <p class="col-lg-8 mt-2 mx-auto fs-4">
            Strumento dedicato alla ricerca di case e camere disponibili all'affitto. 
            Consulta gli annunci pubblicati da altri studenti e locatari.
        </p>
    </div>
</div>

<div class="row rounded-4 border bg-hunyadi-yellow shadow-lg px-4">
  <form method="post" action="{{ route('houses.ricerca') }}" class="my-4">
  @csrf
        <div class="row row-cols-sm-auto justify-content-between align-items-center" >
            <div class="col-12 mt-1">
                <label for="n_stanze_libere">Numero di stanze libere</label>
                <input type="number" class="form-control" id="n_stanze_libere" name="n_stanze_libere" placeholder="Numero">
            </div>
            <div class="col-12 mt-1">
                <label for="libera_da">Libero da</label>
                 <input type="date" class="form-control" name="libera_da" id="libera_da">
            </div>
            <div class="col-12 mt-1">
                <label for="prezzo"> Prezzo </label>
                <div class="d-flex gap-2">
                  <input type="number" class="form-control" name="prezzo_min" id="prezzo_min" placeholder="Min">
                  <input type="number" class="form-control" name="prezzo_max" id="prezzo_max" placeholder="Max">
                </div>
            </div>
            <div class="col-12 mt-1 d-flex justify-content-center align-items-center">
                <button type="submit" class="btn btn-delft-blue fs-5 mt-4 px-5"><i class="bi bi-search"></i> Cerca</button>
            </div>
        </div>
  </form>
</div>

<div class="row mt-2">
    <div class="text-center mt-4">
        <h2 class="fw-bold text-delft-blue">Ultime aggiunte</h1>
    </div>
</div>

<div class="row mt-3 gap-4">
  @foreach($houses as $house)
    <div class="col-md rounded-4 border bg-air-sup-blue shadow-lg px-3 py-3">
      <div id="carousel-{{$house->id}}" class="carousel slide" data-bs-ride="carousel">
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
                    <img src="{{ asset($image->img_path) }}" class="" width="100%" height="250" alt="House Image">
                </div>
            @endforeach


          @endif
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{$house->id}}" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{$house->id}}" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>

      <div class="text-center my-3">
          <h4>{{$house->indirizzo}}</h1>
      </div>
      

      @guest 
        <p class="text-center">Per visualizzare i dettagli devi effettuare il login</p>
      @endguest
      @auth
        @if (Auth::user()->ruolo != 'nonstudente')
          <div class="d-flex justify-content-center align-items-center">
            <a class="btn btn-delft-blue text-sea-salt btn-lg px-3 rounded-2" href="{{ route('houses.show', $house->id) }}">Vedi</a>
          </div>
        @endif
      @endauth
        
    </div>
  @endforeach
</div>

@endsection
