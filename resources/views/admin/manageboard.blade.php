@extends('layouts.app')

@section('content')

<div class="row">
    <!-- tabella con tutti i post e rispettive azioni -->
    <div class="container">
        <div class="text-center mt-3">
            <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Gestione Bacheca</h1>
            <p class="col-lg-8 mt-2 mx-auto fs-5">
                Da qui puoi gestire tutti i post della bacheca.
            </p>
        </div>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <!-- bottone per chiamare la funzione di eliminazione degli annunci più vecchi di 30 giorni -->
                <p class="fs-6 text-center text-md-start">Elimina annunci più vecchi di 30 giorni:                      
                    <button class="btn btn-sm btn-danger fs-6 rounded-2 gap-1 remove_old">
                        <i class="bi bi-trash"></i>
                    </button>
                </p>
            </div>
            <!-- barra di ricerca -->
            <div class="col-md-6">
                <form action="{{ route('admin.board') }}" method="GET">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Cerca un post..." name="cerca">
                        <button class="btn btn-delft-blue" type="submit">Cerca</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Titolo</th>
                        <th scope="col">Creato da</th>
                        <th scope="col">Creato il</th>
                        <th scope="col">Ultima modifica</th>
                        <th scope="col">Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                    <tr>
                        <th scope="row">{{ $post->id }}</th>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->user->name }}</td>
                        <td>{{ $post->created_at }}</td>
                        <td>{{ $post->updated_at }}</td>
                        <td>
                            <a href="{{ route('admin.edit_board', $post->id)}}" class="btn btn-delft-blue"><i class="bi bi-gear"></i> Modifica</a>
                            <button data-bs-toggle="modal" data-bs-target="#deletePostModal" class="btn btn-danger" data-id-post="{{$post->id}}"><i class="bi bi-x-lg"></i> Elimina</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- modale di conferma eliminazione post -->
<div class="modal fade" id="deletePostModal" tabindex="-1" aria-labelledby="deletePostModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-hunyadi-yellow">
                <h5 class="modal-title" id="deletePostModalLabel">Conferma eliminazione post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                Sei sicuro di voler eliminare questo post?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                <a href="" class="btn btn-danger" id="deletePostButton">Elimina</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){

    // aggiungo il link corretto per eliminare la casa al click del bottone
    $('#deletePostModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var postId = button.data('id-post');
        var modal = $(this);
        modal.find('.modal-footer #deletePostButton').attr('href', '/admin/board/delete/' + postId);
    });

    // chiamata ajax per l'eliminazione dei post più vecchi di 30 giorni
    $('button.remove_old').click(function(e) {
        e.preventDefault();
        $.ajax({
            url: '/board/destroy_old',
            type: 'GET',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                location.reload();
            }
        });
    });

});
</script>

@endsection
