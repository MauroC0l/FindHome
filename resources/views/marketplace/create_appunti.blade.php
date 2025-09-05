<!-- pagina per inserire i libri nel db -->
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
    <div class="col-lg-8">

        <div class="card mt-4 shadow-lg">
            <div class="card-header text-center fs-4 bg-hunyadi-yellow">Crea un annuncio di APPUNTI</div>
            <div class="card-body">
                <form action="{{ url('/marketplace')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}      
                    <!-- token per la sicurezza, serve per autenticare la pagina al database altrimenti non prende i dati -->
                    <div class="row mx-2">
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="titolo" class="me-2 text-nowrap">Titolo</label>
                            <input type="text" id="titolo" name="titolo" class="form-control" placeholder="Inserire il titolo dell'annuncio" value="{{ old('titolo') }}">
                            
                            <input type="hidden" name="autore" value="null">
                            
                        </div>
                    </div>

                    <div class="row mx-2">
                        <div class="col-md-5 d-flex align-items-center py-2">
                            <label for="department_id" class="me-2">Dipartimento</label>
                            <select id="department_id" name="department_id" class="form-control">
                                <option value="" disabled selected hidden> Seleziona dipartimento </option>
                                @foreach($dipartimenti as $dipartimento)
                                    <option value="{{ $dipartimento->id }}" {{ old('department_id') == $dipartimento->id ? 'selected' : '' }}>{{ $dipartimento->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7 d-flex align-items-center py-2">
                            <label for="course_id" class="me-2">Facoltà</label>
                            <select id="course_id" name="course_id" class="form-control">
                                <option value="" disabled selected hidden> Seleziona facoltà </option>
                                @foreach ($facolta as $facolta)
                                    <option value="{{$facolta->id}}" data-dipartimento="{{$facolta->department_id}}" data-anni="{{$facolta->anni}}" {{ old('course_id') == $facolta->id ? 'selected' : '' }}>{{$facolta->codice_classe}} - {{$facolta->name}}</option>
                                @endforeach
                            </select>
                            
                        </div>
                    </div>

                    <div class="row mx-2">
                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="corso" class="me-2 text-nowrap">Anno di corso</label>
                            <select id="corso" name="corso" class="form-control">
                                <option value="" disabled selected hidden> Seleziona anno di corso </option>
                            </select>                    
                            
                        </div>
                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="lingua" class="me-2">Lingua</label>
                            <select name="lingua" id="lingua" required class="form-control">
                                <option value="" disabled selected hidden> Seleziona una lingua </option>
                                <option value="italiano" {{ old('lingua') == 'italiano' ? 'selected' : '' }}>Italiano</option>
                                <option value="inglese" {{ old('lingua') == 'inglese' ? 'selected' : '' }}>Inglese</option>
                                <option value="spagnolo" {{ old('lingua') == 'spagnolo' ? 'selected' : '' }}>Spagnolo</option>
                                <option value="francese" {{ old('lingua') == 'francese' ? 'selected' : '' }}>Francese</option>
                                <option value="tedesco" {{ old('lingua') == 'tedesco' ? 'selected' : '' }}>Tedesco</option>
                                <option value="altro" {{ old('lingua') == 'altro' ? 'selected' : '' }}>Altro</option>
                            </select>
                            
                        </div>
                    </div>

                    <div class="row mx-2">
                        <div class="col-md-6 d-flex align-items-center py-2">
                            <!-- select per decidere se l'appunto lo si vuole mettere a pagamento o gratis -->
                            <label for="gratis" class="me-2 text-nowrap">Vuoi far pagare i tuoi appunti?</label>
                            <select id="gratis" name="gratis" class="form-control">
                                <option value="1" {{ old('gratis') == '1' ? 'selected' : ''}}>No</option>
                                <option value="0" {{ old('gratis') == '0' ? 'selected' : ''}}>Si</option>
                            </select>
                            
                        </div>
                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="prezzo" id="prezzo_label" class="form-label me-2">Prezzo</label>
                            <input type="number" id="prezzo" name="prezzo" class="form-control" placeholder="Inserire il prezzo..." value="{{ old('prezzo')}}">
                            
                        </div>
                    </div>
                    
                    <div class="row mx-2">
                        <div class="col-md py-2">
                            <label for="descrizione" class="form-label mt-2">Descrizione</label>
                            <textarea type="text" id="descrizione" name="descrizione" class="form-control" placeholder="Inserire una descrizione...">{{ old('descrizione')}}</textarea>
                            
                        </div>
                    </div>

                    <input type="hidden" name="isbn" value="null">
                    

                    <input type="hidden" name="tipo" value="appunti">
                    

                    <input type="hidden" name="stato" value="null">
                    

                    <input type="hidden" id="immagine" name="immagine" class="form-control" placeholder="Inserire il link dell'immagine..." value="null">
                    

                    <div class="row mx-2">
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="file" class="me-2 text-nowrap">Carica file</label>
                            <input type="file" id="file" name="file" class="form-control">
                            
                        </div>
                    </div>

                    <div class="row mx-2 mb-3">
                        <div class="col-md-7 d-flex align-items-center py-2">
                        <!-- checkbox per l'utente che dichiara di caricare file di sua proprietà  -->
                            <div class="form-check d-flex align-items-center">
                                <input class="form-check-input" type="checkbox" value="1" id="proprietario" name="proprietario">
                                <label class="form-check label" for="proprietario">
                                    Dichiaro di essere il proprietario del file che sto caricando e di aver letto e accettato i <a href="#">termini e condizioni</a>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-5 align-items-center py-2">
                            <lable for="hidden" class="me-2">Vuoi che l'annuncio sia nascosto per ora?</lable>
                            <select name="hidden" id="hidden" required class="form-control">
                                <option value="" disabled selected hidden> Seleziona un'opzione </option>
                                <option value="0" {{ old('hidden') == '0' ? 'selected' : ''}}>No</option>
                                <option value="1" {{ old('hidden') == '1' ? 'selected' : ''}}>Si</option>
                            </select>
                            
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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        // script per filtrare i corsi in base al dipartimento scelto
        $('#department_id').on('change', function() {
            var selectedDipartimento = $(this).val();
            $('#course_id option').each(function() {
                var dipartimentoId = $(this).data('dipartimento');
                if (dipartimentoId == selectedDipartimento || !selectedDipartimento) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            $('#course_id').val(''); // Deseleziona qualsiasi facoltà selezionata
        });



        // script per ripopolare la select dell'anno di corso in base alla facoltà selezionata
        var oldCourseId = "{{ old('course_id') }}";
        var oldCorso = "{{ old('corso') }}";

        if (oldCourseId) {
            var selectedFacolta = $('#course_id').find('option[value="' + oldCourseId + '"]');
            var anniCorso = selectedFacolta.data('anni');
            var selectAnnoCorso = $('#corso');

            // Svuota la selezione dell'anno di corso
            selectAnnoCorso.empty();

            // Genera le opzioni per l'anno di corso da 1 fino al numero massimo di anni del corso
            for (var i = 1; i <= anniCorso; i++) {
                var option = $('<option>', {
                    value: i,
                    text: 'Anno ' + i
                });
                if (i == oldCorso) {
                    option.attr('selected', 'selected');
                }
                selectAnnoCorso.append(option);
            }
        }

        // Aggiungi anche l'evento change per il caso in cui l'utente cambia la facoltà manualmente
        $('#course_id').change(function(){
            var anniCorso = $(this).find(':selected').data('anni'); // Ottieni il numero di anni del corso
            var selectAnnoCorso = $('#corso'); // Seleziona il campo per l'anno di corso

            // Svuota la selezione dell'anno di corso
            selectAnnoCorso.empty();

            // Genera le opzioni per l'anno di corso da 1 fino al numero massimo di anni del corso
            for (var i = 1; i <= anniCorso; i++) {
                selectAnnoCorso.append($('<option>', {
                    value: i,
                    text: 'Anno ' + i
                }));
            }
        });

        
        // script che rileva se far vedere o no il campo prezzo in base alla scelta di far pagare o meno l'appunto
        // di default al caricamento della pagina il campo gratis è settato a 0, quindi il campo prezzo è nascosto
        if($('#gratis').val() == 1) {
            $('#prezzo').hide();
            $('#prezzo_label').hide();
            $('#prezzo').val('0');
        }

        $('#gratis').change(function() {
            if(this.value == 1) {
                $('#prezzo').hide();
                $('#prezzo_label').hide();
                $('prezzo').val('0');
            } else {
                $('#prezzo').show();
                $('#prezzo_label').show();
            }
        });
        
        // controllo che se nel campo prezzo viene inserito un valore negativo, lo setto a 1
        $('#prezzo').change(function() {
            if(this.value <= 0 && $('#gratis').val() == 0){
                this.value = 1;
            }
        });


       
    });


    


    // disabilito il submit e lo riattivo solo se la checkbox proprietario è stata
    // selezionata
    $('button[type="submit"]').prop('disabled', true);
    $('#proprietario').change(function() {
        if(this.checked) {
            $('button[type="submit"]').prop('disabled', false);
        } else {
            $('button[type="submit"]').prop('disabled', true);
        }
    });



</script>

@endsection
