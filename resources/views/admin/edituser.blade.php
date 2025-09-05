@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card mt-4">
                <div class="card-header text-center fs-5 bg-hunyadi-yellow">MODIFICA UTENTE</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.update_user', $user->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">Nome</label>

                            <div class="col-md-7">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $user->name }}" autocomplete="name">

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
                                <input id="cognome" type="text" class="form-control @error('cognome') is-invalid @enderror" name="cognome" value="{{ $user->cognome }}" autocomplete="cognome">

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
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $user->email }}" autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- select per il ruolo -->
                        <div class="row mb-3">
                            <label for="ruolo" class="col-md-4 col-form-label text-md-end">Ruolo</label>

                            <div class="col-md-7">
                                <select id="ruolo" class="form-select @error('ruolo') is-invalid @enderror" name="ruolo" value="{{ $user->ruolo }}" autocomplete="ruolo">
                                    <option value="studente">Studente</option>
                                    <option value="nonstudente">Non Studente</option>
                                    <option value="admin">Admin</option>
                                </select>

                                @error('ruolo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>


                        <div class="row mb-0">
                            <div class="col-md-12 d-flex justify-content-center">
                                <a href="{{ route('admin.users') }}" class="btn btn-orange-peel fs-5 rounded-2 me-3">
                                    <i class="bi bi-arrow-left-circle"></i> Torna indietro
                                </a>
                                <button type="submit" class="btn btn-delft-blue fs-5 rounded-2">
                                    <i class="bi bi-wrench"></i> Modifica
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection