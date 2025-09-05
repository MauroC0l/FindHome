@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">
        <a href="{{ url()->previous() }}" class="col-3 btn btn-lg btn-delft-blue my-3"><i class="bi bi-arrow-left-circle"></i> Torna indietro</a>
    </div>

    <div class="row d-flex justify-content-between align-items-center">
        <div class="col my-3">
            <h2 class="fw-bold fst-italic display-6 text-delft-blue text-nowrap">Dettagli appunti</h2>
        </div>
        @auth
            <div class="col d-flex justify-content-center">
                <button type="button" class="btn btn-lg btn-delft-blue fs-4 ms-auto my-2 text-nowrap"><i class="bi bi-wallet2"></i> {{auth()->user()->portafoglio}}€</button>
            </div>
        @endauth
    </div>

    <div class="row bg-hunyadi-yellow p-4 my-3 rounded-4 shadow-lg">

        <div class="col-md my-2">
            @if ($marketplace->immagine)
                <img src="{{ asset($marketplace->immagine) }}" alt="{{ $marketplace->titolo }}" class="img-fluid">
            @else
                <img src="/storage/images/pexels-marketplace.jpg" alt="{{ $marketplace->titolo }}" class="img-fluid">
            @endif
        </div>

        <div class="col-md d-flex flex-column my-2 text-center justify-content-between">

            <h2>{{ $marketplace->titolo }}</h2>
            <small class="ms-auto">di {{ $marketplace->user->name }}</small>
            <p>{{ $marketplace->descrizione }}</p>
            <p>Corso: {{ $marketplace->course->name }} - Anno: {{ $marketplace->corso }}<br>
            Lingua: {{ $marketplace->lingua }}<br>
            Numero di download: {{ $marketplace->download }}</p>

            @if ($comprato == true)
                <p class="text-secondary">Hai già acquistato questi appunti</p>
            @elseif ($caricato == true)
                <p class="text-secondary">Questo annuncio è tuo</p>
            @else
                <div class="d-flex justify-content-center">
                @if ($marketplace->prezzo)
                    <a href="#" id="btnPay" data-id-marketplace="{{$marketplace->id}}" data-id-user="{{auth()->user()->id}}" data-prezzo="{{$marketplace->prezzo}}" class="btn btn-delft-blue w-25">€ {{$marketplace->prezzo}}</a>
                @else
                    <a href="{{ route('marketplace.download', $marketplace->id) }}" class="btn btn-delft-blue w-25" target="_blank" download="{{ $marketplace->titolo }}">Download</a>
                @endif
                </div>
            @endif
        </div>
    </div>

    <div class="row justify-content-center">
        <a href="{{ url()->previous() }}" class="col-3 btn btn-lg btn-delft-blue my-3"><i class="bi bi-arrow-left-circle"></i> Torna indietro</a>
    </div>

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
                            // porta alla pagina manage (con id utente)
                            window.location.href = '{{ route("marketplace.manage", auth()->user()->id) }}';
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



});
</script>

@endsection