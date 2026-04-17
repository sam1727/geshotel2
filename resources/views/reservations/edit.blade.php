@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Modifier Réservation</h2>
    <form action="{{ route('reservations.update', $reservation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Date d'arrivée</label>
            <input type="date" name="date_Arrive" class="form-control" value="{{ $reservation->date_Arrive }}" required>
        </div>

        <div class="form-group">
            <label>Date de départ</label>
            <input type="date" name="date_Depart" class="form-control" value="{{ $reservation->date_Depart }}" required>
        </div>

        <div class="form-group">
            <label>Chambre</label>
            <select name="id_room" class="form-control" required>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ $reservation->id_room == $room->id ? 'selected' : '' }}>
                        Chambre {{ $room->NUMBER_ROOM }} - {{ $room->TYPE_ROOM }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Client</label>
            <select name="id_client" class="form-control" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ $reservation->id_client == $client->id ? 'selected' : '' }}>
                        {{ $client->name }} {{ $client->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Paiement</label>
            <select name="id_pay" class="form-control" required>
                @foreach($paiements as $paiement)
                    <option value="{{ $paiement->id }}" {{ $reservation->id_pay == $paiement->id ? 'selected' : '' }}>
                        {{ $paiement->mode_paiement }} - {{ $paiement->montant_paiement }}FDJ
                    </option>
                @endforeach
            </select>
        </div>

       

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
