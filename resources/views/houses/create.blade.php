<!-- pagina per inserire le case nel db -->
@extends('layouts.app')

@section('content')

<!-- errore -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row justify-content-center">
    @if (auth()->user()->telefono == '')
        <div class="alert alert-danger mt-3">Per poter inserire una casa o camera devi prima inserire il tuo numero di telefono. <a href="{{ route('settings') }}">Clicca qui</a></div>
    @endif
    <div class="col-lg-8">

        <div class="card mt-4 shadow-lg">
            <div class="card-header text-center fs-4 bg-air-sup-blue">Crea un annuncio di CASA o CAMERA</div>
            <div class="card-body">
                <form method="POST" action="{{ url('/houses')}}" enctype="multipart/form-data">
                    {{ csrf_field() }}   
                    <div class="row mx-2">

                        <div class="col-md-7 d-flex align-items-center py-2">
                            <label for="indirizzo" class="me-2">Indirizzo</label>
                            <input type="text" id="indirizzo" name="indirizzo" class="form-control" placeholder="Inserire l'indirizzo..." value="{{ old('indirizzo') }}">
                        </div>

                        <div class="col-md-5 d-flex align-items-center py-2">
                            <label for="citta" class="me-2">Città</label>
                            <select name="citta" id="citta" required class="form-control">
                            @foreach ($cities as $city)
                                <option value="{{$city->name}}" {{ old('citta') == $city->name ? 'selected' : '' }}>{{$city->name}}</option>
                            @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="prezzo" class="me-2">Prezzo</label>
                            <input type="number" id="prezzo" name="prezzo" class="form-control" placeholder="Inserire il prezzo..." value="{{ old('prezzo') }}">  
                        </div>

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="libera_da" class="me-2 text-nowrap">Libera da</label>
                            <input type="date" id="libera_da" name="libera_da" class="form-control" placeholder="Inserire la data di disponibilità..." value="{{ old('libera_da', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}">
                            
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md py-2">
                            <label for="descrizione" class="form-label mt-2">Descrizione</label>
                            <textarea type="text" id="descrizione" name="descrizione" class="form-control" placeholder="Inserire una descrizione...">{{ old('descrizione') }}</textarea>					
                            
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md align-items-center py-2">
                            <label for="images">Inserire le foto</label><br>
                            <small class="text-muted">Puoi caricare più immagini contemporaneamente nell'ordine che desideri. Non preoccuparti, puoi sempre modificare l'ordine anche in seguito.</small>
                            <br/>
                            <input type="file" class="form-control-file" id="images" name="images[]" multiple>
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="mq" class="me-2">Superficie</label>
                            <input type="number" id="mq" name="mq" class="form-control" placeholder="Inserire i metri quadri..." value="{{ old('mq') }}">
                            
                        </div>

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="n_stanze" class="me-2 text-nowrap">Numero stanze</label>
                            <input type="number" id="n_stanze" name="n_stanze" class="form-control" placeholder="Inserire il numero di stanze" value="{{ old('n_stanze') }}">
                            
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="mq" class="me-2 text-nowrap">Numero bagni</label>
                            <input type="number" id="n_bagni" name="n_bagni" class="form-control" placeholder="Inserire il numero di bagni..." value="{{ old('n_bagni') }}">
                             
                        </div>

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="n_stanze" class="me-2 text-nowrap">Numero stanze libere</label>
                            <input type="number" id="n_stanze_libere" name="n_stanze_libere" class="form-control" placeholder="Numero di stanze libere" value="{{ old('n_stanze_libere') }}">
                            
                        </div>

                    </div>
                    <div class="row mx-2 mb-4 justify-content-center">
                        <label for="" class="form-label fs-5 mt-2 text-center">Seleziona gli elementi presenti</label>    
                        <div class="row my-1">
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-1" autocomplete="off" name="ascensore" value="1" {{ old('ascensore') ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-1">Ascensore</label>
                            </div>
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check ms-auto" id="btn-check-2" autocomplete="off" name="giardino" value="1" {{ old('giardino') ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-2">Giardino</label>
                            </div>
                        </div>
                        <div class="row my-1">
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-3" autocomplete="off" name="posto_auto" value="1" {{ old('posto_auto') ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-3">Posto auto</label>
                            </div>
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-4" autocomplete="off" name="cantina" value="1" {{ old('cantina') ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-4">Cantina</label>
                            </div>
                        </div>
                        <div class="row my-1">
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-5" autocomplete="off" name="soffitta" value="1" {{ old('soffitta') ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-5">Soffitta</label>
                            </div>
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-6" autocomplete="off" name="terrazzo" value="1" {{ old('terrazzo') ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-6">Terrazzo</label>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                    <div class="row mb-0 justify-content-center align-items-center">
                        <div class="col d-flex justify-content-center gap-2">
                            <a href="{{ url()->previous() }}" class="btn btn-lg btn-orange-peel fs-5 rounded-2"><i class="bi bi-arrow-left-circle"></i> Torna indietro</a>
                            <button type="submit" class="btn btn-lg btn-delft-blue fs-5 rounded-2 gap-1">
                            <i class="bi bi-plus-lg"></i> Aggiungi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>

    // jquery: se l'utente non ha un numero di telefono impostato
    // tutti i campi del form sono disabilitati

    $(document).ready(function(){
        if ("{{ auth()->user()->telefono }}" == '') {
            $('input').prop('disabled', true);
            $('textarea').prop('disabled', true);
            $('select').prop('disabled', true);
        }

        // se l'utente inserisce un prezzo/una superficie/un numero di stanze/un numero di stanze libere
        // un numero di bagni
        // minore o uguale a 0 il campo viene settato a 1
        let inputs = ['prezzo', 'mq', 'n_stanze', 'n_stanze_libere', 'n_bagni'];
        inputs.forEach(input => {
            $(`#${input}`).change(function(){
                if ($(this).val() <= 0) {
                    $(this).val(1);
                }
            });
        });



    });




</script>

@endsection
