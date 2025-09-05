<!-- pagina per inserire i libri nel db -->
@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mt-4 shadow-lg">
            <div class="card-header text-center fs-4 bg-hunyadi-yellow">Modifica un annuncio di un LIBRO</div>
            <div class="card-body">
                <form action="{{ route('admin.update_market', $marketplace->id) }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}      
                    {{ method_field('PATCH') }}  
                    <!-- token per la sicurezza, serve per autenticare la pagina al database altrimenti non prende i dati -->
                    <div class="row mx-2">
                        <div class="col-md-7 d-flex align-items-center py-2">
                            <label for="titolo" class="me-2">Titolo</label>
                            <input type="text" id="titolo" name="titolo" class="form-control" placeholder="Inserire il titolo dell'annuncio" value="{{ $marketplace->titolo }}">
                            @error('titolo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5 d-flex align-items-center py-2">
                            <label for="autore" class="me-2">Autore</label>
                            <input type="text" id="autore" name="autore" class="form-control" placeholder="Inserire l'autore..." value="{{ $marketplace->autore }}">
                            @error('autore')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mx-2">
                        <div class="col-md-5 d-flex align-items-center py-2">
                            <label for="department_id" class="me-2">Dipartimento</label>
                            <select id="department_id" name="department_id" class="form-control">
                                <option value="" disabled selected hidden> Seleziona dipartimento </option>
                                @foreach($dipartimenti as $dipartimento)
                                    <option value="{{ $dipartimento->id }}"
                                        {{ $dipartimento->id == $marketplace->department_id ? 'selected' : '' }}>
                                        {{ $dipartimento->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7 d-flex align-items-center py-2">
                            <label for="course_id" class="me-2">Facoltà</label>
                            <select id="course_id" name="course_id" class="form-control">
                                <option value="" disabled selected hidden> Seleziona facoltà </option>
                                @foreach ($facolta as $facolta)
                                    <option value="{{ $facolta->id }}" data-dipartimento="{{ $facolta->department_id }}" data-anni="{{ $facolta->anni }}"
                                    {{ $facolta->id == $marketplace->course_id ? 'selected' : '' }}>
                                    {{ $facolta->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('facolta')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>    
                    </div>

                    <div class="row mx-2">
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="corso" class="me-2 text-nowrap">Anno di corso</label>
                            <select id="corso" name="corso" class="form-control">
                                @for ($i = 1; $i <= $facolta->anni; $i++)
                                    <option value="{{ $i }}" {{ $i == $marketplace->corso ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>                    
                            @error('corso')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3 d-flex align-items-center py-2">
                            <input type="hidden" name="gratis" value="0">

                            <label for="prezzo" class="me-2">Prezzo</label>
                            <input type="number" id="prezzo" name="prezzo" class="form-control" placeholder="Inserire il prezzo..." value="{{$marketplace->prezzo}}">
                            @error('prezzo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="isbn" class="me-2">ISBN</label>
                            <input type="text" id="isbn" name="isbn" class="form-control" placeholder="Inserire l'ISBN..." value="{{$marketplace->isbn}}">
                            @error('isbn')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mx-2">
                        <div class="col-md py-2">
                            <label for="descrizione" class="form-label mt-2">Descrizione</label>
                            <textarea type="text" id="descrizione" name="descrizione" class="form-control" placeholder="Inserire una descrizione...">{{$marketplace->descrizione}}</textarea>
                            @error('descrizione')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <input type="hidden" name="tipo" value="libro">
                    @error('tipo')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <div class="row mx-2">
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="stato" class="me-2">Stato</label>
                            <select name="stato" id="stato" required class="form-control">
                                <option value="nuovo" {{ $marketplace->stato == 'nuovo' ? 'selected' : '' }}>Nuovo</option>
                                <option value="usato" {{ $marketplace->stato == 'usato' ? 'selected' : '' }}>Usato</option>
                            </select>
                            @error('stato')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="lingua" class="me-2">Lingua</label>
                            <select name="lingua" id="lingua" required class="form-control">
                                <option value="italiano" {{ $marketplace->lingua == 'italiano' ? 'selected' : '' }}>Italiano</option>
                                <option value="inglese" {{ $marketplace->lingua == 'inglese' ? 'selected' : '' }}>Inglese</option>
                                <option value="francese" {{ $marketplace->lingua == 'francese' ? 'selected' : '' }}>Francese</option>
                                <option value="spagnolo" {{ $marketplace->lingua == 'spagnolo' ? 'selected' : '' }}>Spagnolo</option>
                                <option value="tedesco" {{ $marketplace->lingua == 'tedesco' ? 'selected' : '' }}>Tedesco</option>
                                <option value="altro" {{ $marketplace->lingua == 'altro' ? 'selected' : '' }}>Altro</option>
                            </select>
                            @error('lingua')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mx-2">
                        @if($marketplace->immagine)
                            <div class="col-md d-flex align-items-center justify-content-center py-2">
                                <label class="form-label me-4">Immagine attuale:</label>
                                <img src="{{ asset($marketplace->immagine) }}" alt="Immagine attuale" style="max-width: 200px; height: auto;">
                            </div>
                        @endif
                        <div class="col-md d-flex align-items-center py-2">
                            <label for="immagine" class="me-2">Carica nuova immagine:</label>
                            <input type="file" id="immagine" name="immagine" class="form-control" placeholder="Scegli l'immagine...">
                            @error('immagine')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mx-2 mb-3">
                        <div class="col-md d-flex align-items-center py-2">
                            <lable for="hidden" class="me-2">Vuoi che l'annuncio sia nascosto per ora?</lable>
                            <select name="hidden" id="hidden" required class="form-control">
                                <option value="0" {{ $marketplace->hidden == '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ $marketplace->hidden == '1' ? 'selected' : '' }}>Sì</option>
                            </select>
                            @error('hidden')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <input type="hidden" name="user_id" value="{{ $marketplace->user_id }}">

                    <div class="row mb-0 justify-content-center align-items-center">
                        <div class="col d-flex justify-content-center gap-2">
                            <a href="{{ url()->previous() }}" class="btn btn-lg btn-orange-peel fs-5 rounded-2"><i class="bi bi-arrow-left-circle"></i> Torna indietro</a>
                            <button type="submit" class="btn btn-lg btn-delft-blue fs-5 rounded-2 gap-1">
                            <i class="bi bi-wrench"></i> Modifica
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
        var facolta = @json($facolta);

        // Filtra le facoltà in base al dipartimento selezionato
        $('#department_id').on('change', function() {
            var departmentId = $(this).val();
            $('#course_id option').each(function() {
                var $this = $(this);
                if ($this.data('dipartimento') == departmentId || $this.val() == "") {
                    $this.show();
                } else {
                    $this.hide();
                }
            });

            $('#course_id').val('');
            $('#corso').val('');
            $('#corso').empty().append('<option value="" disabled selected hidden>Seleziona anno di corso</option>');
        });

        // Filtra gli anni di corso in base alla facoltà selezionata
        $('#course_id').on('change', function() {
            var courseId = $(this).val();
            var anni = $(this).find(':selected').data('anni');

            $('#corso').empty().append('<option value="" disabled selected hidden>Seleziona anno di corso</option>');
            for (var i = 1; i <= anni; i++) {
                $('#corso').append('<option value="' + i + '">' + i + '</option>');
            }
        });

    });
</script>

@endsection
