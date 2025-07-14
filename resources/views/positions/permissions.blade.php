@extends('layouts.app')
@section('title', 'Gestion des permissions par position')
@section('contenu')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1><i class="fas fa-shield-alt"></i> Gestion des permissions par position</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('positions.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour aux positions
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-table"></i> Matrice des permissions
            </h5>
            <p class="text-muted mb-0">Cochez les cases pour attribuer des permissions aux positions</p>
        </div>
        <div class="card-body">
            <form action="{{ route('positions.permissions.updateAll') }}" method="POST" id="permissionsForm">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th style="min-width: 200px;">Positions / Permissions</th>
                                @foreach($permissions as $permission)
                                    <th class="text-center" style="min-width: 150px;">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="small">{{ $permission->nom }}</span>
                                            <button type="button" class="btn btn-sm btn-outline-light mt-1" 
                                                    onclick="toggleColumn({{ $permission->id }})">
                                                <i class="fas fa-check"></i> Tout
                                            </button>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($positions as $position)
                                <tr>
                                    <td class="fw-bold">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-tie me-2"></i>
                                            {{ $position->nom }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $position->agentPositions->count() }} agent(s) assigné(s)
                                        </small>
                                    </td>
                                    @foreach($permissions as $permission)
                                        <td class="text-center align-middle">
                                            <div class="form-check d-flex justify-content-center">
                                                <input type="checkbox" 
                                                       class="form-check-input permission-checkbox" 
                                                       name="permissions[{{ $position->id }}][]" 
                                                       value="{{ $permission->id }}"
                                                       id="permission_{{ $position->id }}_{{ $permission->id }}"
                                                       {{ $position->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="permission_{{ $position->id }}_{{ $permission->id }}">
                                                    <i class="fas fa-check text-success"></i>
                                                </label>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-info" onclick="selectAll()">
                            <i class="fas fa-check-double"></i> Tout sélectionner
                        </button>
                        <button type="button" class="btn btn-warning" onclick="deselectAll()">
                            <i class="fas fa-times"></i> Tout désélectionner
                        </button>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Enregistrer toutes les permissions
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-users"></i> Positions
                    </h5>
                    <h3>{{ $positions->count() }}</h3>
                    <p class="mb-0">Total des positions</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-key"></i> Permissions
                    </h5>
                    <h3>{{ $permissions->count() }}</h3>
                    <p class="mb-0">Total des permissions</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-link"></i> Attributions
                    </h5>
                    <h3>{{ $positions->sum(function($position) { return $position->permissions->count(); }) }}</h3>
                    <p class="mb-0">Permissions attribuées</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleColumn(permissionId) {
    const checkboxes = document.querySelectorAll(`input[value="${permissionId}"]`);
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = !allChecked;
    });
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.permission-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('.permission-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
}

// Confirmation avant soumission
document.getElementById('permissionsForm').addEventListener('submit', function(e) {
    const checkedBoxes = document.querySelectorAll('.permission-checkbox:checked');
    if (checkedBoxes.length === 0) {
        if (!confirm('Aucune permission n\'est sélectionnée. Voulez-vous vraiment continuer ?')) {
            e.preventDefault();
        }
    } else {
        if (!confirm(`Vous êtes sur le point de mettre à jour ${checkedBoxes.length} attribution(s) de permission(s). Continuer ?`)) {
            e.preventDefault();
        }
    }
});

// Amélioration de l'UX : changement de couleur des cases cochées
document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const cell = this.closest('td');
        if (this.checked) {
            cell.classList.add('table-success');
        } else {
            cell.classList.remove('table-success');
        }
    });
});

// Initialiser les couleurs au chargement
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.permission-checkbox:checked').forEach(checkbox => {
        const cell = checkbox.closest('td');
        cell.classList.add('table-success');
    });
});
</script>
@endpush

@push('styles')
<style>
.table-responsive {
    max-height: 70vh;
    overflow-y: auto;
}

.table th {
    position: sticky;
    top: 0;
    background-color: #343a40;
    z-index: 10;
}

.form-check-input:checked {
    background-color: #198754;
    border-color: #198754;
}

.table-success {
    background-color: rgba(25, 135, 84, 0.1) !important;
}

.permission-checkbox {
    transform: scale(1.2);
}

.form-check-label {
    cursor: pointer;
}

.btn-sm {
    font-size: 0.75rem;
}
</style>
@endpush
@endsection 