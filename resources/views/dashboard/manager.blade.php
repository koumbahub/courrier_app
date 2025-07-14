@extends('layouts.app')

@section('title', 'Tableau de bord - Gestionnaire')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-chart-line text-primary"></i>
                        Tableau de bord - Gestionnaire
                    </h1>
                    <p class="text-muted mb-0">Vue d'ensemble des performances et des courriers</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary fs-6">
                        <i class="fas fa-user-tie me-2"></i>
                        Mode Gestionnaire
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques générales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Courriers
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_courriers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Courriers Traités
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['traites'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En Cours
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['en_cours'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                En Retard
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['en_retard'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques par agent -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-users me-2"></i>
                        Performance par Agent
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="agentStatsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Agent</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Traités</th>
                                    <th class="text-center">En cours</th>
                                    <th class="text-center">Assignés</th>
                                    <th class="text-center">En attente</th>
                                    <th class="text-center">Taux (%)</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agentStats as $agent)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <span class="text-white fw-bold">{{ substr($agent->prenom, 0, 1) }}{{ substr($agent->nom, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <strong>{{ $agent->prenom }} {{ $agent->nom }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $agent->service->nom ?? 'Aucun service' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary fs-6">{{ $agent->total_courriers }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ $agent->courriers_traites }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning">{{ $agent->courriers_en_cours }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $agent->courriers_assignes }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $agent->courriers_en_attente }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: {{ $agent->taux_traitement }}%"
                                                 aria-valuenow="{{ $agent->taux_traitement }}" 
                                                 aria-valuemin="0" aria-valuemax="100">
                                                {{ $agent->taux_traitement }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('courriers.index', ['agent' => $agent->id]) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques et statistiques détaillées -->
    <div class="row">
        <!-- Graphique des courriers par statut -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-bar me-2"></i>
                        Évolution des courriers (30 derniers jours)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="courriersChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Statistiques par service -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-building me-2"></i>
                        Par Service
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($synthese as $service)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold">{{ $service->nom }}</span>
                            <span class="badge bg-primary">{{ $service->courriers }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $service->taux_traitement }}%"
                                 aria-valuenow="{{ $service->taux_traitement }}" 
                                 aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                        <small class="text-muted">{{ $service->taux_traitement }}% de taux de traitement</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Courriers récents -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list me-2"></i>
                        Courriers Récents
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Référence</th>
                                    <th>Type</th>
                                    <th>Statut</th>
                                    <th>Agent</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentCourriers as $courrier)
                                <tr>
                                    <td>
                                        <strong>{{ $courrier->reference }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($courrier->type) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'arrive' => 'secondary',
                                                'impute_division' => 'warning',
                                                'decharge_secretaire' => 'info',
                                                'impute_agent' => 'primary',
                                                'en_cours' => 'warning',
                                                'traite' => 'success',
                                                'archive' => 'dark'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$courrier->statut] ?? 'secondary' }}">
                                            {{ ucfirst(str_replace('_', ' ', $courrier->statut)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($courrier->agent)
                                            {{ $courrier->agent->prenom }} {{ $courrier->agent->nom }}
                                        @else
                                            <span class="text-muted">Non assigné</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($courrier->service)
                                            {{ $courrier->service->nom }}
                                        @else
                                            <span class="text-muted">Aucun service</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $courrier->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('courriers.show', $courrier) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique des courriers
const ctx = document.getElementById('courriersChart').getContext('2d');
const courriersChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartData['labels']),
        datasets: [{
            label: 'Courriers arrivés',
            data: @json($chartData['courriers_arrive']),
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }, {
            label: 'Courriers traités',
            data: @json($chartData['courriers_traites']),
            borderColor: 'rgb(54, 162, 235)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                text: 'Évolution des courriers'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Initialisation de DataTables pour le tableau des agents
$(document).ready(function() {
    $('#agentStatsTable').DataTable({
        "order": [[ 1, "desc" ]], // Trier par total décroissant
        "pageLength": 10,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.text-gray-300 {
    color: #dddfeb !important;
}
</style>
@endpush
@endsection 