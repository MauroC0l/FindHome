<!-- modificare una casa -->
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
    <div class="col-lg-8">

        <div class="card mt-4 shadow-lg">
            <div class="card-header text-center fs-4 bg-air-sup-blue">Modifica l'annuncio della CASA o CAMERA</div>
            <div class="card-body">
                <form action="{{ url("houses/{$house->id}") }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PATCH') }}    
                    <div class="row mx-2">

                        <div class="col-md-7 d-flex align-items-center py-2">
                            <label for="indirizzo" class="me-2">Indirizzo</label>
                            <input type="text" id="indirizzo" name="indirizzo" class="form-control" placeholder="Inserire l'indirizzo..." value="{{ $house->indirizzo }}">
                            @error('indirizzo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5 d-flex align-items-center py-2">
                            <label for="citta" class="me-2">Città</label>
                            <select name="citta" id="citta" required class="form-control">
                            @foreach ($cities as $city)
                                <option value="{{$city->name}}" {{ $house->citta == $city->name ? 'selected' : '' }}>{{$city->name}}</option>
                            @endforeach
                            </select>
                            @error('citta')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="prezzo" class="me-2">Prezzo</label>
                            <input type="number" id="prezzo" name="prezzo" class="form-control" placeholder="Inserire il prezzo..." value="{{ $house->prezzo }}">
                            @error('prezzo')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror    
                        </div>

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="libera_da" class="me-2 text-nowrap">Libera da</label>
                            <input type="date" id="libera_da" name="libera_da" class="form-control" placeholder="Inserire la data di disponibilità..." value="{{ old('libera_da', $house->libera_da) }}">
                            @error('libera_da')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md py-2">
                            <label for="descrizione" class="form-label mt-2">Descrizione</label>
                            <textarea type="text" id="descrizione" name="descrizione" class="form-control" placeholder="Inserire una descrizione...">{{ $house->descrizione }}</textarea>					
                            @error('descrizione')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror 
                        </div>

                    </div>
                    <div class="row mx-2">
                        <div class="col-md py-2">
                            <div class="d-flex align-items-center">
                                <!-- bottone che apre il modale che contiene le foto -->
                                <button type="button" class="btn btn-delft-blue" data-bs-toggle="modal" data-bs-target="#imagesModal">
                                    <i class="bi bi-images"></i> Gestione foto
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mx-2">

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="mq" class="me-2">Superficie</label>
                            <input type="number" id="mq" name="mq" class="form-control" placeholder="Inserire i metri quadri..." value="{{ $house->mq }}">
                            @error('mq')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror   
                        </div>

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="n_stanze" class="me-2 text-nowrap">Numero stanze</label>
                            <input type="number" id="n_stanze" name="n_stanze" class="form-control" placeholder="Inserire il numero di stanze" value="{{ $house->n_stanze }}">
                            @error('n_stanze')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="row mx-2">

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="mq" class="me-2 text-nowrap">Numero bagni</label>
                            <input type="number" id="n_bagni" name="n_bagni" class="form-control" placeholder="Inserire il numero di bagni..." value="{{ $house->n_bagni }}">
                            @error('n_bagni')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror  
                        </div>

                        <div class="col-md-6 d-flex align-items-center py-2">
                            <label for="n_stanze" class="me-2 text-nowrap">Numero stanze libere</label>
                            <input type="number" id="n_stanze_libere" name="n_stanze_libere" class="form-control" placeholder="Numero di stanze libere" value="{{ $house->n_stanze_libere }}">
                            @error('n_stanze_libere')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="row mx-2 mb-4 justify-content-center">
                        <label for="" class="form-label fs-5 mt-2 text-center">Seleziona gli elementi presenti</label>    
                        <div class="row my-1">
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-1" autocomplete="off" name="ascensore" value="1" {{ old('ascensore', $house->ascensore ) ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-1">Ascensore</label>
                            </div>
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check ms-auto" id="btn-check-2" autocomplete="off" name="giardino" value="1" {{ old('giardino', $house->giardino ) ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-2">Giardino</label>
                            </div>
                        </div>
                        <div class="row my-1">
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-3" autocomplete="off" name="posto_auto" value="1" {{ old('posto_auto', $house->posto_auto ) ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-3">Posto auto</label>
                            </div>
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-4" autocomplete="off" name="cantina" value="1" {{ old('cantina', $house->cantina ) ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-4">Cantina</label>
                            </div>
                        </div>
                        <div class="row my-1">
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-5" autocomplete="off" name="soffitta" value="1" {{ old('soffitta', $house->soffitta ) ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-5">Soffitta</label>
                            </div>
                            <div class="col d-flex">
                                <input type="checkbox" class="btn-check" id="btn-check-6" autocomplete="off" name="terrazzo" value="1" {{ old('terrazzo', $house->terrazzo ) ? 'checked' : '' }}>
                                <label class="btn btn-outline-success btn-block w-100" for="btn-check-6">Terrazzo</label>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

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

<!-- Modal per visualizzare le immagini -->
<div class="modal fade" id="imagesModal" tabindex="-1" aria-labelledby="imagesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-air-sup-blue">
                <h5 class="modal-title" id="imagesModalLabel">Immagini della casa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex flex-wrap justify-content-center" id="imageContainer">
                @foreach ($images as $image)
                    <div class="card me-2 mb-2" style="width:200px">
                        <img src="{{ asset($image->img_path) }}" class="card-img-top" alt="..." style="height:200px;object-fit: cover;">
                        <div class="card-body text-center">
                            <button type="button" class="btn btn-danger delete-image" data-id="{{ $image->id }}">Elimina</button>
                        </div>
                    </div>
                @endforeach
            </div>            
            <div class="modal-footer">
                <!-- Form per upload nuove immagini -->
                <form id="uploadImageForm" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="images[]" id="newImages" multiple>
                    <button type="button" class="btn btn-primary btn-delft-blue" id="uploadImagesBtn">Carica Immagini</button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    $(document).ready(function() {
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



        // chiamata ajax per eliminare le foto di una casa
        $('.delete-image').click(function() {
            var id = $(this).data('id');
            $.ajax({
                url: '/destroyimage',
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



        // SortableJS per swappare la posizione di due immagini
        Sortable.create(document.getElementById('imageContainer'), {
            animation: 150,
            swap: true,
            onEnd: function(evt) {

                // prendo i due elementi da evt (evento di swap)
                var swappedElement1 = evt.item;
                var swappedElement2 = evt.swapItem;

                // prendo gli id delle due immagini (card)
                var element1Id = $(swappedElement1).find('.delete-image').data('id');
                var element2Id = $(swappedElement2).find('.delete-image').data('id');

                // chiamata ajax per aggiornare la posizione delle immagini
                $.ajax({
                    url: '/reorderimages',
                    type: 'GET',
                    data: {
                        id1: element1Id,
                        id2: element2Id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                    }
                });

            }
        });


        // gestire l'upload delle nuove immagini
        $('#uploadImagesBtn').click(function() {
        var formData = new FormData($('#uploadImageForm')[0]);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('house_id', '{{ $house->id }}');

            $.ajax({
                url: '/uploadimages',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    // aggiungere le nuove immagini al container
                    response.images.forEach(function(image) {
                        $('#imageContainer').append(`
                            <div class="card me-2 mb-2" style="width:200px">
                                <img src="/${image.img_path}" class="card-img-top" alt="..." style="height:200px;object-fit: cover;">
                                <div class="card-body text-center">
                                    <button type="button" class="btn btn-danger delete-image" data-id="${image.id}">Elimina</button>
                                </div>
                            </div>
                        `);
                    });

                    // ricollego gli eventi per le nuove immagini
                    $('.delete-image').off('click').on('click', function() {
                        var id = $(this).data('id');
                        $.ajax({
                            url: '/destroyimage',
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
                }
            });
        });
    });

    

</script>

@endsection
