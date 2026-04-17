@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="card shadow rounded">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Nouvelle réservation</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reservations.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="date_Arrive" class="form-label">Date d'arrivée</label>
                        <input type="date" name="date_Arrive" id="date_Arrive" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="date_Depart" class="form-label">Date de départ</label>
                        <input type="date" name="date_Depart" id="date_Depart" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="id_client" class="form-label">Client</label>
                        <select name="id_client" id="id_client" class="form-control" required>
                            <option value="">Sélectionner un client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }} {{ $client->prenom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="id_room" class="form-label">Chambre</label>
                        <select name="id_room" id="id_room" class="form-control" required>
                            <option value="">Sélectionner une chambre</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->NUMBER_ROOM }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="id_pay" class="form-label">Mode de paiement</label>
                        <select name="id_pay" id="id_pay" class="form-control" required>
                            <option value="">Sélectionner un mode de paiement</option>
                            @foreach($paiements as $pay)
                                <option value="{{ $pay->id }}">{{ $pay->mode_paiement }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="montant_paiement" class="form-label">Montant (FDJ)</label>
                        <input type="number" name="montant_paiement" id="montant_paiement" class="form-control" required min="0" step="0.01" placeholder="Ex: 5000">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-1"></i> Réserver
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</div>
@endsection
