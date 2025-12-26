@extends('layouts.app')

@section('title', 'Nuovo Gruppo')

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
<form action="{{ route('gruppi.store') }}" method="POST" >
    @csrf
    <div class="mb-3">
        <label for="den_gruppo" class="form-label">Nome gruppo *</label>
        <input type="text" name="den_gruppo" class="form-control" placeholder="es. Gruppo Spezie" value="">
    </div>
    <div class="mb-3">
        <label for="desc_gruppo" class="form-label">Descrizione gruppo</label>
        <input type="text" name="desc_gruppo" class="form-control" placeholder="es. Per contare le spese delle spezie" value="">
    </div>
    <div class="mb-3">
        <label for="user-list" class="form-label">Aggiungi gli utenti *</label>
        <ul id="user-list" class="p-0 d-flex flex-wrap gap-1">
            @foreach($users as $user)
                <li class="list-group-item">
                    <button type="button" class="user-btn btn btn-outline-primary" 
                            data-id="{{ $user->id_users }}" 
                            data-name="{{ $user->den_nome }}">
                        {{ $user->den_nome }}
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="mb-3 d-flex gap-2" id="selected-users">
    </div>
    <input type="hidden" name="selected_users" id="selected_users_input">

    <button type="submit" class="btn btn-primary">Salva</button>
</form>

<script>
let selectedUsers = [];
const userList = document.getElementById('user-list');
const selectedDiv = document.getElementById('selected-users');
const hiddenInput = document.getElementById('selected_users_input');

function renderSelected() {
    selectedDiv.innerHTML = ''

    selectedUsers.forEach(u => {
        const span = document.createElement('span')
        span.className = 'badge text-bg-primary'
        span.innerHTML = '<span>' +u.name + '</span> <button type="button" class="lh-1 btn btn-primary p-0" onclick="removeUser(' + u.id + ')">&cross;</button>'
        selectedDiv.appendChild(span)
    })

    // aggiorna input nascosto per inviare al server
    hiddenInput.value = selectedUsers.map(u => u.id).join(',')
}

function removeUser(id) {
    selectedUsers = selectedUsers.filter(u => u.id !== id)
    renderSelected()
}

document.querySelectorAll('.user-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = parseInt(this.dataset.id)
        const name = this.dataset.name

        // evita duplicati
        if (!selectedUsers.some(u => u.id === id)) {
            selectedUsers.push({id, name})
            renderSelected()
        }
    })
})
</script>
@endsection