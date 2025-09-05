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
            <div class="card-header text-center fs-4 bg-hunyadi-yellow">Crea un annuncio di un LIBRO</div>
            <div class="card-body">
                <form action="{{ url('/marketplace')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}      
                    <!-- token per la sicurezza, serve per autenticare la pagina al database altrimenti non prende i dati -->
                    <div class="row mx-2">
                        <div class="col-md-7 d-flex align-items-center py-2">
                            <label for="titolo" class="me-2">Titolo</label>
                            <input type="text" id="titolo" name="titolo" class="form-control" placeholder="Inserire il titolo dell'annuncio" value="{{old('titolo')}}">
                            
                        </div>
                        <div class="col-md-5 d-flex align-items-center py-2">
                            <label for="autore" class="me-2">Autore</label>
                            <input type="text" id="autore" name="autore" class="form-control" placeholder="Inserire l'autore..." value="{{old('autore')}}">
                            
                        </div>
                    </div>

                    <div class="row mx-2">
                        <div class="col-md-5 d-flex align-items-center py-2">
                            <label for="department_id" class="me-2">Dipartimento</label>
                            <select id="department_id" name="department_id" class="form-control">
                                <option value="" disabled selected hidden> Seleziona dipartimento </option>
                                @foreach($dipartimenti as $dipartimento)
                                    <option value="{{ $dipartimento->id }}" {{ old('department_id') == $dipartimento->id ? 'selected' : ''}}>{{ $dipartimento->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7 d-flex align-items-center py-2">
                            <label for="course_id" class="me-2">Facoltà</label>
                            <select id="course_id" name="course_id" class="form-control">
                                <option value="" disabled selected hidden> Seleziona facoltà </option>
                                @foreach ($facolta as $facolta)
                                    <option value="{{$facolta->id}}" data-dipartimento="{{$facolta->department_id}}" data-anni="{{$facolta->anni}}" {{ old('course_id') == $facolta->id ? 'selected' : ''}}>{{$facolta->codice_classe}} - {{$facolta->name}}</option>
                                @endforeach
                            </select>
                            
                        </div>    
                    </div>

                    <div class="row mx-2">
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="corso" class="me-2 text-nowrap">Anno di corso</label>
                            <select id="corso" name="corso" class="form-control">
                                <option value="" disabled selected hidden> Seleziona anno di corso </option>
                            </select>                    
                            
                        </div>
                        <div class="col-md-3 d-flex align-items-center py-2">
                            <input type="hidden" name="gratis" value="0">

                            <label for="prezzo" class="me-2">Prezzo</label>
                            <input type="number" id="prezzo" name="prezzo" class="form-control" placeholder="Inserire il prezzo..." value="{{old('prezzo')}}">
                            
                        </div>
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="isbn" class="me-2">ISBN</label>
                            <input type="text" id="isbn" name="isbn" class="form-control" placeholder="Inserire l'ISBN..." value="{{old('isbn')}}">
                           
                        </div>
                    </div>
                    <div class="row mx-2">
                        <div class="col-md py-2">
                            <label for="descrizione" class="form-label mt-2">Descrizione</label>
                            <textarea type="text" id="descrizione" name="descrizione" class="form-control" placeholder="Inserire una descrizione...">{{ old('descrizione') }}</textarea>
                            
                        </div>
                    </div>
                    
                    <input type="hidden" name="tipo" value="libro">
                    

                    <div class="row mx-2">
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="stato" class="me-2">Stato</label>
                            <select name="stato" id="stato" required class="form-control">
                                <option value="" disabled selected hidden> Seleziona stato </option>
                                <option value="nuovo" {{old('stato') == 'nuovo' ? 'selected' : ''}}>Nuovo</option>
                                <option value="usato" {{old('stato') == 'usato' ? 'selected' : ''}}>Usato</option>
                            </select>
                            
                        </div>
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="lingua" class="me-2">Lingua</label>
                            <select name="lingua" id="lingua" required class="form-control">
                                <option value="" disabled selected hidden> Seleziona una lingua </option>
                                <option value="italiano" {{ old('lingua') == 'italiano' ? 'selected' : ''}}>Italiano</option>
                                <option value="inglese" {{ old('lingua') == 'inglese' ? 'selected' : ''}}>Inglese</option>
                                <option value="francese" {{ old('lingua') == 'francese' ? 'selected' : ''}}>Francese</option>
                                <option value="spagnolo" {{ old('lingua') == 'spagnolo' ? 'selected' : ''}}>Spagnolo</option>
                                <option value="tedesco" {{ old('lingua') == 'tedesco' ? 'selected' : ''}}>Tedesco</option>
                                <option value="altro" {{ old('lingua') == 'altro' ? 'selected' : ''}}>Altro</option>
                            </select>
                            
                        </div>
                    </div>

                    <div class="row mx-2">
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="immagine" class="me-2">Immagine</label>
                            <input type="file" id="immagine" name="immagine" class="form-control" placeholder="Scegli l'immagine...">
                            
                        </div>
                    </div>

                    <div class="row mx-2 mb-3">
                        <div class="col-md d-flex align-items-center py-2">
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

        // script che non fa andare in negativo il prezzo
        $('#prezzo').on('change', function() {
            if ($(this).val() <= 0) {
                $(this).val(1);
            }
        });

    });
</script>

@endsection
