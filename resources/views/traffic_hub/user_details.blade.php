@extends('layouts.traffic_hub')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">
        <i class="fa-solid fa-user me-2"></i>Détails de l'Utilisateur
    </h2>
    <div>
        <a href="{{ route('traffic_hub.admin.users') }}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>
<p class="text-muted mb-4">Informations détaillées et historique de l'utilisateur.</p>

@if(session('success'))
<div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row g-4">
    <!-- User Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <i class="fa-solid fa-id-card me-2"></i>Informations
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 80px; height: 80px; font-size: 1.5rem;">
                        {{ $user->avatar_initials ?? strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <h4 class="mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-0">{{ $user->email }}</p>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <label class="form-label text-muted small">Rôle</label>
                    <div>
                        <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-secondary' }}">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted small">Téléphone</label>
                    <div>{{ $user->phone ?? 'Non spécifié' }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted small">Statut du Compte</label>
                    <div>
                        @if($user->is_active)
                            <span class="badge bg-success">Actif</span>
                        @else
                            <span class="badge bg-danger">Inactif</span>
                        @endif
                        @if($user->is_approved)
                            <span class="badge bg-primary">Approuvé</span>
                        @else
                            <span class="badge bg-warning text-dark">En attente</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted small">Accès Système</label>
                    <div>
                        @if($user->traffic_hub_access)
                            <span class="badge bg-info me-1">Traffic Hub</span>
                        @endif
                        @if($user->fleet_access)
                            <span class="badge bg-secondary me-1">Fleet Manage</span>
                        @endif
                        @if(!$user->traffic_hub_access && !$user->fleet_access)
                            <span class="badge bg-danger">Aucun accès</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted small">Dernière Connexion</label>
                    <div>{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted small">Membre depuis</label>
                    <div>{{ $user->created_at->format('d/m/Y') }}</div>
                </div>
                
                @if($user->approved_by)
                <div class="mb-3">
                    <label class="form-label text-muted small">Approuvé par</label>
                    <div>{{ $user->approvedBy->name ?? 'N/A' }}</div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Actions -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-secondary text-white">
                <i class="fa-solid fa-cogs me-2"></i>Actions
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if(!$user->is_approved)
                    <form action="{{ route('traffic_hub.admin.users.approve', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fa-solid fa-check me-1"></i> Approuver l'utilisateur
                        </button>
                    </form>
                    @endif
                    
                    <form action="{{ route('traffic_hub.admin.users.toggle', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn {{ $user->is_active ? 'btn-warning' : 'btn-success' }} w-100">
                            <i class="fa-solid fa-{{ $user->is_active ? 'ban' : 'play' }} me-1"></i> 
                            {{ $user->is_active ? 'Désactiver' : 'Activer' }} le compte
                        </button>
                    </form>
                    
                    <hr class="my-2">
                    
                    <label class="form-label text-muted small">Gestion Accès</label>
                    
                    <form action="{{ route('traffic_hub.admin.users.toggle_th', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn {{ $user->traffic_hub_access ? 'btn-outline-danger' : 'btn-outline-success' }} w-100">
                            <i class="fa-solid fa-{{ $user->traffic_hub_access ? 'minus' : 'plus' }} me-1"></i> 
                            {{ $user->traffic_hub_access ? 'Retirer Traffic Hub' : 'Ajouter Traffic Hub' }}
                        </button>
                    </form>
                    
                    <form action="{{ route('traffic_hub.admin.users.toggle_fleet', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn {{ $user->fleet_access ? 'btn-outline-danger' : 'btn-outline-success' }} w-100">
                            <i class="fa-solid fa-{{ $user->fleet_access ? 'minus' : 'plus' }} me-1"></i> 
                            {{ $user->fleet_access ? 'Retirer Fleet' : 'Ajouter Fleet' }}
                        </button>
                    </form>
                    
                    @if($user->id !== Auth::id())
                    <hr class="my-2">
                    <form action="{{ route('traffic_hub.admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fa-solid fa-trash me-1"></i> Supprimer l'utilisateur
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- API Keys -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-key me-2"></i>Clés API de l'utilisateur</span>
                <span class="badge bg-white text-dark">{{ $tokens->count() }} clés</span>
            </div>
            <div class="card-body p-0">
                @if($tokens->count() > 0)
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nom</th>
                            <th>Clé (hash)</th>
                            <th>Créé le</th>
                            <th>Dernière utilisation</th>
                            <th class="text-end pe-4">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tokens as $token)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $token->name }}</td>
                            <td>
                                <code class="small">{{ substr($token->token, 0, 16) }}...</code>
                            </td>
                            <td class="text-muted">{{ $token->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-muted">{{ $token->last_used_at ? $token->last_used_at->format('d/m/Y H:i') : 'Jamais' }}</td>
                            <td class="text-end pe-4">
                                @if($token->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="fa-solid fa-key fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">Aucune clé API pour cet utilisateur</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Activity Log -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-info text-white">
                <i class="fa-solid fa-clock-rotate-left me-2"></i>Historique d'Activité
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <div id="activity-log">
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }
</style>

<script>
    // Load activity logs
    fetch('{{ route("traffic_hub.admin.users.activity", $user->id) }}')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('activity-log');
            if (data.activities && data.activities.length > 0) {
                let html = '<ul class="list-group list-group-flush">';
                data.activities.forEach(activity => {
                    let icon = 'fa-circle-info';
                    let color = 'text-primary';
                    
                    if (activity.type === 'token_created') {
                        icon = 'fa-plus';
                        color = 'text-success';
                    } else if (activity.type === 'token_used') {
                        icon = 'fa-key';
                        color = 'text-info';
                    } else if (activity.type === 'login') {
                        icon = 'fa-sign-in-alt';
                        color = 'text-primary';
                    }
                    
                    html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa-solid ${icon} ${color} me-2"></i>
                            ${activity.description}
                        </div>
                        <small class="text-muted">${new Date(activity.date).toLocaleString('fr-FR')}</small>
                    </li>`;
                });
                html += '</ul>';
                container.innerHTML = html;
            } else {
                container.innerHTML = '<p class="text-muted text-center py-3">Aucune activité récente</p>';
            }
        })
        .catch(error => {
            document.getElementById('activity-log').innerHTML = '<p class="text-danger text-center py-3">Erreur lors du chargement</p>';
        });
</script>
@endsection
