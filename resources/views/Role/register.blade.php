@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="card shadow rounded">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Ajouter un nouveau rôle</h4>
        </div>
        <div class="card-body">
            {{-- Gestion des erreurs --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulaire --}}
            <form action="{{ route('Role.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="codebin" class="form-label">Codebin</label>
                    <input type="text" class="form-control" id="codebin" name="codebin" placeholder="Ex: RB001" required>
                </div>

                <div class="mb-3">
                    <label for="profile" class="form-label">Profil</label>
                    <input type="text" class="form-control" id="profile" name="profile" placeholder="Nom du profil" required>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus-circle me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
