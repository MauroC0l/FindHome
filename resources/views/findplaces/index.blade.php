@extends('layouts.app')

@section('content')
<div class="row">
    <div class="text-center mt-3">
        <h1 class="display-5 fw-bold fst-italic text-delft-blue text-body-emphasis">Findplaces</h1>
        <p class="col-lg-8 mt-2 mx-auto fs-4">
            In questa pagina puoi consultare la mappa. Sono evidenziati tutti i luoghi d'interesse della tua comunità universitaria.
        </p>
    </div>
</div>

<div class="row p-3">
    <div class="col mx-0">
        <iframe src="https://www.google.com/maps/d/embed?mid=1BiMB2KnQxhPZtbDnXnzpGLV5Li1RHvk&ehbc=2E312F" width="100%" height="600"></iframe>
    </div>
</div>


@endsection