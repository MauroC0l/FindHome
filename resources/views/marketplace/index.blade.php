@extends('layouts.app')

@section('content')

<!-- Pagina di marketplace  -->
@if ($errors->any())
<div class="alert alert-danger mt-3">
    @foreach ($errors->all() as $error)
        {{ $error }}
    @endforeach
</div>
@endif

<div class="row">
    <div class="text-center mt-3">
        <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Marketplace</h1>
        <p class="col-lg-8 mt-2 mx-auto fs-4">
            Sezione dedicata all'acquisto di libri, appunti, sbobine e materiale vario.
            Cerca tra le sezioni delle varie facoltà.
        </p>
    </div>
</div>

<div class="row rounded-4 border bg-hunyadi-yellow shadow-lg px-4">
  <form method="POST" action="{{ route('marketplace.ricerca') }}" class="my-4">
        @csrf
        <div class="row justify-content-between align-items-center" >
            <div class="col-lg-6 mt-1">
                <select id="facolta" name="facolta" class="form-control">
                    <option value="" selected> Tutte le facoltà</option>
                @foreach ($facolta as $facolta)
                    <option value="{{$facolta->id}}">{{$facolta->codice_classe}} - {{$facolta->name}}</option>
                @endforeach
                </select>
                @error('facolta')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-lg-4 mt-1">
                <input type="text" name="ricerca" placeholder="Cerca libri, appunti, documenti..." class="form-control" width="75%" />
            </div>
            <div class="col-lg-2 mt-1 d-flex justify-content-center align-items-center">
                <button type="submit" class="btn btn-delft-blue fs-5 px-5"><i class="bi bi-search"></i> Cerca</button>
            </div>
        </div>
  </form>
</div>

@endsection