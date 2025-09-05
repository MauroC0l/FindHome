@extends('layouts.app')

@section('content')

<div class="container">
    <div class="text-center mt-3">
        <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Pannello Admin</h1>
        <p class="col-lg-8 mt-2 mx-auto fs-5">
            Benvenuto nel pannello di amministrazione.<br> Da qui puoi gestire gli utenti e i contenuti del sito, scegli cosa modificare.
        </p>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-3 d-flex justify-content-center mb-2">
            <a href="{{ route('admin.houses')}}" class="text-decoration-none hover-card">
                <div class="card bg-air-sup-blue" style="width: 20rem;">
                    <div class="card-body text-center">
                        <img src="/storage/images/case.png" class="bi img-fluid mx-auto d-block" alt="Responsive image" width="140">
                        <h5 class="card-title mt-3">Case</h5>
                        <p class="card-text"></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 d-flex justify-content-center mb-2">
            <a href="{{ route('admin.market')}}" class="text-decoration-none hover-card">
                <div class="card bg-hunyadi-yellow" style="width: 20rem;">
                    <div class="card-body text-center">
                        <img src="/storage/images/marketplace.png" class="bi img-fluid mx-auto d-block" alt="Responsive image" width="140">
                        <h5 class="card-title mt-3">Marketplace</h5>
                        <p class="card-text"></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 d-flex justify-content-center mb-2">
            <a href="{{ route('admin.board')}}" class="text-decoration-none hover-card">
                <div class="card bg-air-sup-blue" style="width: 20rem;">
                    <div class="card-body text-center">
                        <img src="/storage/images/board.png" class="bi img-fluid mx-auto d-block" alt="Responsive image" width="140">
                        <h5 class="card-title mt-3">Bacheca</h5>
                        <p class="card-text"></p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 d-flex justify-content-center mb-2">
            <a href="{{ route('admin.users')}}" class="text-decoration-none hover-card">
                <div class="card bg-hunyadi-yellow" style="width: 20rem;">
                    <div class="card-body text-center">
                        <img src="/storage/images/utenti.png" class="bi img-fluid mx-auto d-block" alt="Responsive image" width="140">
                        <h5 class="card-title mt-3">Utenti</h5>
                        <p class="card-text"></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $(".hover-card").hover(function(){
            $(this).addClass("shadow-lg border border-3 border-danger").css("border-radius", "10px");
            }, function(){
            $(this).removeClass("shadow-lg border border-3 border-danger").css("border-radius", "10px");
        });
    });
</script>

@endsection
