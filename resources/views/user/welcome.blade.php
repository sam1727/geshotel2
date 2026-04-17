@extends('layouts.master')

@section('content')
<style>
    .user-dashboard {
        background: linear-gradient(145deg, #f8f9fa, #e9ecef);
        padding: 2rem;
        border-radius: 1.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 0.7s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-dashboard {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
    }

    .btn-dashboard i {
        font-size: 1.1rem;
    }
</style>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="user-dashboard">
                <h2 class="text-primary mb-4"><i class="fas fa-hotel me-2"></i>Bienvenue sur votre espace utilisateur</h2>
                <p class="lead">Vous pouvez consulter et gérer vos ressources hôtelières depuis ce tableau de bord simple et intuitif.</p>
                <hr>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('rooms.listrooms') }}" class="btn btn-outline-success btn-dashboard">
                        <i class="fas fa-bed"></i> Chambres
                    </a>
                    <a href="{{ route('clients.list') }}" class="btn btn-outline-warning btn-dashboard">
                        <i class="fas fa-users"></i> Clients
                    </a>
                    <a href="{{ route('reservations.list') }}" class="btn btn-outline-info btn-dashboard">
                        <i class="fas fa-calendar-alt"></i> Réservations
                    </a>
                    <a href="{{ route('paiements.list') }}" class="btn btn-outline-secondary btn-dashboard">
                        <i class="fas fa-credit-card"></i> Paiements
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
