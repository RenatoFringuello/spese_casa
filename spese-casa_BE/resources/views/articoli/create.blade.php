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

@section('title', 'Nuovo Articolo')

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
<form action="{{ route('articoli.store') }}" method="POST" >
    @csrf
    <div class="mb-3">
        <label for="textDenArticolo" class="form-label">Nome articolo *</label>
        <input type="text" name="den_articolo" class="form-control" placeholder="es. Detersivo Piatti" value="">
    </div>
    <div class="mb-3">
        <label for="textDenBrand" class="form-label">Marca articolo *</label>
        <input type="text" name="den_brand" class="form-control" placeholder="es. Svelto" value="">
    </div>
    <div class="mb-3">
        <label for="textNumCapacita" class="form-label">Capacità Articolo</label>
        <input type="number" name="num_capacita" class="form-control" placeholder="es. 750" value="">
    </div>
    <div class="mb-3">
        <label for="cod_unita" class="form-label">Scegli l'unit&aacute;</label>
        <select name="cod_unita" id="cod_unita" class="form-select">
            @foreach($categories as $category)
                <option value="{{ $category['id'] }}"
                    @selected('none' == $category['id'])>
                    {{ $category['name'] }} ({{ $category['id'] }})
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Salva</button>
</form>
@endsection