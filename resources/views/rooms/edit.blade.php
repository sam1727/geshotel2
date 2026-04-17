@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <form action="{{ route('rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header">Modifier la chambre</div>
                <div class="card-body">
                    
                    <div class="form-group">
                        <label>Numéro de chambre</label>
                        <input type="text" name="NUMBER_ROOM" class="form-control" value="{{ $room->NUMBER_ROOM }}" required>
                    </div>

                    <div class="form-group">
                        <label>Prix par nuit</label>
                        <input type="number" step="0.01" name="PRIX_PAR_NUIT" class="form-control" value="{{ $room->PRIX_PAR_NUIT }}" required>
                    </div>

                    <div class="form-group">
                        <label>État</label>
                        <select name="ETAT" class="form-control" required>
                            <option value="Disponible" {{ $room->ETAT == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="Occupée" {{ $room->ETAT == 'Occupée' ? 'selected' : '' }}>Occupée</option>
                            <option value="Maintenance" {{ $room->ETAT == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Type de chambre</label>
                        <input type="text" name="TYPE_ROOM" class="form-control" value="{{ $room->TYPE_ROOM }}" required>
                    </div>

                    <div class="form-group">
                        <label>Catégorie</label>
                        <select name="ID_CATEGORIE" class="form-control" required>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" {{ $room->ID_CATEGORIE == $categorie->id ? 'selected' : '' }}>
                                    {{ $categorie->NOM }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
