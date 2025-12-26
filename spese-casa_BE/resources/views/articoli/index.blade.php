@extends('layouts.app')

@section('title', 'Lista Articoli')

@section('content')
    <div class="list-group">

        {{-- @for($i=0;$i<20; $i++) --}}
        @foreach($articoli as $articolo)
            <a title="clicca per modificare" href="{{ route('articoli.edit', $articolo->id_articoli) }}" class="list-group-item list-group-item-action" aria-current="true">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1 text-black">{{ $articolo->den_articolo }}</h5>
                    <small>{{$articolo->createdAt() ?? '--/--/----'}}</small>
                </div>
                <p class="mb-1">{{ $articolo->den_brand }}</p>
                <small>{{ $articolo?->num_capacita ?? '--' }} {{ $articolo?->cod_unita ?? 'gr' }}</small>
            </a>
        @endforeach
        {{-- @endfor --}}

    </div>
@endsection