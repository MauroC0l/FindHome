@extends('layouts.app')

@section('content')

<div class="row">
    <div class="text-center mt-3">
        <h2 class="display-5 fw-bold text-delft-blue text-body-emphasis">Impostazioni del profilo</h1>
    </div>
</div>

<!-- errore -->
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>  
@endif  

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row p-4 my-5 rounded-5 border bg-hunyadi-yellow shadow">
    <div class="my-2 d-flex align-items-center">
        <h4 class="text-delft-blue mb-0 text-body-emphasis" ><i class="bi bi-shield-lock-fill"></i> Cambia password</h4>
    </div>
    <form class="my-2 justify-content-center align-items-center gap-3" action="{{ route('settings.update', auth()->user()->id )}}"  method="POST">
        {{ csrf_field() }}
        {{ method_field('PATCH') }}

        <div class="row row-cols-sm-auto justify-content-between align-items-center" >
            <div class="col-12 mt-1">
                <label class="text-nowrap">Vecchia password:</label>
                <div class="d-flex">
                <input type="password" id="old_password" name="old_password" class="form-control rounded-end-0" placeholder="">
                <button class="btn btn-outline-secondary rounded-start-0 rounded-2" type="button" id="mostraPassword1"><i class="bi bi-eye-slash"></i></button>
                </div>
            </div>
            <div class="col-12 mt-1">
                <label class="text-nowrap">Nuova password:</label>
                <div class="d-flex">
                <input type="password" id="password" name="password" class="form-control rounded-end-0" placeholder="">
                <button class="btn btn-outline-secondary rounded-start-0 rounded-2" type="button" id="mostraPassword2"><i class="bi bi-eye-slash"></i></button>
                </div>
            </div>
            <div class="col-12 mt-1">
                <label class="text-nowrap">Conferma nuova password:</label>
                <div class="d-flex">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control rounded-end-0" placeholder="">
                <button class="btn btn-outline-secondary rounded-start-0 rounded-2" type="button" id="mostraPassword3"><i class="bi bi-eye-slash"></i></button>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center">
                <button type="submit" class="btn btn-delft-blue btn-lg text-nowrap fs-5 mt-4 px-5"><i class="bi bi-floppy"></i> Salva</button>
            </div>
        </div>
    </form>
</div>

<div class="row p-4 my-5 rounded-5 border bg-hunyadi-yellow shadow">
    <div class="col my-2 d-flex align-items-center">
        <h4 class="text-delft-blue mb-0 text-body-emphasis" ><i class="bi bi-telephone-fill"></i> Numero di telefono:
            @if ( Auth::user()->telefono )
                <span class="fw-bold">{{ auth()->user()->telefono }}</span>
            @else
                <span class="fw-bold">NESSUNO</span>
            @endif
        </h4>
    </div>
    <div class="col-lg my-2">
        <form class="d-flex justify-content-center align-items-center gap-3" action="{{ route('settings.update', auth()->user()->id )}}"  method="POST">
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <label class="text-nowrap">Modifica numero:</label>
            <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Inserire il numero di telefono..." value="{{ auth()->user()->telefono }}">
            <button type="submit" class="btn btn-delft-blue rounded-2 btn-lg text-nowrap"><i class="bi bi-floppy"></i> Salva</button>
        </form>
    </div>
</div>

<script>
$(document).ready(function(){
  $('#mostraPassword1').click(function(){
    var passwordField = $('#old_password');
    var passwordFieldType = passwordField.attr('type');
    if(passwordFieldType == 'password') {
      passwordField.attr('type', 'text');
      $(this).html('<i class="bi bi-eye"></i>');
    } else {
      passwordField.attr('type', 'password');
      $(this).html('<i class="bi bi-eye-slash"></i>');
    }
  });
});
</script>
<script>
$(document).ready(function(){
  $('#mostraPassword2').click(function(){
    var passwordField = $('#password');
    var passwordFieldType = passwordField.attr('type');
    if(passwordFieldType == 'password') {
      passwordField.attr('type', 'text');
      $(this).html('<i class="bi bi-eye"></i>');
    } else {
      passwordField.attr('type', 'password');
      $(this).html('<i class="bi bi-eye-slash"></i>');
    }
  });
});
</script>
<script>
$(document).ready(function(){
  $('#mostraPassword3').click(function(){
    var passwordField = $('#password_confirmation');
    var passwordFieldType = passwordField.attr('type');
    if(passwordFieldType == 'password') {
      passwordField.attr('type', 'text');
      $(this).html('<i class="bi bi-eye"></i>');
    } else {
      passwordField.attr('type', 'password');
      $(this).html('<i class="bi bi-eye-slash"></i>');
    }
  });
});
</script>

@endsection