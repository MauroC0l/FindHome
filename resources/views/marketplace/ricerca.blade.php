@extends('layouts.app')

@section('content')

<div class="row rounded-4 border bg-hunyadi-yellow shadow-lg px-4 my-4">
  <form method="POST" action="{{ route('marketplace.ricerca') }}" class="my-4">
        @csrf
        <div class="row justify-content-between align-items-center" >
            <div class="col-lg-6 mt-1">
                <select id="facolta" name="facolta" class="form-control">
                    <option value="" selected> Tutte le facoltà</option>
                    @foreach ($facoltas as $fac)
                        <option value="{{$fac->id}}" {{ old('facolta', $filters['facolta'] ?? '') == $fac->id ? 'selected' : '' }}>{{$fac->codice_classe}} - {{$fac->name}}</option>
                    @endforeach
                </select>
                @error('facolta')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-lg-4 mt-1">
                <input type="text" name="ricerca" placeholder="Cerca libri, appunti, documenti..." value="{{ old('ricerca', $filters['ricerca'] ?? '') }}" class="form-control" width="75%" />
            </div>
            <div class="col-lg-2 mt-1 d-flex justify-content-center align-items-center">
                <button type="submit" class="btn btn-delft-blue fs-5 px-5"><i class="bi bi-search"></i> Cerca</button>
            </div>
        </div>
  </form>
</div>

<div class="row my-4">
    <div class="d-flex justify-content-between">
        <h1 class="m-0 display-5 fw-bold text-delft-blue text-body-emphasis">Risultati della ricerca</h1>
        @auth
            <button type="button" class="btn btn-delft-blue fs-4 btn-lg text-nowrap"><i class="bi bi-wallet2"></i> {{auth()->user()->portafoglio}} €</button>
        @endauth
    </div>
</div>

@if ($errors->any())
<div class="my-3">
    @foreach ($errors->all() as $error)
        {{ $error }}
    @endforeach
</div>
@endif

<div class="row">
    <div class="album py-2">
        <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-4 g-3">
        @foreach ($marketplaces as $item)
            @if ($item->hidden == 0)
                <div class="col">
                    <div class="card bg-hunyadi-yellow shadow">
                        <div class="card position-relative">
                            @php
                                $preferito = false;
                                foreach ($oggetti_preferiti as $pref) {
                                    if ($pref->id == $item->id) {
                                        $preferito = true;
                                        break;
                                    }
                                }
                            @endphp
                        
                            <div class="position-absolute top-0 end-0 mt-2 me-2">
                                @if ($preferito)
                                    <a href="#" class="btn btn-link text-danger rimuovi_preferito" data-id-marketplace="{{$item->id}}" data-id-user="{{auth()->user()->id}}"><i class="bi bi-heart-fill"></i></a>
                                @else
                                    <a href="#" class="btn btn-link text-danger aggiungi_preferito" data-id-marketplace="{{$item->id}}" data-id-user="{{auth()->user()->id}}"><i class="bi bi-heart"></i></a>
                                @endif
                            </div>
                        
                            @if ($item->immagine != null)
                                <img src="{{ asset($item->immagine) }}" class="card-img-top w-100">
                            @else
                                <img src="/storage/images/pexels-marketplace.jpg" class="card-image-top w-100" alt="...">
                            @endif
                        </div>

                        <div class="card-body">

                            <h5 class="card-title fw-bold text-center">{{ $item->titolo }}</h5>
                            <p class="text-end ms-auto text-muted">Caricato da: {{ $item->user->name }}</p>
                            @if ($item->tipo == "libro")
                                <p class="card-text mb-0">Autore: {{ $item->autore }}<br/>
                                Stato: {{ $item->stato }}<br/>
                                Corso: {{ $item->course->name }} <br/> Anno: {{$item->corso}}</p>
                                <small class="text-muted">ISBN: {{ $item->isbn }}</small>
                                <br/><br/>
                                
                                @if ($item->user_id == auth()->user()->id)
                                    <p class="text-muted mb-1">Questo annuncio è tuo!</p>
                                    <a href="{{ route('marketplace.show_libro', $item->id) }}" class="btn btn-delft-blue"><i class="bi bi-eye"></i> Dettagli</a>
                                @else
                                    <a href="{{ route('marketplace.show_libro', $item->id) }}" class="btn btn-delft-blue"><i class="bi bi-eye"></i> Dettagli</a>
                                    <a href="#" id="btnPayBook" data-id-marketplace="{{$item->id}}" data-id-user="{{auth()->user()->id}}" class="btn btn-delft-blue">€ {{$item->prezzo}}</a>
                                @endif
                            @else
                                <p class="card-text">Corso: {{ $item->course->name }} <br/> Anno: {{$item->corso}}</p>
                                @auth

                                    <!-- se l'utente ha già acquistato questo oggetto -->
                                    @php
                                        $acquistato = false;
                                        foreach ($oggetti_comprati as $comprato) {
                                            if ($comprato->id == $item->id) {
                                                $acquistato = true;
                                                break;
                                            }
                                        }
                                    @endphp

                                    <!-- se l'utente è l'autore dell'oggetto -->
                                    @if ($item->user_id == auth()->user()->id)
                                        <p class="text-muted">Questo annuncio è tuo!</p>
                                        <a href="{{ route('marketplace.show_appunti', $item->id) }}" class="btn btn-delft-blue text-nowrap"><i class="bi bi-eye"></i> Dettagli</a>
                                    @elseif ($acquistato)
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('marketplace.show_appunti', $item->id) }}" class="btn btn-delft-blue text-nowrap"><i class="bi bi-eye"></i> Dettagli</a>
                                            <button class="btn btn-secondary text-nowrap" disabled>Nella tua raccolta!</button>
                                        </div>
                                    @else
                                        <!-- se l'oggeto non è stato acquistato -->
                                        <a href="{{ route('marketplace.show_appunti', $item->id) }}" class="btn btn-delft-blue"><i class="bi bi-eye"></i> Dettagli</a>
                                        @if ($item->prezzo)
                                            <a href="#" id="btnPay" data-id-marketplace="{{$item->id}}" data-id-user="{{auth()->user()->id}}" data-prezzo="{{$item->prezzo}}" class="btn btn-delft-blue">€ {{$item->prezzo}}</a>
                                        @else
                                            <a href="{{ route('marketplace.download', $item->id) }}" class="btn btn-delft-blue" target="_blank" download="{{ $item->titolo }}"><i class="bi bi-download"></i> Download</a>
                                        @endif
                                    @endif
                                    
                                @endauth

                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
        </div>
    </div>
