@extends('layouts.traffic_hub')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">
        <i class="fa-solid fa-key me-2"></i>Historique des Clés API
    </h2>
</div>
<p class="text-muted mb-4">Historique complet de toutes les clés API créées dans le système.</p>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-list me-2"></i>Toutes les Clés API</span>
        <span class="badge bg-white text-dark">{{ $tokens->total() }} clés</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Utilisateur</th>
                        <th>Nom de la Clé</th>
                        <th>Token (Hash)</th>
                        <th>Créé le</th>
                        <th>Dernière Utilisation</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tokens as $token)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-secondary text-white me-2">
                                    {{ $token->user ? ($token->user->avatar_initials ?? strtoupper(substr($token->user->name, 0, 2))) : 'N/A' }}
                                </div>
                                <div>
                                    @if($token->user)
                                        <div class="fw-bold">{{ $token->user->name }}</div>
                                        <small class="text-muted">{{ $token->user->email }}</small>
                                    @else
                                        <div class="text-muted">Utilisateur supprimé</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold">{{ $token->name }}</td>
                        <td>
                            <code class="small">{{ substr($token->token, 0, 20) }}...</code>
                        </td>
                        <td class="text-muted">{{ $token->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-muted">
                            @if($token->last_used_at)
                                {{ $token->last_used_at->format('d/m/Y H:i') }}
                            @else
                                Jamais utilisée
                            @endif
                        </td>
                        <td>
                            @if($token->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-key fa-2x mb-2 opacity-25"></i>
                            <p class="mb-0">Aucune clé API trouvée</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent">
        {{ $tokens->links() }}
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
