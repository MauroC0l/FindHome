@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card mt-4">
                <div class="card-header text-center fs-5 bg-hunyadi-yellow">LOGIN</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">Email</label>

                            <div class="col-md-7">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">Password</label>

                            <div class="col-md-7 d-flex">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary rounded-start-0 rounded-2" type="button" id="mostraPassword"><i class="bi bi-eye-slash"></i></button>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0 justify-content-center align-items-center">
                            <div class="col d-flex justify-content-center">
                                <button type="submit" class="d-inline-flex btn btn-orange-peel fs-5 rounded-2 gap-1">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                                </button>
                            </div>
                        </div>

                        <div class="row mb-0 mt-4 justify-content-center align-items-center">
                            <div class="col d-flex justify-content-center align-items-center">
                                Non sei registrato?
                                <a class="btn btn-hunyadi-yellow text-dark fs-5 ms-2 rounded-2 gap-1" href="{{ route('register') }}"><i class="bi bi-person"></i> REGISTRATI</a>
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






@endsection


