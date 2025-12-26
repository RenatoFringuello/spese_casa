@extends('layouts.app')

@section('title', 'Lista Gruppi')

@section('content')
    <div class="list-group">

        {{-- @for($i=0;$i<20; $i++) --}}
        @foreach($gruppi as $gruppo)
            <a title="clicca per modificare" href="{{ route('gruppi.edit', $gruppo->id_gruppi) }}" class="list-group-item list-group-item-action" aria-current="true">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1 text-black">{{ $gruppo->den_gruppo }}</h5>
                    <small>partecipanti: {{$gruppo->countUsers() ?? '--/--/----'}}</small>
                </div>
                <p class="mb-1">{{ $gruppo->desc_gruppo }}</p>
                <small>{{ $gruppo->users->pluck('den_nome')->implode(', ') }}</small>
            </a>
        @endforeach
        {{-- @endfor --}}

    </div>
@endsection