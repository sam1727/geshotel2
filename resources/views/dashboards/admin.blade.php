@extends('layouts.master')

@section('content')
<style>
    .admin-dashboard {
        background: linear-gradient(135deg, #1cc88a, #17a673);
        color: white;
        border-radius: 1.5rem;
        padding: 2rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        position: relative;
        animation: slideIn 0.8s ease-out;
    }

    .admin-dashboard::before {
        content: "";
        background: url('https://cdn-icons-png.flaticon.com/512/2920/2920061.png') no-repeat;
        background-size: 140px;
        opacity: 0.07;
        position: absolute;
        top: 20px;
        right: 20px;
        width: 140px;
        height: 140px;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-icon {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }

    .btn-icon i {
        font-size: 1.2rem;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="admin-dashboard text-center">
                <h2 class="mb-3">👨‍💼 Bienvenue, Administrateur</h2>
                <p class="mb-4">Bonjour <strong>{{ $user->name }}</strong>, vous avez les droits nécessaires pour gérer les ressources clés.</p>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="{{ route('user.list') }}" class="btn btn-light btn-icon fw-semibold shadow-sm">
                        <i class="fas fa-users"></i> Gérer les utilisateurs
                     </a>
                    <a href="{{ route('clients.list') }}" class="btn btn-outline-light btn-icon shadow-sm">
                        <i class="fas fa-user-friends"></i> Gérer les clients
                    </a>
                    <a href="{{ route('reservations.list') }}" class="btn btn-light btn-icon shadow-sm">
                        <i class="fas fa-calendar-check"></i> Gérer les réservations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
