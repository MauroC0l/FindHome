<!-- pagina di gestione dei libri -->
@extends('layouts.app')

@section('content')

<div class="row mt-3">
    <div class="col-12 d-flex justify-content-between align-items-center"> 
        <h1 class="m-0 display-5 fw-bold text-delft-blue text-body-emphasis">Gestione annunci</h1>
        <a type="button" class="btn btn-lg btn-delft-blue align-items-center rounded-2" data-bs-toggle="modal" data-bs-target="#modalTipoFile" class="btn btn-primary align-items-center">Aggiungi un annuncio <i class="bi bi-plus-lg"></i></a>
    </div>
</div>

<div class="row my-4">
    <div class="col-md-6 my-3">
        <h4>Annunci creati da te</h4>
        @php
            # variabile per tenere aperto solo il primo accordion
            $isFirst = true;
        @endphp
        @foreach ($marketplaces as $marketplace)
            <div class="accordion" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{$marketplace->id}}" aria-expanded="false" aria-controls="collapse-{{$marketplace->id}}">
                        @if ($marketplace->tipo == 'libro' and $marketplace->acquistato == '1')
                            <span class="badge bg-success me-3">Libro venduto</span>
                        @elseif ($marketplace->tipo == 'libro' and $marketplace->acquistato == '0')
                            <span class="badge bg-warning me-3">Libro in vendita</span>
                        @elseif ($marketplace->tipo == 'appunti' and $marketplace->prezzo > 0)
                            <span class="badge bg-info me-3">Appunti in vendita</span>
                        @elseif ($marketplace->tipo == 'appunti' and $marketplace->gratis == '1')
                            <span class="badge bg-secondary me-3">Appunti</span>
                        @endif
                        {{ $marketplace->titolo }}
                        </button>
                    </h2>   
                    <div id="collapse-{{$marketplace->id}}" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="row">
                                <div class="col-md-5 d-flex align-items-center">
                                    <p class="mb-0">Caricato il {{ date('d/m/Y', strtotime($marketplace->created_at )) }}</p>
                                    @if ($marketplace->tipo == "appunti" and $marketplace->digitale == true)
                                        <p class="mb-0"> Numero di download: {{ $marketplace->download }}</p>
                                    @endif
                                </div>
                                <div class="col-md-7 d-flex justify-content-end align-items-center gap-2">
                                @if ($marketplace->tipo == 'appunti')
                                    <a href="{{ route('marketplace.show_appunti', $marketplace->id) }}" class="btn btn-sm btn-delft-blue float-end"><i class="bi bi-journal-plus"></i> Dettagli</a>
                                @elseif ($marketplace->tipo == 'libro')
                                    <a href="{{ route('marketplace.show_libro', $marketplace->id) }}" class="btn btn-sm btn-delft-blue float-end"><i class="bi bi-journal-plus"></i> Dettagli</a>
                                @endif
                                @if ($marketplace->tipo == 'libro')
                                    <a href="{{ route('marketplace.edit_libro', $marketplace->id) }}" class="btn btn-orange-peel btn-sm"><i class="bi bi-wrench"></i> Modifica</a>
                                @else
                                    <a href="{{ route('marketplace.edit_appunti', $marketplace->id) }}" class="btn btn-orange-peel btn-sm"><i class="bi bi-wrench"></i> Modifica</a>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @php
                # dopo il primo accordion, isFirst diventa false, così gli altri rimangono chiusi
                $isFirst = false;
            @endphp
        @endforeach
    </div>

    <div class="col-md-6 ps-4 my-3">
        <h4><i class="bi bi-bag-fill"></i> I tuoi acquisti</h4>
        @if ($oggetti_comprati == null)
            <p>Non hai ancora acquistato nulla.</p>
        @else
            @foreach ($oggetti_comprati as $oggetto)
                <div class="list-group list-group-flush">
                    <div class="list-group-item">
                        @if ($oggetto->marketplace->tipo == "libro")
                            <span class="badge bg-hunyadi-yellow me-1">Libro</span>
                            <a href="{{ route('marketplace.show_libro', $oggetto->marketplace->id) }}" class="link-dark link-underline-opacity-0">{{ $oggetto->marketplace->titolo }}</a>
                        @else
                            <span class="badge bg-air-sup-blue me-1">Appunti</span>
                            <a href="{{ route('marketplace.show_appunti', $oggetto->marketplace->id) }}" class="link-dark link-underline-opacity-0">{{ $oggetto->marketplace->titolo }}</a>
                            <a href="{{ route('marketplace.download', $oggetto->marketplace->id) }}" class="btn btn-orange-peel btn-sm float-end"><i class="bi bi-download"></i> Scarica</a>
                        @endif
                    </div>
                </div>

