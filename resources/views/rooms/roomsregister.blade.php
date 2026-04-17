@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <form action="{{ route('rooms.store') }}" method="post">
            @csrf
            <div class="card">
                <div class="card-header">Créer une chambre</div>
                <div class="card-body">
                    
                    <div class="form-group">
                        <label>Numéro de chambre</label>
                        <input type="text" name="NUMBER_ROOM" class="form-control" placeholder="Ex: 101" required>
                    </div>

                    <div class="form-group">
                        <label>Prix par nuit</label>
                        <input type="number" name="PRIX_PAR_NUIT" step="0.01" class="form-control" placeholder="Ex: 89.99" required>
                    </div>

                    <div class="form-group">
                        <label>État</label>
                        <select name="ETAT" class="form-control" required>
                            <option value="Disponible">Disponible</option>
                            <option value="Occupée">Occupée</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Type de chambre</label>
                        <input type="text" name="TYPE_ROOM" class="form-control" placeholder="Ex: Simple, Double, Suite" required>
                    </div>

                    <div class="form-group">
                        <label>Catégorie</label>
                        <select name="ID_CATEGORIE" class="form-control" required>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}">{{ $categorie->NOM }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Créer</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
