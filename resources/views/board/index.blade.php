@extends('layouts.app')

@section('content')

<div class="row">
    <div class="text-center mt-3">
        <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Bacheca post</h1>
        <p class="col-lg-8 mt-2 mx-auto fs-4">
            Qui puoi trovare tutti i post pubblicati dagli utenti.
        </p>
    </div>
</div>

<div class="row rounded-4 border bg-hunyadi-yellow shadow-lg p-4 my-3" id="annunci-container">

    @auth
    <!-- checkbox per vedere solo i propri annunci (ajax)-->
    <!-- se l'utente non ha annunci, la checkbox non viene mostrata -->
        @if ($has_annunci)
            <div class="form-check form-switch mt-3 mb-3 d-flex justify-content-center">
                <input class="form-check form-check-input bg-air-sup-blue" type="checkbox" id="flexSwitchCheckDefault" data-id-utente="{{auth()->user()->id}}">
                <label class="form-check form-check-label fs-5" for="flexSwitchCheckDefault">Mostra solo i miei post</label>
            </div>
        @endif
    @endauth

    <div class="album py-2">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-xl-4 g-2" id="annunci-list">
            @foreach($annunci as $annuncio)
            <div class="col">
                <div class="card bg-sea-salt shadow">
                    <div class="card-header bg-air-sup-blue">
                        <h5 class="card-title fw-bold text-center">{{ $annuncio->title }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-center">{{ $annuncio->content }}</p>
                        <p class="card-text text-center">Creato da <span class="fw-bold">{{ $annuncio->user->name }}</span> il <span class="fw-bold">{{ date('d/m/Y', strtotime($annuncio->created_at)) }}</span></p>
                        @auth
                            @if($annuncio->user_id == auth()->user()->id)
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <a href="{{ url('/board/' . $annuncio->id .'/edit') }}" class="btn btn-delft-blue"><i class="bi bi-wrench"></i> Modifica</a>
                                    <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAnnuncioModal" data-id-annuncio="{{ $annuncio->id }}"><i class="bi bi-x-lg"></i> Elimina</a>
                                </div>
                            @endif
                        @endauth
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


<!-- Modale per la conferma di eliminazione dell'annuncio -->
<div class="modal fade" id="deleteAnnuncioModal" tabindex="-1" aria-labelledby="deleteAnnuncioModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-hunyadi-yellow text-black">
                <h5 class="modal-title" id="deleteAnnuncioModalLabel">Conferma eliminazione annuncio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                Sei sicuro di voler eliminare l'annuncio?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                <button type="button" class="btn btn-danger delete_annuncio" id="deleteAnnuncioButton">Elimina</button>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

$(document).ready(function() {

    // script che associa l'id dell'annuncio al bottone di eliminazione del modale
    $('#deleteAnnuncioModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var id = button.data('id-annuncio');
        var modal = $(this);
        modal.find('.modal-footer #deleteAnnuncioButton').attr('data-id-annuncio', id);
    });


    // chiamata ajax all'url di destroy con l'id dell'annuncio per l'eliminazione
    $('.delete_annuncio').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id-annuncio');
        $.ajax({
            url: '/board/' + id + '/destroy',
            type: 'GET',
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                location.reload();
            }
        });
    });

    // chiamata ajax per l'eliminazione dei post più vecchi di 30 giorni
    $('button.btn-danger').click(function(e) {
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

    


    // chiamata ajax per mostrare solo i miei annunci
    $('#flexSwitchCheckDefault').change(function() {
        if ($(this).is(':checked')) {
            idUtente = $(this).data('id-utente');
            $.ajax({
                url: '{{ route("board.my") }}',
                data: {
                    idUtente: idUtente
                },
                type: 'GET',
                success: function(response) {
                    var annunciList = $('#annunci-list');
                    annunciList.empty();

                    response.forEach(function(annuncio) {
                        var annuncioCard = `
                        <div class="col">
                            <div class="card bg-sea-salt shadow">
                                <div class="card-header bg-air-sup-blue">
                                    <h5 class="card-title fw-bold text-center">${annuncio.title}</h5>
                                </div>
                                <div class="card-body">
                                    <p class="card-text text-center">${annuncio.content}</p>
                                    <p class="card-text text-center">Creato il <span class="fw-bold">${new Date(annuncio.created_at).toLocaleDateString()}</span></p>
                                    @auth
                                        @if(auth()->check())
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <a href="/board/${annuncio.id}/edit" class="btn btn-delft-blue"><i class="bi bi-wrench"></i> Modifica</a>
                                                <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAnnuncioModal" data-id-annuncio="${annuncio.id}"><i class="bi bi-x-lg"></i> Elimina</a>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        </div>`;
                        annunciList.append(annuncioCard);
                    });
                }
            });
        } else {
            location.reload();
        }
    });
    
});


</script>
@endsection