<div class="col-md-1">
</div>
            @endforeach
        @endif 

        <hr/>

        <h4><i class="bi bi-cloud-arrow-down-fill"></i> I tuoi download</h4>
        @if ($oggetti_scaricati == null)
            <p>Non hai ancora scaricato nulla.</p>
        @else
            @foreach ($oggetti_scaricati as $oggetto)
                <div class="list-group list-group-flush">
                    <div class="list-group-item">
                        {{ $oggetto->marketplace->titolo }}
                        <a href="{{ route('marketplace.download', $oggetto->marketplace->id) }}" class="btn btn-orange-peel btn-sm float-end"><i class="bi bi-download"></i> Scarica</a>
                    </div>
                </div>
            @endforeach
    
        @endif 


        <hr/>
        <h4><i class="bi bi-search-heart-fill"></i> I tuoi preferiti</h4>
        @if ($oggetti_preferiti == null)
            <p>Non hai ancora aggiunto nulla ai preferiti.</p>
        @else
            @foreach ($oggetti_preferiti as $oggetto)
                <div class="list-group list-group-flush">
                    @if ($oggetto->marketplace->hidden == false)
                        <div class="list-group-item">
                            {{ $oggetto->marketplace->titolo }}
                            <a href="#" class="btn btn-danger btn-sm float-end rimuovi_preferito ms-2" data-id-marketplace="{{$oggetto->marketplace->id}}" data-id-user="{{auth()->user()->id}}">Rimuovi</a>

                            @if ($oggetto->marketplace->tipo == 'appunti')
                                <a href="{{ route('marketplace.show_appunti', $oggetto->marketplace->id) }}" class="btn btn-sm btn-delft-blue float-end"><i class="bi bi-journal-plus"></i> Dettagli</a>
                            @elseif ($oggetto->marketplace->tipo == 'libro')
                                <a href="{{ route('marketplace.show_libro', $oggetto->marketplace->id) }}" class="btn btn-sm btn-delft-blue float-end"><i class="bi bi-journal-plus"></i> Dettagli</a>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>

</div>

<!-- Modale che chiede che tipo di annuncio si vuole creare -->
<div class="modal fade" id="modalTipoFile" tabindex="-1" aria-labelledby="modalTipoFileLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fw-bold" id="modalTipoFileLabel">Aggiungi un annuncio</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-center fs-5">Cosa vuoi mettere sul Marketplace?</p>
            </div>
            <div class="modal-footer d-flex justify-content-center align-items-center gap-1">
                <a href="{{ route('marketplace.create_libro')}}" class="btn btn-lg btn-orange-peel">Vendi un libro</a>
                <a href="{{ route('marketplace.create_appunti')}}" class="btn btn-lg btn-delft-blue">Carica appunti</a>
            </div>
        </div>
    </div>
</div>
   
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    // quando clicco su rimuovi_preferito
    $('.rimuovi_preferito').click(function(e){
        e.preventDefault(); // Previeni il comportamento predefinito del link

        // Ottieni l'ID dell'elemento dall'attributo data
        var itemId = $(this).data('id-marketplace')
        var userId = $(this).data('id-user')

        // Invia una richiesta AJAX
        $.ajax({
            url: '{{ route("favorite.remove_preferito") }}',
            method: 'POST', // Utilizza il metodo POST
            data: {
                '_token': '{{ csrf_token() }}', // Aggiungi il token CSRF
                'idItem': itemId, // Passa l'ID dell'elemento
                'idUser': userId, // Passa l'ID dell'utente
            },
            success: function(response){
                // Ricarica la pagina
                location.reload();
            },
            error: function(xhr, status, error){
                // Gestisci eventuali errori
                console.error(xhr.responseText);
            }
        });
    });

});
</script>

@endsection
