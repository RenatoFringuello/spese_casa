@php
$categories = [
    [
        "id" => "none",
        "name" => "None"
    ],
    [
        "id" => "gr",
        "name" => "Grammi"
    ],
    [
        "id" => "kg",
        "name" => "Kili"
    ],
    [
        "id" => "lt",
        "name" => "Litri"
    ],
    [
        "id" => "cl",
        "name" => "Centilitri"
    ],
    [
        "id" => "ml",
        "name" => "Millilitri"
    ]
];  
@endphp

@extends('layouts.app')

@section('title', 'Modifica Articolo')

@section('content')
<form method="POST" action="{{ route('articoli.update', $articolo->id_articoli) }}" >
    @csrf
    @method('PUT')
    <div class="mb-3">
        <a class="btn btn-outline-secondary fw-bold" href="{{ route(str_replace('edit', 'index', Route::currentRouteName())) }}" role="button">&LeftArrow;</a>
    </div>
    <div class="mb-3">
        <label for="textDenArticolo" class="form-label">Nome articolo *</label>
        <input type="text" name="den_articolo" class="form-control" value="{{ $articolo->den_articolo }}">
    </div>
    <div class="mb-3">
        <label for="textDenBrand" class="form-label">Marca articolo *</label>
        <input type="text" name="den_brand" class="form-control" value="{{ $articolo->den_brand }}">
    </div>
    <div class="mb-3">
        <label for="textNumCapacita" class="form-label">Capacità Articolo</label>
        <input type="number" name="num_capacita" class="form-control" placeholder="750" value="{{ $articolo->num_capacita }}">
    </div>
    <div class="mb-3">
        <label for="cod_unita" class="form-label">Scegli l'unit&aacute;</label>
        <select name="cod_unita" id="cod_unita" class="form-select">
            @foreach($categories as $category)
                <option value="{{ $category['id'] }}"
                    @selected($articolo->cod_unita == $category['id'])>
                    {{ $category['name'] }} ({{ $category['id'] }})
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Salva</button>
    <!-- Vertically centered modal -->
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
    Cancella
    </button>
</form>

<!-- Modal -->
<form action="{{ route('articoli.destroy', $articolo->id_articoli) }}" method="POST">
    @csrf
    @method('DELETE')
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Sei Sicuro di voler elimare definitivamente?</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Una volta cancellato non sar&agrave; pi&uacute; possibile recuperare l'elemento cancellato
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-primary">Ok, Cancella</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection