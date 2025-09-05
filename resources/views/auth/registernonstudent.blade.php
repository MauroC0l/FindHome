@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card mt-4">
                <div class="card-header text-center fs-5 bg-hunyadi-yellow">REGISTRAZIONE NON STUDENTE</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">Nome</label>

                            <div class="col-md-7">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="cognome" class="col-md-4 col-form-label text-md-end">Cognome</label>

                            <div class="col-md-7">
                                <input id="cognome" type="text" class="form-control @error('cognome') is-invalid @enderror" name="cognome" value="{{ old('cognome') }}" required autocomplete="cognome" autofocus>

                                @error('cognome')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">Email</label>

                            <div class="col-md-7">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-7 d-flex">
                                <input id="password" type="password" class="form-control rounded-end-0 @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary rounded-start-0 rounded-2" type="button" id="mostraPassword"><i class="bi bi-eye-slash"></i></button>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">Ripeti password</label>

                            <div class="col-md-7 d-flex">
                                <input id="password-confirm" type="password" class="form-control rounded-end-0" name="password_confirmation" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary rounded-start-0 rounded-2" type="button" id="mostraPassword2"><i class="bi bi-eye-slash"></i></button>

                            </div>
                        </div>

                        <!-- input nascosto per il ruolo -->
                        <input type="hidden" name="ruolo" value="nonstudente">                                


                        <div class="row mb-0">
                            <div class="col-md-12 d-flex justify-content-center">
                                <button type="submit" class="btn btn-orange-peel fs-5 rounded-2">
                                    Registrati
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function(){
  $('#mostraPassword').click(function(){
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
  $('#mostraPassword2').click(function(){
    var passwordField = $('#password-confirm');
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
