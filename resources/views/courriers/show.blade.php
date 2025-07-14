@extends('layouts.app')
@section('title', 'Détail du courrier')
@section('contenu')
<div class="container-fluid">
    <!-- En-tête avec actions -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1><i class="fas fa-envelope"></i> Détail du courrier</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('courriers.edit', $courrier) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle"></i> Informations du courrier
                    </h5>
                </div>
    <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Référence</label>
                                <p class="form-control-plaintext">{{ $courrier->reference }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Objet</label>
                                <p class="form-control-plaintext">{{ $courrier->objet }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Type</label>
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
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Statut</label>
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
                                    $statusLabels = [
                                        'arrive' => 'Arrivée',
                                        'impute_division' => 'Imputé division',
                                        'decharge_secretaire' => 'Déchargé secrétaire',
                                        'impute_agent' => 'Imputé agent',
                                        'en_cours' => 'En cours',
                                        'traite' => 'Traité',
                                        'archive' => 'Archivé'
                                    ];
                                    $color = $statusColors[$courrier->statut] ?? 'secondary';
                                    $statusLabel = $statusLabels[$courrier->statut] ?? ucfirst(str_replace('_', ' ', $courrier->statut));
                                @endphp
                                <span class="badge bg-{{ $color }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Date de réception</label>
                                <p class="form-control-plaintext">
                                    {{ $courrier->date_reception ? \Carbon\Carbon::parse($courrier->date_reception)->format('d/m/Y H:i') : 'Non définie' }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Agent assigné</label>
                                <p class="form-control-plaintext">
                                    @if($courrier->agent)
                                        {{ $courrier->agent->nom }} {{ $courrier->agent->prenom }}
                                        <br><small class="text-muted">{{ $courrier->agent->email }}</small>
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Service</label>
                                <p class="form-control-plaintext">
                                    @if($courrier->service)
                                        {{ $courrier->service->nom }}
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pièce jointe</label>
                                <p class="form-control-plaintext">
            @if($courrier->fichier_pdf)
                                        <a href="{{ asset('storage/'.$courrier->fichier_pdf) }}" 
                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-file-pdf"></i> Voir le PDF
                                        </a>
            @else
                                        <span class="text-muted">Aucune pièce jointe</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions de workflow -->
            @if(isset($transitions) && count($transitions) > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-cogs"></i> Actions de workflow
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($transitions as $transition)
                        <div class="col-md-4 mb-2">
                            <form action="{{ route('courriers.transition', $courrier->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="transition" value="{{ $transition->name }}">
                                <button type="submit" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-arrow-right"></i>
                                    {{ $transition->title }}
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Historique -->
            @if(isset($historiques) && count($historiques) > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history"></i> Historique des actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($historiques as $historique)
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1">{{ ucfirst(str_replace('_', ' ', $historique->action)) }}</h6>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($historique->created_at)->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                @if($historique->description)
                                    <p class="mb-1">{{ $historique->description }}</p>
                                @endif
                                @if($historique->user)
                                    <small class="text-muted">
                                        Par {{ $historique->user->nom }} {{ $historique->user->prenom }}
                                    </small>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar avec actions rapides -->
        <div class="col-md-4">
            <!-- Actions rapides -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt"></i> Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('courriers.edit', $courrier) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addNoteModal">
                            <i class="fas fa-sticky-note"></i> Ajouter une note
                        </button>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#assignModal">
                            <i class="fas fa-user-plus"></i> Assigner un agent
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#assignServiceModal">
                            <i class="fas fa-building"></i> Assigner à un service
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#changeStatusModal">
                            <i class="fas fa-exchange-alt"></i> Changer le statut
                        </button>
                        <button type="button" class="btn btn-danger" onclick="deleteCourrier({{ $courrier->id }})">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if(isset($notes) && count($notes) > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-sticky-note"></i> Notes
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($notes as $note)
                    <div class="note-item mb-3 p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-1">{{ $note->contenu }}</p>
                                <small class="text-muted">
                                    Par {{ $note->user->nom }} {{ $note->user->prenom }}
                                    le {{ \Carbon\Carbon::parse($note->created_at)->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            @if($note->user_id === Auth::id())
                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                    onclick="deleteNote({{ $note->id }})">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Statistiques -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar"></i> Statistiques
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="stat-item">
                                <h4 class="text-primary">{{ isset($historiques) ? count($historiques) : 0 }}</h4>
                                <small class="text-muted">Actions</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <h4 class="text-info">{{ isset($notes) ? count($notes) : 0 }}</h4>
                                <small class="text-muted">Notes</small>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-12">
                            <div class="stat-item">
                                <h4 class="text-success">
                                    <strong>Créé :</strong> {{ formatDateFr($courrier->created_at) }}
                                </h4>
                                <small class="text-muted">Créé</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'ajout de note -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addNoteModalLabel">Ajouter une note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="{{ route('notes.store') }}" method="POST">
                @csrf
                <input type="hidden" name="courrier_id" value="{{ $courrier->id }}">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="contenu" class="form-label">Contenu de la note</label>
                        <textarea class="form-control" id="contenu" name="contenu" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal d'assignation d'agent -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignModalLabel">Assigner un agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="{{ route('courriers.assign', $courrier->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="agent_id" class="form-label">Sélectionner un agent</label>
                        <select class="form-control" id="agent_id" name="agent_id" required>
                            <option value="">Choisir un agent...</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ $courrier->agent_id == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->nom }} {{ $agent->prenom }} - {{ $agent->service->nom ?? 'Sans service' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Assigner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal d'assignation de service -->
<div class="modal fade" id="assignServiceModal" tabindex="-1" aria-labelledby="assignServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignServiceModalLabel">Assigner à un service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="{{ route('courriers.assignService', $courrier->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="id_service" class="form-label">Sélectionner un service</label>
                        <select class="form-control" id="id_service" name="id_service">
                            <option value="">Choisir un service...</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" {{ $courrier->id_service == $service->id ? 'selected' : '' }}>
                                    {{ $service->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-building"></i> Assigner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de changement de statut -->
<div class="modal fade" id="changeStatusModal" tabindex="-1" aria-labelledby="changeStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeStatusModalLabel">Changer le statut</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form action="{{ route('courriers.changeStatus', $courrier->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="statut" class="form-label">Nouveau statut</label>
                        <select class="form-control" id="statut" name="statut" required>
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
                                <option value="{{ $statut }}" {{ $courrier->statut == $statut ? 'selected' : '' }}>
                                    {{ $statusLabels[$statut] ?? ucfirst(str_replace('_', ' ', $statut)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-exchange-alt"></i> Changer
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

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: #007bff;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #007bff;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -29px;
    top: 12px;
    width: 2px;
    height: calc(100% + 8px);
    background-color: #e9ecef;
}

.timeline-item:last-child::before {
    display: none;
}

.note-item {
    background-color: #f8f9fa;
    border-left: 4px solid #007bff !important;
}

.stat-item h4 {
    margin-bottom: 0;
    font-weight: bold;
}
</style>
@endpush

@push('scripts')
<script>
function deleteCourrier(courrierId) {
    if (confirm('Voulez-vous supprimer ce courrier ?')) {
        const form = document.getElementById('deleteForm');
        form.action = `/courriers/${courrierId}`;
        form.submit();
    }
}

function deleteNote(noteId) {
    if (confirm('Voulez-vous supprimer cette note ?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/notes/${noteId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush 