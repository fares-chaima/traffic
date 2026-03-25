@extends('layouts.traffic_hub')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">
        <i class="fa-solid fa-user me-2"></i>Mon Profil
    </h2>
</div>
<p class="text-muted mb-4">Gérez vos informations personnelles et votre compte.</p>

@if(session('success'))
<div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-exclamation-triangle me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row g-4">
    <!-- Profile Info -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <i class="fa-solid fa-id-card me-2"></i>Informations du Profil
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('traffic_hub.profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom Complet</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse Email</label>
                        <input type="email" class="form-control" id="email" value="{{ Auth::user()->email }}" disabled>
                        <div class="form-text">L'email ne peut pas être modifié.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Téléphone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ Auth::user()->phone ?? '' }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->role === 'admin' ? 'Administrateur' : 'Utilisateur' }}" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Statut du Compte</label>
                        <div>
                            @if(Auth::user()->is_approved)
                                <span class="badge bg-success">Approuvé</span>
                            @else
                                <span class="badge bg-warning text-dark">En attente d'approbation</span>
                            @endif
                            @if(Auth::user()->is_active)
                                <span class="badge bg-primary">Actif</span>
                            @else
                                <span class="badge bg-danger">Inactif</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Dernière connexion</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->last_login_at ? Auth::user()->last_login_at->format('d/m/Y H:i') : 'Jamais' }}" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Membre depuis</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->created_at->format('d/m/Y') }}" disabled>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save me-1"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-secondary text-white">
                <i class="fa-solid fa-lock me-2"></i>Changer le Mot de Passe
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('traffic_hub.profile.password') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Mot de Passe Actuel</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Nouveau Mot de Passe</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required minlength="8">
                        <div class="form-text">Minimum 8 caractères.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Confirmer le Nouveau Mot de Passe</label>
                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary">
                        <i class="fa-solid fa-key me-1"></i> Changer le Mot de Passe
                    </button>
                </form>
            </div>
        </div>

        <!-- Account Stats -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-info text-white">
                <i class="fa-solid fa-chart-bar me-2"></i>Statistiques du Compte
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <h3 class="mb-0 text-primary">{{ $tokenCount }}</h3>
                            <small class="text-muted">Clés API</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <h3 class="mb-0 text-success">{{ $apiCalls }}</h3>
                            <small class="text-muted">Appels API</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
