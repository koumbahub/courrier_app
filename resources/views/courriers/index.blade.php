@extends('layouts.app')
@section('title', 'Liste des courriers')
@section('contenu')
<div class="container-fluid">
    <!-- En-tête avec actions -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1><i class="fas fa-envelope"></i> Courriers</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('courriers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouveau courrier
            </a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i class="fas fa-download"></i> Exporter
            </button>
        </div>
    </div>

    <!-- Filtres de recherche -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter"></i> Filtres de recherche
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('courriers.index') }}" id="searchForm">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Recherche</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Référence ou objet...">
                    </div>
                    <div class="col-md-2">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type">
                            <option value="">Tous</option>
                            <option value="arrive" {{ request('type') == 'arrive' ? 'selected' : '' }}>Arrivée</option>
                            <option value="depart" {{ request('type') == 'depart' ? 'selected' : '' }}>Départ</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="statut" class="form-label">Statut</label>
                        <select class="form-select" id="statut" name="statut">
                            <option value="">Tous</option>
                            @php
                                $statusLabels = [
                                    'arrive' => 'Arrivée',
                                    'impute_division' => 'Imputé division',
                                    'decharge_secretaire' => 'Déchargé secrétaire',
                                    'impute_agent' => 'Imputé agent',
                                    'en_cours' => 'En cours',
                                    'traite' => 'Traité',
                                    'archive' => 'Archivé'
                                ];
                            @endphp
                            @foreach($statuts as $statut)
                                <option value="{{ $statut }}" {{ request('statut') == $statut ? 'selected' : '' }}>
                                    {{ $statusLabels[$statut] ?? ucfirst(str_replace('_', ' ', $statut)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="service" class="form-label">Service</label>
                        <select class="form-select" id="service" name="service">
                            <option value="">Tous</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" {{ request('service') == $service->id ? 'selected' : '' }}>
                                    {{ $service->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="agent" class="form-label">Imputer à</label>
                        <select class="form-select" id="agent" name="agent">
                            <option value="">Tous</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ request('agent') == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->nom }} {{ $agent->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Filtres supplémentaires -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="date_debut" class="form-label">Date début</label>
                        <input type="date" class="form-control" id="date_debut" name="date_debut" 
                               value="{{ request('date_debut') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="date_fin" class="form-label">Date fin</label>
                        <input type="date" class="form-control" id="date_fin" name="date_fin" 
                               value="{{ request('date_fin') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="delai" class="form-label">Filtre Délai</label>
                        <select class="form-select" id="delai" name="delai">
                            <option value="">Tous les délais</option>
                            <option value="en_retard" {{ request('delai') == 'en_retard' ? 'selected' : '' }}>En retard</option>
                            <option value="delai_proche" {{ request('delai') == 'delai_proche' ? 'selected' : '' }}>Délai proche</option>
                            <option value="avec_delai" {{ request('delai') == 'avec_delai' ? 'selected' : '' }}>Avec délai</option>
                        </select>
                    </div>
                </div>

                <!-- Statistiques des délais -->
                @if(isset($delaisStats))
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-clock"></i> Statistiques Délais
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-3">
                                        <h5 class="text-primary">{{ $delaisStats['total_avec_delai'] ?? 0 }}</h5>
                                        <small class="text-muted">Avec délai</small>
                                    </div>
                                    <div class="col-3">
                                        <h5 class="text-danger">{{ $delaisStats['en_retard'] ?? 0 }}</h5>
                                        <small class="text-muted">En retard</small>
                                    </div>
                                    <div class="col-3">
                                        <h5 class="text-warning">{{ $delaisStats['delai_proche'] ?? 0 }}</h5>
                                        <small class="text-muted">Délai proche</small>
                                    </div>
                                    <div class="col-3">
                                        <h5 class="text-success">{{ $delaisStats['delai_normal'] ?? 0 }}</h5>
                                        <small class="text-muted">Normal</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Filtres de tri -->
                <div class="row mt-3">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="sort_by" class="form-label">Trier par</label>
                            <select class="form-control" id="sort_by" name="sort_by">
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date création</option>
                                <option value="reference" {{ request('sort_by') == 'reference' ? 'selected' : '' }}>Référence</option>
                                <option value="objet" {{ request('sort_by') == 'objet' ? 'selected' : '' }}>Objet</option>
                                <option value="statut" {{ request('sort_by') == 'statut' ? 'selected' : '' }}>Statut</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="sort_order" class="form-label">Ordre</label>
                            <select class="form-control" id="sort_order" name="sort_order">
                                <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Décroissant</option>
                                <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Croissant</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                                <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Réinitialiser
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Actions en masse -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        <label class="form-check-label" for="selectAll">
                            Sélectionner tout
                        </label>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <button type="button" class="btn btn-warning btn-sm" id="bulkArchive" disabled>
                        <i class="fas fa-archive"></i> Archiver sélectionnés
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" id="bulkDelete" disabled>
                        <i class="fas fa-trash"></i> Supprimer sélectionnés
                    </button>
                </div>
            </div>
        </div>
</div>

    <!-- Tableau des courriers -->
    <div class="card">
        <div class="card-body">
            @if($courriers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" class="form-check-input" id="selectAllTable">
                                </th>
            <th>Référence</th>
            <th>Objet</th>
            <th>Origine</th>
            <th>Type</th>
            <th>Statut</th>
                                <th>Agent</th>
                                <th>Service</th>
            <th>Date de réception</th>
            <th>Délai</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($courriers as $courrier)
        <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input courrier-checkbox" 
                                           value="{{ $courrier->id }}">
                                </td>
                                <td>
                                    <strong>{{ $courrier->reference }}</strong>
                                    @if($courrier->fichier_pdf)
                                        <i class="fas fa-paperclip text-info" title="Pièce jointe"></i>
                                    @endif
                                </td>
                                <td>{{ Str::limit($courrier->objet, 50) }}</td>
                                <td>{{ Str::limit($courrier->origine, 50) }}</td>
                                <td>
                                    @php
                                        $typeLabels = [
                                            'arrive' => 'Arrivée',
                                            'depart' => 'Départ'
                                        ];
                                        $typeLabel = $typeLabels[$courrier->type] ?? ucfirst($courrier->type);
                                    @endphp
                                    <span class="badge bg-{{ $courrier->type == 'arrive' ? 'success' : 'info' }}">
                                        {{ $typeLabel }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'arrivée' => 'secondary',
                                            'impute_division' => 'warning',
                                            'decharge_secretaire' => 'info',
                                            'impute_agent' => 'primary',
                                            'en_cours' => 'warning',
                                            'traite' => 'success',
                                            'archive' => 'dark'
                                        ];
                                        $color = $statusColors[$courrier->statut] ?? 'secondary';
                                    @endphp
                                    @php
                                        $statusLabels = [
                                            'arrive' => 'Arrivée',
                                            'impute_division' => 'Imputé division',
                                            'decharge_secretaire' => 'Déchargé secrétaire',
                                            'impute_agent' => 'Imputé agent',
                                            'en_cours' => 'En cours',
                                            'traite' => 'Traité',
                                            'archive' => 'Archivé'
                                        ];
                                        $statusLabel = $statusLabels[$courrier->statut] ?? ucfirst(str_replace('_', ' ', $courrier->statut));
                                    @endphp
                                    <span class="badge bg-{{ $color }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>
                                    @if($courrier->agent)
                                        {{ $courrier->agent->nom }} {{ $courrier->agent->prenom }}
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </td>
                                <td>
                                    @if($courrier->service)
                                        {{ $courrier->service->nom }}
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </td>
                                <td>{{ $courrier->date_reception ? \Carbon\Carbon::parse($courrier->date_reception)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($courrier->date_limite)
                                        @php
                                            $joursRestants = $courrier->getJoursRestants();
                                            $color = $courrier->getDelaiColor();
                                            $status = $courrier->getDelaiStatus();
                                        @endphp
                                        @if(in_array($courrier->statut, ['traite', 'archive']))
                                            <span class="badge bg-success" title="{{ $status }}">
                                                Traité
                                            </span>
                                            <br>
                                            <small class="text-muted">Délai respecté</small>
                                        @else
                                            <span class="badge bg-{{ $color }}" title="{{ $status }}">
                                                @if($joursRestants < 0)
                                                    {{ abs($joursRestants) }}j retard
                                                @elseif($joursRestants <= 3)
                                                    {{ $joursRestants }}j urgent
                                                @elseif($joursRestants <= 7)
                                                    {{ $joursRestants }}j attention
                                                @else
                                                    {{ $joursRestants }}j
                                                @endif
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($courrier->date_limite)->format('d/m/Y') }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted">Aucun délai</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('courriers.show', $courrier) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('courriers.edit', $courrier) }}" 
                                           class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="deleteCourrier({{ $courrier->id }})" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Affichage de {{ $courriers->firstItem() }} à {{ $courriers->lastItem() }} 
                        sur {{ $courriers->total() }} courriers
                    </div>
                    <div>
                        {{ $courriers->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun courrier trouvé</h5>
                    <p class="text-muted">Aucun courrier ne correspond à vos critères de recherche.</p>
                    <a href="{{ route('courriers.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Créer un courrier
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal d'export -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                <h5 class="modal-title" id="exportModalLabel">Exporter les courriers</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
            <form action="{{ route('courriers.export') }}" method="POST">
                @csrf
                            <div class="modal-body">
                    <p>Les filtres actuels seront appliqués à l'export.</p>
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="type" value="{{ request('type') }}">
                    <input type="hidden" name="statut" value="{{ request('statut') }}">
                    <input type="hidden" name="service" value="{{ request('service') }}">
                    <input type="hidden" name="agent" value="{{ request('agent') }}">
                    <input type="hidden" name="date_debut" value="{{ request('date_debut') }}">
                    <input type="hidden" name="date_fin" value="{{ request('date_fin') }}">
                            </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-download"></i> Exporter CSV
                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

<!-- Modal de confirmation suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmation de suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer ce courrier ?</p>
                <p class="text-danger"><strong>Cette action est irréversible.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la sélection multiple
    const selectAll = document.getElementById('selectAll');
    const selectAllTable = document.getElementById('selectAllTable');
    const courrierCheckboxes = document.querySelectorAll('.courrier-checkbox');
    const bulkArchive = document.getElementById('bulkArchive');
    const bulkDelete = document.getElementById('bulkDelete');

    // Sélectionner tout
    function updateSelectAll() {
        const checkedBoxes = document.querySelectorAll('.courrier-checkbox:checked');
        const totalBoxes = courrierCheckboxes.length;
        
        selectAll.checked = checkedBoxes.length === totalBoxes;
        selectAllTable.checked = checkedBoxes.length === totalBoxes;
        
        // Activer/désactiver les boutons d'action en masse
        const hasSelection = checkedBoxes.length > 0;
        bulkArchive.disabled = !hasSelection;
        bulkDelete.disabled = !hasSelection;
    }

    selectAll.addEventListener('change', function() {
        courrierCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectAll();
    });

    selectAllTable.addEventListener('change', function() {
        courrierCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectAll();
    });

    courrierCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectAll);
    });

    // Actions en masse
    bulkArchive.addEventListener('click', function() {
        const selectedIds = getSelectedCourrierIds();
        if (selectedIds.length > 0) {
            if (confirm(`Voulez-vous archiver ${selectedIds.length} courrier(s) ?`)) {
                performBulkAction('archive', selectedIds);
            }
        }
    });

    bulkDelete.addEventListener('click', function() {
        const selectedIds = getSelectedCourrierIds();
        if (selectedIds.length > 0) {
            if (confirm(`Voulez-vous supprimer définitivement ${selectedIds.length} courrier(s) ?`)) {
                performBulkAction('delete', selectedIds);
            }
        }
    });

    function getSelectedCourrierIds() {
        const checkedBoxes = document.querySelectorAll('.courrier-checkbox:checked');
        return Array.from(checkedBoxes).map(checkbox => checkbox.value);
    }

    function performBulkAction(action, courrierIds) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("courriers.bulkAction") }}';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = action;
        form.appendChild(actionInput);
        
        courrierIds.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'courriers[]';
            input.value = id;
            form.appendChild(input);
        });
        
        document.body.appendChild(form);
        form.submit();
    }

    // Suppression individuelle
    window.deleteCourrier = function(courrierId) {
        if (confirm('Voulez-vous supprimer ce courrier ?')) {
            const form = document.getElementById('deleteForm');
            form.action = `/courriers/${courrierId}`;
            form.submit();
        }
    };

    // Auto-submit du formulaire de recherche lors du changement de tri
    const sortBy = document.getElementById('sort_by');
    const sortOrder = document.getElementById('sort_order');
    
    if (sortBy) {
        sortBy.addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });
    }
    
    if (sortOrder) {
        sortOrder.addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });
    }
});
</script>
@endpush 