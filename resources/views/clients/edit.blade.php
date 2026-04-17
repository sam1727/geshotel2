@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Modifier Client</h2>
    <form action="{{ route('clients.update', $client->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" value="{{ $client->name }}" required>
        </div>
        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ $client->prenom }}" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $client->email }}" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="phone" class="form-control" value="{{ $client->phone }}" required>
        </div>
        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="address" class="form-control" value="{{ $client->address }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
