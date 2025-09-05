@extends('layouts.app')

@section('content')

<div class="container">
    <div class="text-center mt-3">
        <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Statistiche</h1>
    </div>
    <div class="row mt-3">
        <div class="col-md-6 d-flex justify-content-center mb-2">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title mt-3">Numero utenti registrati: {{ $num_utenti_registrati }}</h5>
                    <!-- grafico con chartjs del numero di utenti registrati -->
                    <canvas id="num_utenti" width="500"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 d-flex justify-content-center mb-2">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title mt-3">Numero case inserite: {{ $num_case_inserite }}</h5>
                    <!-- grafico con chartjs del numero di utenti registrati -->
                    <canvas id="num_case" width="500"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-6 d-flex justify-content-center mb-2">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title mt-3">Numero di oggetti inseriti: {{ $num_oggetti_inseriti }}</h5>
                    <!-- grafico con chartjs del numero di utenti registrati -->
                    <canvas id="num_case" width="500"></canvas>
                </div>
            </div>
        </div>
    
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    // Dati per il grafico degli utenti
    const labels = ['Gennaio', 'Febbraio', 'Marzo', 'Aprile', 'Maggio', 'Giugno'];
    const data_num_utenti = {
        labels: labels,
        datasets: [{
            label: 'Numero di utenti registrati',
            backgroundColor: 'rgb(54, 162, 235)',
            borderColor: 'rgb(54, 162, 235)',
            data: [12, 19, 3, 5, 2, 3], // Sostituisci questi dati con i tuoi dati effettivi
        }]
    };

    // Configurazione del grafico
    const config_utenti = {
        type: 'line',
        data: data_num_utenti,
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    };

    // Disegna il grafico
    var num_utenti = new Chart(
        document.getElementById('num_utenti'),
        config_utenti
    );


    // Dati per il grafico delle case
    const data_num_case = {
        labels: labels,
        datasets: [{
            label: 'Numero di case inserite',
            backgroundColor: 'rgb(54, 162, 235)',
            borderColor: 'rgb(54, 162, 235)',
            data: [12, 19, 3, 5, 2, 3], // Sostituisci questi dati con i tuoi dati effettivi
        }]
    };

    // Configurazione del grafico
    const config_case = {
        type: 'line',
        data: data_num_case,
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    };

    // Disegna il grafico
    var num_case = new Chart(
        document.getElementById('num_case'),
        config_case
    );
</script>

@endsection
