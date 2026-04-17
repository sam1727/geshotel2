@extends('layouts.master')

@section('content')
<style>
    .welcome-card {
        background: linear-gradient(to right, #4e73df, #224abe);
        color: white;
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        position: relative;
        animation: fadeIn 1s ease-in-out;
    }

    .welcome-card::before {
        content: "";
        background: url('https://cdn-icons-png.flaticon.com/512/3135/3135715.png') no-repeat;
        background-size: 150px;
        opacity: 0.05;
        position: absolute;
        top: 20px;
        right: 20px;
        width: 150px;
        height: 150px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-icon {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-icon i {
        font-size: 1.2rem;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card welcome-card p-5">
                <div class="text-center">
                    <h1 class="display-5 fw-bold">👑 Bienvenue, Super_Admin</h1>
                    <p class="lead mt-3">Bonjour <strong>{{ $user->name }}</strong>,</p>
                    <p class="mb-4">Tu as un contrôle total sur le système : gestion des utilisateurs, rôles, chambres, réservations, et plus.</p>
                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <a href="{{ route('user.list') }}" class="btn btn-light btn-icon fw-semibold shadow-sm">
                            <i class="fas fa-users"></i> Gérer les utilisateurs
                        </a>
                        <a href="{{ route('Role.listrole') }}" class="btn btn-outline-light btn-icon fw-semibold shadow-sm">
                            <i class="fas fa-user-shield"></i> Gérer les rôles
                        </a>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
