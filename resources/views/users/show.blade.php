@extends('layouts.app')
@section('title', 'Détail de l\'utilisateur')
@section('contenu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user"></i> Détail de l'utilisateur
                    </h5>
                    <div>
                        <a href="{{ route('users.permissions', $user->id) }}" class="btn btn-info btn-sm me-2">
                            <i class="fas fa-shield-alt"></i> Permissions
                        </a>
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm me-2">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="text-primary">Informations personnelles</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Nom :</strong></td>
                                    <td>{{ $user->nom }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Prénom :</strong></td>
                                    <td>{{ $user->prenom }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email :</strong></td>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                
                                <tr>
                                    <td><strong>Date de création :</strong></td>
                                    <td>{{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : 'Non disponible' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Dernière modification :</strong></td>
                                    <td>{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Non disponible' }}</td>
                                </tr>

                            </table>

                            <h6 class="text-primary mt-4">Affectations</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Service :</strong></td>
                                    <td>
                                        @if($user->service)
                                            <span class="badge bg-info">{{ $user->service->nom }}</span>
                                        @else
                                            <span class="text-muted">Aucun service assigné</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Position :</strong></td>
                                    <td>
                                        @if($user->position)
                                            <span class="badge bg-success">{{ $user->position->nom }}</span>
                                        @else
                                            <span class="text-muted">Aucune position assignée</span>
                                        @endif
                                    </td>
                                </tr>
                                @php
                                    $currentPosition = $user->agentPositions->filter(function($agentPosition) {
                                        return $agentPosition->date_fin_aff === null || 
                                               ($agentPosition->date_fin_aff && \Carbon\Carbon::parse($agentPosition->date_fin_aff)->isFuture());
                                    })->first();
                                @endphp
                                @if($currentPosition)
                                    <tr>
                                        <td><strong>Date de début d'affectation :</strong></td>
                                        <td>
                                            @if($currentPosition && $currentPosition->date_debut_aff)
                                                <span class="badge bg-info">{{ \Carbon\Carbon::parse($currentPosition->date_debut_aff)->format('d/m/Y') }}</span>
                                            @else
                                                <span class="text-muted">Non définie</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            </table>

                            @if($user->agentPositions->count() > 0)
                                <h6 class="text-primary mt-4">Historique des positions assignées</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Position</th>
                                                <th>Date de début</th>
                                                <th>Date de fin</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($user->agentPositions->sortByDesc('date_debut_aff') as $agentPosition)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $agentPosition->position->nom }}</strong>
                                                    </td>
                                                    <td>
                                                        @if($agentPosition->date_debut_aff)
                                                            {{ \Carbon\Carbon::parse($agentPosition->date_debut_aff)->format('d/m/Y') }}
                                                        @else
                                                            <span class="text-muted">Non définie</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($agentPosition->date_fin_aff)
                                                            {{ \Carbon\Carbon::parse($agentPosition->date_fin_aff)->format('d/m/Y') }}
                                                        @else
                                                            <span class="text-muted">En cours</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($agentPosition->date_fin_aff === null)
                                                            <span class="badge bg-success">Actif</span>
                                                        @elseif(\Carbon\Carbon::parse($agentPosition->date_fin_aff)->isPast())
                                                            <span class="badge bg-secondary">Terminé</span>
                                                        @else
                                                            <span class="badge bg-warning">Futur</span>
                                                        @endif
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            @if($user->courriers->count() > 0)
                                <h6 class="text-primary mt-4">Courriers assignés</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Référence</th>
                                                <th>Objet</th>
                                                <th>Statut</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($user->courriers->take(5) as $courrier)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('courriers.show', $courrier->id) }}">
                                                            {{ $courrier->reference }}
                                                        </a>
                                                    </td>
                                                    <td>{{ Str::limit($courrier->objet, 50) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $courrier->statut == 'traite' ? 'success' : ($courrier->statut == 'en_cours' ? 'warning' : 'info') }}">
                                                            {{ $courrier->statut }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $courrier->created_at->format('d/m/Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if($user->courriers->count() > 5)
                                        <p class="text-muted small">
                                            Affichage des 5 premiers courriers sur {{ $user->courriers->count() }} au total.
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-chart-bar"></i> Statistiques
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h4 class="text-primary">{{ $user->courriers->count() }}</h4>
                                                <small class="text-muted">Courriers assignés</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-success">{{ $user->courriers->where('statut', 'traite')->count() }}</h4>
                                            <small class="text-muted">Courriers traités</small>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h4 class="text-warning">{{ $user->courriers->where('statut', 'en_cours')->count() }}</h4>
                                                <small class="text-muted">En cours</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-info">{{ $user->agentPositions->filter(function($agentPosition) {
                                                return $agentPosition->date_fin_aff === null || 
                                                       ($agentPosition->date_fin_aff && \Carbon\Carbon::parse($agentPosition->date_fin_aff)->isFuture());
                                            })->count() }}</h4>
                                            <small class="text-muted">Positions actives</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-cogs"></i> Actions rapides
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('users.editPositions', $user->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-user-tag"></i> Gérer les positions
                                        </a>
                                        <button type="button" class="btn btn-outline-warning btn-sm" 
                                                onclick="showChangePasswordModal()">
                                            <i class="fas fa-key"></i> Changer le mot de passe
                                        </button>
                                        @if($user->id !== auth()->id())
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="confirmDelete()">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour changer le mot de passe -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Changer le mot de passe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.changePassword', $user->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="current_password" class="form-label">Mot de passe actuel</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password_confirmation" class="form-label">Confirmation</label>
                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form de suppression -->
<form id="deleteForm" action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
function showChangePasswordModal() {
    const modal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
    modal.show();
}

function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endpush 