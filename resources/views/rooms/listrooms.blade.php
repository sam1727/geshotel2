@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="col-md-12 p-2">
            <a href="{{route('rooms.roomsregister')}}" class="btn btn-primary"><i class="fas fa-plus"></i></a>
        </div>
        <div class="card-header">Liste des chambres</div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Numéro</th>
                        <th>Prix par nuit</th>
                        <th>État</th>
                        <th>Type</th>
                        <th>Catégorie</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rooms as $room)
                    <tr>
                        <td>{{ $room->id }}</td>
                        <td>{{ $room->NUMBER_ROOM }}</td>
                        <td>{{ $room->PRIX_PAR_NUIT }} FDJ</td>
                        <td>{{ $room->ETAT }}</td>
                        <td>{{ $room->TYPE_ROOM }}</td>
                        <td>{{ $room->categorie->NOM ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('rooms.delete', $room->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Supprimer cette chambre ?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach    
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
