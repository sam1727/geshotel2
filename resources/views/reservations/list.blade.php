@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="col-md-12 p-2">
            <a href="{{ route('reservations.register') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
            </a>
        </div>
        
        <div class="card-header">Liste des réservations</div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Date Arrivée</th>
                        <th>Date Départ</th>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Paiement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->date_Arrive }}</td>
                        <td>{{ $r->date_Depart }}</td>
                        <td>{{ optional($r->client)->name }} {{ optional($r->client)->prenom }}</td>
                        <td>{{ $r->rooms ? $r->rooms->NUMBER_ROOM : 'Non défini' }}</td>
                        <td>{{ optional($r->paiement)->mode_paiement ?? '' }} ({{ optional($r->paiement)->montant_paiement ?? '0.00' }} FDJ)</td>
                        <td>
                            <a href="{{ route('reservations.edit', $r->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('reservations.destroy', $r->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette réservation ?')">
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
