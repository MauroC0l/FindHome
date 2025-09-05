@extends('layouts.app')

@section('content')


<div class="container">
    <div class="text-center mt-3">
        <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Registrazione</h1>
        <p class="col-lg-8 mt-2 mx-auto fs-4">
            Scegli il ruolo che fa per te.
        </p>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-5 mb-3 d-flex justify-content-center"> <!-- Aggiunto col-12 e col-md-6 col-lg-5 -->
            <a href="{{ route('auth.registerstudent')}}" class="text-decoration-none hover-card">
                <div class="card bg-air-sup-blue" style="width: 100%;"> <!-- Cambiato width a 100% -->
                    <div class="card-body text-center">
                        <img src="/storage/images/studente.png" class="bi img-fluid mx-auto d-block" alt="Responsive image" width="140">
                        <h5 class="card-title mt-3">Studente</h5>
                        <p class="card-text">
                            Scegli questo ruolo se sei uno studente universitario alle prime armi, o se hai bisogno di utilizzare uno strumento in particolare del sito.
                            Tanti contenuti ti aspettano!
                        </p>
                    </div>
                </div>     
            </a>       
        </div>
        <div class="col-12 col-md-6 col-lg-5 mb-3 d-flex justify-content-center"> <!-- Aggiunto col-12 e col-md-6 col-lg-5 -->
            <a href="{{ route('auth.registernonstudent')}}" class="text-decoration-none hover-card">
                <div class="card bg-hunyadi-yellow" style="width: 100%;"> <!-- Cambiato width a 100% -->
                    <div class="card-body text-center">
                        <img src="/storage/images/nonstudente.png" class="bi img-fluid mx-auto d-block" alt="Responsive image" width="140">
                        <h5 class="card-title mt-3">Non studente</h5>
                        <p class="card-text">
                            Scegli questo ruolo se non sei uno studente universitario, ma sei un'attività che vuole pubblicare un annuncio in bacheca o una persona che vuole mettere in affitto una casa/camera.
                        </p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>







<script>

// script per aggiungere una transizione verso l'alto della card al passaggio del mouse
// con un contorno di colore diverso e un'ombra più accentuata (Jquery)

$(document).ready(function(){
    $(".hover-card").hover(function(){
        $(this).addClass("shadow-lg border border-3 border-danger").css("border-radius", "10px");;
        }, function(){
        $(this).removeClass("shadow-lg border border-3 border-danger").css("border-radius", "10px");;
    });
});


</script>

@endsection
