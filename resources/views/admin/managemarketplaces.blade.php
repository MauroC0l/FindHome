@extends('layouts.app')

@section('content')

<div class="row">

    <!-- tabella con tutti gli oggetti del marketplace e rispettive azioni -->
    <div class="container">
        <div class="text-center mt-3">
            <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Gestione Marketplace</h1>
            <p class="col-lg-8 mt-2 mx-auto fs-5">
                Da qui puoi gestire tutto ciò che riguarda il Marketplace.<br>
                Cerca inserendo la mail dell'utente, il titolo o un codice ISBN.
            </p>
        </div>
    </div>
    <div class="row justify-content-center">
        <!-- barra di ricerca -->
        <div class="col-lg-7 col-md-10 text-center">
            <form action="{{ route('admin.market') }}" method="GET">
                <div class="input-group mb-3">
                    <select class="form-select" name="tipo">
                        <option value="all">Tutti</option>
                        <option value="libro">Libro</option>
                        <option value="appunti">Appunti</option>
                    </select>
                    <input type="text" class="form-control" placeholder="Cerca qualcosa... (email/ISBN)" name="cerca">
                    <button class="btn btn-delft-blue" type="submit">Cerca</button>
                </div>
            </form>
        </div>
    </div>
    
    
    <div class="table-responsive">
        <table class="table">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Titolo</th>
                <th scope="col">Proprietario ann.</th>
                <th scope="col">ISBN</th>
                <th scope="col">Corso</th>
                <th scope="col">Azioni</th>
            </tr>
            </thead>
            <tbody>
            @foreach($marketplaces as $marketplace)
                <tr>
                    <th scope="row">{{ $marketplace->id }}<br> <small><span class='badge text-bg-{{$marketplace->tipo == 'libro' ? 'success':'danger'}}'>{{$marketplace->tipo}}</span></small></th>
                    <td>{{$marketplace->titolo}}</td>
                    <td>{{$marketplace->user->name}} {{$marketplace->user->cognome}}<br> <small>({{$marketplace->user->email}})</small></td>
                    <td>@if($marketplace->tipo == 'libro'){{$marketplace->isbn}}@else/@endif </td>
                    <td>{{$marketplace->course->name}}</td>
                    <td>
                        @if ($marketplace->tipo == 'libro')
                            <a href="{{ route('admin.edit_market_libro', $marketplace->id )}}" class="btn btn-delft-blue"><i class="bi bi-gear"></i> Modifica</a>
                        @else
                            <a href="{{ route('admin.edit_market_appunti', $marketplace->id )}}" class="btn btn-delft-blue"><i class="bi bi-gear"></i> Modifica</a>
                        @endif
                        <button data-bs-toggle="modal" data-bs-target="#deleteMarketplaceModal" class="btn btn-danger" data-id-market="{{$marketplace->id}}"><i class="bi bi-x-lg"></i> Elimina</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

<div>

<!-- modale di conferma eliminazione marketplace -->
<div class="modal fade" id="deleteMarketplaceModal" tabindex="-1" aria-labelledby="deleteMarketplaceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-hunyadi-yellow">
                <h5 class="modal-title" id="deleteMarketplaceModalLabel">Conferma eliminazione oggetto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                Sei sicuro di voler eliminare questo oggetto dal Marketplace?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                <a href="" class="btn btn-danger" id="deleteMarketplaceButton">Elimina</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){

    // aggiungo il link corretto per eliminare l'oggetto al click del bottone
    $('#deleteMarketplaceModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var id = button.data('id-market')
        var modal = $(this)
        modal.find('.modal-footer #deleteMarketplaceButton').attr("href", "/admin/marketplace/delete/" + id);
    })




});

</script>


@endsection