</div>
<div class="row mt-2 p-4 d-flex justify-content-center">
    <a href="#" class="btn btn-lg btn-delft-blue col-sm-4 fs-4 text-nowrap"><i class="bi bi-arrow-up-circle"></i> Torna su</a>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){


    // Quando viene cliccato il pulsante per l'acquisto di un appunto
    $('#btnPay').click(function(e){
        
        e.preventDefault(); // Previeni il comportamento predefinito del link

        var prezzo = $(this).data('prezzo');
        var idItem = $(this).data('id-marketplace');
        var idUser = $(this).data('id-user');

        // chiamata ajax per ritornare quanti soldi ha l'utente
        $.ajax({
            url: '{{ route("marketplace.saldo") }}', // Imposta il percorso del controller e della funzione
            method: 'POST', // Utilizza il metodo POST
            data: {
                '_token': '{{ csrf_token() }}', // Aggiungi il token CSRF
                'idItem': idItem, // Passa l'ID dell'elemento
                'idUser': idUser // Passa l'ID dell'utente
            },
            success: function(response){
                // nella risposta ha i soldi quindi faccio il check con il prezzo dell'oggetto
                if(response < prezzo){
                    alert('Non hai abbastanza soldi per acquistare questo oggetto');
                } else {
                    // Invia una richiesta AJAX
                    $.ajax({
                        url: '{{ route("marketplace.pagamento") }}', // Imposta il percorso del controller e della funzione
                        method: 'POST', // Utilizza il metodo POST
                        data: {
                            '_token': '{{ csrf_token() }}', // Aggiungi il token CSRF
                            'idItem': idItem, // Passa l'ID dell'elemento
                            'idUser': idUser // Passa l'ID dell'utent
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
                }
            },
            error: function(xhr, status, error){
                // Gestisci eventuali errori
                console.error(xhr.responseText);
            }
        });
        
    });




    // quando clicco compra su un libro
    $('#btnPayBook').click(function(e){
        e.preventDefault(); // Previeni il comportamento predefinito del link

        // Ottieni l'ID dell'elemento dall'attributo data
        var itemId = $(this).data('id-marketplace')
        var userId = $(this).data('id-user')

        // Invia una richiesta AJAX
        $.ajax({
            url: '{{ route("marketplace.pagamento") }}', // Imposta il percorso del controller e della funzione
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

    // quando clicco su aggiungi_preferito
    $('.aggiungi_preferito').click(function(e){
        e.preventDefault(); // Previeni il comportamento predefinito del link

        // Ottieni l'ID dell'elemento dall'attributo data
        var itemId = $(this).data('id-marketplace')
        var userId = $(this).data('id-user')

        // Invia una richiesta AJAX
        $.ajax({
            url: '{{ route("favorite.set_preferito") }}',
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