@extends('layouts.traffic_hub')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">
        <i class="fa-solid fa-users me-2"></i>Gestion des Utilisateurs
    </h2>
</div>
<p class="text-muted mb-4">Gérez les comptes utilisateurs, leurs approbations et statuts.</p>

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

<div class="card border-0 shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <span><i class="fa-solid fa-list me-2"></i>Liste des Utilisateurs</span>
            <div class="btn-group btn-group-sm bg-white rounded-pill p-1">
                <a href="{{ route('traffic_hub.admin.users', ['type' => 'all']) }}" class="btn {{ request()->type === 'all' ? 'btn-primary rounded-pill' : 'text-primary' }} px-3">Tous</a>
                <a href="{{ route('traffic_hub.admin.users', ['type' => 'traffic']) }}" class="btn {{ !request()->has('type') || request()->type === 'traffic' ? 'btn-primary rounded-pill' : 'text-primary' }} px-3">Traffic Hub</a>
                <a href="{{ route('traffic_hub.admin.users', ['type' => 'fleet']) }}" class="btn {{ request()->type === 'fleet' ? 'btn-primary rounded-pill' : 'text-primary' }} px-3">Fleet Manage</a>
            </div>
        </div>
        <span class="badge bg-white text-primary">{{ $users->total() }} utilisateurs</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Utilisateur</th>
                        <th>Rôle</th>
                        <th>Système</th>
                        <th>Clés API</th>
                        <th>Statut</th>
                        <th>Dernière Connexion</th>
                        <th>Créé le</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-2">
                                    {{ $user->avatar_initials ?? strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $user->name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-secondary' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td>
                            @if($user->traffic_hub_access)
                                <span class="badge bg-info text-dark" style="font-size: 10px;">Traffic Hub</span>
                            @endif
                            @if($user->fleet_access)
                                <span class="badge bg-dark text-white" style="font-size: 10px;">Fleet Manage</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-muted">{{ $user->tokens_count ?? 0 }}</span>
                        </td>
                        <td>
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
                        </td>
                        <td class="text-muted">
                            {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais' }}
                        </td>
                        <td class="text-muted">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('traffic_hub.admin.users.details', $user->id) }}" class="btn btn-sm btn-action" title="Voir détails">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                
                                @if(!$user->is_approved)
                                <form action="{{ route('traffic_hub.admin.users.approve', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-action text-success" title="Approuver">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                                @endif
                                
                                <form action="{{ route('traffic_hub.admin.users.toggle', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-action {{ $user->is_active ? 'text-warning' : 'text-success' }}" title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                        <i class="fa-solid fa-{{ $user->is_active ? 'ban' : 'play' }}"></i>
                                    </button>
                                </form>
                                
                                @if($user->id !== Auth::id())
                                <form action="{{ route('traffic_hub.admin.users.delete', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-action text-danger" title="Supprimer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-users fa-2x mb-2 opacity-25"></i>
                            <p class="mb-0">Aucun utilisateur trouvé</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $users->links() }}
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
        font-size: 0.85rem;
    }
</style>
@endsection
