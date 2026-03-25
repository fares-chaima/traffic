@extends('layouts.traffic_hub')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h2 class="fw-bold" style="color: #1e2d4d;">Signalements</h2>
    <div class="small">
        <span class="text-muted">Historique des incidents reçus en temps réel</span>
    </div>
</div>
<p class="text-muted mb-4">Consultez les alertes envoyées par les plateformes de Fleet Management.</p>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Type</th>
                    <th>Localisation (Rue)</th>
                    <th>Coordonnées</th>
                    <th>Date & Heure</th>
                    <th class="text-end pe-4">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($signals as $signal)
                @php 
                    $data = is_array($signal->data) ? $signal->data : json_decode($signal->data, true) ?? []; 
                @endphp
                <tr>
                    <td class="ps-4">
                        <span class="badge {{ ($data['incident_type'] ?? '') == 'Accident' ? 'bg-danger' : 'bg-warning text-dark' }} px-3 py-2 rounded-pill">
                            <i class="fa-solid {{ ($data['incident_type'] ?? '') == 'Accident' ? 'fa-car-burst' : 'fa-triangle-exclamation' }} me-1"></i>
                            {{ $data['incident_type'] ?? 'Incident' }}
                        </span>
                    </td>
                    <td class="fw-medium text-dark">{{ $data['street_name'] ?? 'Non précisée' }}</td>
                    <td class="text-muted small">
                        <i class="fa-solid fa-location-dot me-1 text-primary"></i>
                        {{ round($data['latitude'] ?? 0, 5) }}, {{ round($data['longitude'] ?? 0, 5) }}
                    </td>
                    <td class="text-muted">{{ $signal->created_at->format('d/m/Y H:i:s') }}</td>
                    <td class="text-end pe-4">
                        <div class="status-badge justify-content-end">
                            <span class="dot dot-active"></span>
                            <span class="small fw-bold">Reçu</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fa-solid fa-bell-slash fa-3x mb-3 opacity-25"></i>
                        <p>Aucun signalement reçu pour le moment.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $signals->links() }}
</div>
@endsection
