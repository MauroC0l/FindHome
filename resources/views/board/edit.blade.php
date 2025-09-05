@extends('layouts.app')

@section('content')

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

            <div class="card-header text-center fs-4 bg-air-sup-blue">Modifica un POST</div>
            <div class="card-body">
                <form method="POST" action="{{ url('/board/update/' . $board->id)}}">
                    {{ csrf_field() }}
                    {{ method_field('PATCH') }} 
                    <div class="row row-cols align-content-center gap-2 px-4">
                        <label for="title" class="text-center fs-5">Titolo del post</label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="Inserire il titolo del post" value="{{ $board->title }}" required>
                        @error('title')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row row-cols align-content-center gap-2 p-4">
                        <label for="content" class="text-center fs-5">Contenuto</label>
                        <textarea id="content" name="content" class="form-control" placeholder="Inserire il contenuto (massimo 500 caratteri)" maxlength="500" required>{{ $board->content }}</textarea>
                        @error('content')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                    <div class="row mb-0 justify-content-center align-items-center">
                        <div class="col d-flex justify-content-center gap-2">
                            <a href="{{ url()->previous() }}" class="btn btn-lg btn-orange-peel fs-5 rounded-2"><i class="bi bi-arrow-left-circle"></i> Torna indietro</a>
                            <button type="submit" class="btn btn-lg btn-delft-blue fs-5 rounded-2 gap-1">
                            <i class="bi bi-plus-lg"></i> Modifica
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

// chiamata ajax per la creazione di un annuncio
$(document).ready(function() {
    $('form').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');

        var title = $('#title').val();
        var content = $('#content').val();
        var user_id = $('input[name="user_id"]').val();
        var token = $('input[name="_token"]').val();

        $.ajax({
            type: "PATCH",
            url: url,
            data: {
                title: title,
                content: content,
                user_id: user_id,
                _token: token
            },
            success: function(response) {
                if (response.status == 'success') {
                    alert(response.success);
                    window.location.href = "{{ url('/board') }}";
                } else if (response.status == 'error') {
                    alert(response.error); // Mostra l'alert con il messaggio di errore
                }
            },
            error: function(xhr, status, error) {
                alert('Errore: ' + xhr.responseText);
            }
        });
    });
});

</script>


@endsection