@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Modifier Paiement</h2>
    <form action="{{ route('paiements.update', $paiement->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Mode de Paiement</label>
            <input type="text" name="mode_paiement" class="form-control" value="{{ $paiement->mode_paiement }}" required>
        </div>
        <div class="form-group">
            <label>Date de Paiement</label>
            <input type="date" name="date_paiement" class="form-control" value="{{ $paiement->date_paiement }}" required>
        </div>
        <div class="form-group">
            <label>Montant</label>
            <input type="number" step="0.01" name="montant_paiement" class="form-control" value="{{ $paiement->montant_paiement }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
