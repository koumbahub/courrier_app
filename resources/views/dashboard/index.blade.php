@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('contenu')
<h1>Tableau de bord</h1>

{{-- Cartes synthétiques délais --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Courriers en retard</h5>
                <p class="card-text display-4">{{ $delaisStats['en_retard'] ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Délai proche</h5>
                <p class="card-text display-4">{{ $delaisStats['delai_proche'] ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Courriers récents --}}
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-clock"></i> Courriers récents</h5>
            </div>
            <div class="card-body p-0">
                @if(isset($recentCourriers) && count($recentCourriers) > 0)

                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Objet</th>
                                <th>Origine</th>
                                <th>Service</th>
                                <th>Agent</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentCourriers as $courrier)
                            <tr>
                                <td>
                                    <strong>{{ $courrier->reference ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    {{ Str::limit($courrier->objet ?? 'Sans objet', 50) }}
                                </td>
                                <td>
                                    {{ Str::limit($courrier->origine ?? 'N/A', 50) }}
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $courrier->service->nom ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $courrier->agent->nom ?? 'N/A' }} {{ $courrier->agent->prenom ?? '' }}
                                </td>
                                <td>
                                    @switch($courrier->statut)
                                        @case('arrive')
                                            <span class="badge bg-secondary">Arrivée</span>
                                            @break
                                        @case('impute_division')
                                            <span class="badge bg-info">Imputé division</span>
                                            @break
                                        @case('decharge_secretaire')
                                            <span class="badge bg-warning">Déchargé secrétaire</span>
                                            @break
                                        @case('en_cours')
                                            <span class="badge bg-primary">En cours</span>
                                            @break
                                        @case('traite')
                                            <span class="badge bg-success">Traité</span>
                                            @break
                                        @case('archive')
                                            <span class="badge bg-dark">Archivé</span>
                                            @break
                                        @default
                                            <span class="badge bg-light text-dark">{{ $courrier->statut }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    {{ $courrier->created_at ? $courrier->created_at->format('d/m/Y H:i') : 'N/A' }}
                                </td>
                                <td>
                                    <a href="{{ route('courriers.show', $courrier->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('courriers.edit', $courrier->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">Aucun courrier récent à afficher</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Tableau récapitulatif délais --}}
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-table"></i> Récapitulatif Délais</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Statistique</th>
                            <th>Valeur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Courriers avec délai</td>
                            <td>{{ $delaisStats['total_avec_delai'] ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td>En retard</td>
                            <td>{{ $delaisStats['en_retard'] ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td>Délai proche (&le; 7 jours)</td>
                            <td>{{ $delaisStats['delai_proche'] ?? 0 }}</td>
                        </tr>
                        <tr>
                            <td>Délai normal (&gt; 7 jours)</td>
                            <td>{{ $delaisStats['delai_normal'] ?? 0 }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{-- Tableau récapitulatif par statut --}}
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-table"></i> Récapitulatif par statut</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Statut</th>
                            <th>Nombre</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Arrivée</td><td>{{ $statuts['arrive'] ?? 0 }}</td></tr>
                        <tr><td>Imputé division</td><td>{{ $statuts['impute_division'] ?? 0 }}</td></tr>
                        <tr><td>Déchargé secrétaire</td><td>{{ $statuts['decharge_secretaire'] ?? 0 }}</td></tr>
                        <tr><td>Imputé agent</td><td>{{ $statuts['impute_agent'] ?? 0 }}</td></tr>
                        <tr><td>En cours</td><td>{{ $statuts['en_cours'] ?? 0 }}</td></tr>
                        <tr><td>Traité</td><td>{{ $statuts['traite'] ?? 0 }}</td></tr>
                        <tr><td>Archivé</td><td>{{ $statuts['archive'] ?? 0 }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total courriers</h5>
                <p class="card-text display-4">{{ $stats['total_courriers'] ?? 0 }}</p>
                <hr>
                <h6 class="card-title">Agent ayant traité le plus de courriers</h6>
                <p class="card-text">
                    @if(isset($topAgent) && $topAgent)
                        {{ $topAgent->nom }} {{ $topAgent->prenom }}<br>
                        <span class="text-light">({{ $topAgent->total }} courriers traités)</span>
                    @else
                        <span class="text-light">Aucun agent trouvé</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Courriers aujourd'hui</h5>
                <p class="card-text display-4">{{ $stats['courriers_aujourd_hui'] ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-secondary mb-3">
            <div class="card-body">
                <h5 class="card-title">Courriers ce mois</h5>
                <p class="card-text display-4">{{ $stats['courriers_ce_mois'] ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Courriers traités</h5>
                <p class="card-text display-4">{{ $stats['traites'] ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-dark mb-3">
            <div class="card-body">
                <h5 class="card-title">Courriers archivés</h5>
                <p class="card-text display-4">{{ $stats['archives'] ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Taux de traitement</h5>
                <p class="card-text display-4">{{ $stats['taux_traitement'] ?? 0 }}%</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Temps moyen de traitement</h5>
                <p class="card-text display-4">{{ $stats['temps_moyen_traitement'] ?? 0 }} j</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <h2>Vue synthétique</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Division</th>
                    <th>Total traités</th>
                    <th>Total en attente</th>
                </tr>
            </thead>
            <tbody>
                @isset($synthese)
                    @foreach($synthese as $division)
                    <tr>
                        <td>{{ $division['nom'] }}</td>
                        <td>{{ $division['traites'] }}</td>
                        <td>{{ $division['en_attente'] }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr><td colspan="3" class="text-center">Aucune donnée</td></tr>
                @endisset
            </tbody>
        </table>
    </div>
</div>
@endsection 