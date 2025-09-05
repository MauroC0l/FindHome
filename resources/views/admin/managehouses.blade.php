@extends('layouts.app')

@section('content')

<div class="row">

    <!-- tabella con tutte le case e rispettive azioni -->
    <div class="container">
        <div class="text-center mt-3">
            <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Gestione Case</h1>
            <p class="col-lg-8 mt-2 mx-auto fs-5">
                Da qui puoi gestire tutte le case del sito.
            </p>
        </div>
    </div>
    <div class="row justify-content-center">
        <!-- barra di ricerca -->
        <div class="col-md-6">
            <form action="{{ route('admin.houses') }}" method="GET">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Cerca una casa (via dell'immobile o email del proprietario)..." name="cerca">
                    <button class="btn btn-delft-blue" type="submit">Cerca</button>
                </div>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <div class="container">
            </div>
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Via</th>
                <th scope="col">Proprietario</th>
                <th scope="col">Creata</th>
                <th scope="col">Ultima modifica</th>
                <th scope="col">Azioni</th>
            </tr>
            </thead>
            <tbody>
            @foreach($houses as $house)
                <tr>
                    <th scope="row">{{ $house->id }}</th>
                    <td>{{$house->indirizzo}}, {{$house->citta}}</td>
                    <td>{{$house->user->name}} {{$house->user->cognome}}<br> <small>({{$house->user->email}})</small></td>
                    <td>{{$house->created_at}}</td>
                    <td>{{$house->updated_at}}</td>
                    <td>
                        <a href="{{ route('admin.edit_house', $house->id)}}" class="btn btn-delft-blue"><i class="bi bi-gear"></i> Modifica</a>
                        <button data-bs-toggle="modal" data-bs-target="#deleteHouseModal" class="btn btn-danger" data-id-house="{{$house->id}}"><i class="bi bi-x-lg"></i> Elimina</button>

                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
<div>

<!-- modale di conferma eliminazione casa -->
<div class="modal fade" id="deleteHouseModal" tabindex="-1" aria-labelledby="deleteHouseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-hunyadi-yellow">
                <h5 class="modal-title" id="deleteHouseModalLabel">Conferma eliminazione casa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                Sei sicuro di voler eliminare l'annuncio di questa casa?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                <a href="" class="btn btn-danger" id="deleteHouseButton">Elimina</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){

    // aggiungo il link corretto per eliminare la casa al click del bottone
    $('#deleteHouseModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var id = button.data('id-house')
        var modal = $(this)
        modal.find('.modal-footer #deleteHouseButton').attr("href", "/admin/houses/delete/" + id);
    })




});

</script>


@endsection