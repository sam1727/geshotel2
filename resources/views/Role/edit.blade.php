@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <form method="POST" action="{{ route('Role.update', $role->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="card">
            <div class="form-group">
                <label for="codebin">Pseudo</label>
                <input type="text" name="codebin" class="form-control" value="{{ $role->codebin }}" required>
            </div>

            <div class="form-group">
                <label for="profile">Fonction</label>
                <input type="text" name="profile" class="form-control" value="{{ $role->profile }}" required>
            </div>

            <button type="submit" class="btn btn-success mt-2">Mettre à jour</button>
            <a href="{{ route('Role.listrole') }}" class="btn btn-secondary mt-2">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
