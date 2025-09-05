@extends('layouts.app')

@section('content')

<div class="row">

    <!-- tabella con tutti gli utenti e rispettive azioni -->
    <div class="container">
        <div class="text-center mt-3">
            <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Gestione Utenti</h1>
            <p class="col-lg-8 mt-2 mx-auto fs-5">
                Da qui puoi gestire gli utenti del sito.
            </p>
        </div>
    </div>
    <table class="table">
        <div class="container">
            <div class="row justify-content-center">
                <!-- barra di ricerca -->
                <div class="col-md-6">
                    <form action="{{ route('admin.users') }}" method="GET">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Cerca un utente..." name="cerca">
                            <button class="btn btn-delft-blue" type="submit">Cerca</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Cognome</th>
            <th scope="col">Email</th>
            <th scope="col">Ruolo</th>
            <th scope="col">Azioni</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <th scope="row">{{ $user->id }}</th>
                <td>{{$user->name}}</td>
                <td>{{$user->cognome}}</td>
                <td>{{$user->email}}</td>
                <td>{{$user->ruolo}}</td>
                <td>
                    <a href="{{ route('admin.edit_user', $user->id) }}" class="btn btn-delft-blue"><i class="bi bi-gear"></i> Modifica</a>
                    <button data-bs-toggle="modal" data-bs-target="#deleteUserModal" class="btn btn-danger" data-id-utente="{{$user->id}}"><i class="bi bi-x-lg"></i> Elimina</button>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

<div>

<!-- modale di conferma eliminazione utente -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-hunyadi-yellow">
                <h5 class="modal-title" id="deleteUserModalLabel">Conferma eliminazione utente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                Sei sicuro di voler eliminare l'utente?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                <a href="" class="btn btn-danger" id="deleteUserButton">Elimina</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){

    // aggiungo il link corretto per eliminare l'utente al click del bottone
    $('#deleteUserModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var id = button.data('id-utente')
        var modal = $(this)
        modal.find('.modal-footer #deleteUserButton').attr("href", "/admin/users/delete/" + id);
    })




});

</script>


@endsection