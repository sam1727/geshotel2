@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="card shadow rounded">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Ajouter un paiement</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('paiements.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="id_client" class="form-label">Client</label>
                    <select name="id_client" id="id_client" class="form-control" required>
                        <option value="">Sélectionner un client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }} {{ $client->prenom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="mode_paiement" class="form-label">Mode de paiement</label>
                    <input type="text" name="mode_paiement" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="date_paiement" class="form-label">Date du paiement</label>
                    <input type="date" name="date_paiement" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="montant_paiement" class="form-label">Montant</label>
                    <input type="number" name="montant_paiement" step="0.01" class="form-control" required>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
