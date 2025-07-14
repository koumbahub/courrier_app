@extends('layouts.app')

@section('title', 'Tableau de bord - Agent')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-user text-success"></i>
                        Mon Tableau de bord
                    </h1>
                    <p class="text-muted mb-0">Vue d'ensemble de vos courriers et performances</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-success fs-6">
                        <i class="fas fa-user me-2"></i>
                        Mode Agent
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques personnelles -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Mes Courriers
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $personalStats['total_courriers'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-inbox fa-2x text-gray-300"></i>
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
                                Traités
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $personalStats['courriers_traites'] }}</div>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $myCourriers['en_cours'] }}</div>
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
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $myCourriers['en_retard'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Détail des courriers -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list me-2"></i>
                        Détail de mes courriers
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h4 class="text-primary">{{ $myCourriers['total'] }}</h4>
                                <p class="mb-0 text-muted">Total</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h4 class="text-success">{{ $myCourriers['traites'] }}</h4>
                                <p class="mb-0 text-muted">Traités</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h4 class="text-warning">{{ $myCourriers['en_cours'] }}</h4>
                                <p class="mb-0 text-muted">En cours</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h4 class="text-info">{{ $myCourriers['assignes'] }}</h4>
                                <p class="mb-0 text-muted">Assignés</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Barre de progression du taux de traitement -->
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold">Taux de traitement</span>
                            <span class="badge bg-primary">{{ $personalStats['taux_traitement'] }}%</span>
                        </div>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $personalStats['taux_traitement'] }}%"
                                 aria-valuenow="{{ $personalStats['taux_traitement'] }}" 
                                 aria-valuemin="0" aria-valuemax="100">
                                {{ $personalStats['taux_traitement'] }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques détaillées -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie me-2"></i>
                        Mes Statistiques
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <h5 class="text-primary">{{ $personalStats['courriers_ce_mois'] }}</h5>
                                <small class="text-muted">Ce mois</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <h5 class="text-success">{{ $personalStats['courriers_aujourd_hui'] }}</h5>
                                <small class="text-muted">Aujourd'hui</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <h5 class="text-info">{{ $personalStats['temps_moyen_traitement'] }}</h5>
                                <small class="text-muted">Jours moyen</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center">
                                <h5 class="text-warning">{{ $myCourriers['en_attente'] }}</h5>
                                <small class="text-muted">En attente</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-tasks me-2"></i>
                        Actions Rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('courriers.index', ['statut' => 'en_cours']) }}" 
                           class="btn btn-warning btn-lg">
                            <i class="fas fa-clock me-2"></i>
                            Mes courriers en cours
                        </a>
                        <a href="{{ route('courriers.index', ['statut' => 'impute_agent']) }}" 
                           class="btn btn-info btn-lg">
                            <i class="fas fa-user-check me-2"></i>
                            Courriers assignés
                        </a>
                        <a href="{{ route('courriers.create') }}" 
                           class="btn btn-success btn-lg">
                            <i class="fas fa-plus me-2"></i>
                            Nouveau courrier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Courriers récents -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i>
                        Mes Courriers Récents
                    </h6>
                    <a href="{{ route('courriers.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tous mes courriers
                    </a>
                </div>
                <div class="card-body">
                    @if($recentMyCourriers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Référence</th>
                                        <th>Type</th>
                                        <th>Statut</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentMyCourriers as $courrier)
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
                                            @if($courrier->statut === 'impute_agent')
                                                <a href="{{ route('courriers.edit', $courrier) }}" 
                                                   class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun courrier récent</h5>
                            <p class="text-muted">Vous n'avez pas encore de courriers assignés.</p>
                            <a href="{{ route('courriers.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Créer un courrier
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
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

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-2px);
}
</style>
@endpush
@endsection 