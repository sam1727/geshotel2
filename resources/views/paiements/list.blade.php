@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="col-md-12 p-2">
            <a href="{{ route('paiements.register') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
            </a>
        </div>
        <div class="card-header">Liste des paiements</div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Mode</th>
                        <th>Date</th>           
                        <th>Montant</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paiements as $p)
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->client ? $p->client->name . ' ' . $p->client->prenom : 'Inconnu' }}</td>
                        <td>{{ $p->mode_paiement }}</td>
                        <td>{{ $p->date_paiement }}</td>
                        <td>{{ $p->montant_paiement }}</td>
                        <td>
                            <a href="{{ route('paiements.edit', $p->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('paiements.destroy', $p->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce paiement ?')">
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
