@extends('layouts.app')

@section('title', 'Modifier les permissions - ' . $position->nom)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-shield-alt me-2"></i>
                        Modifier les permissions pour : <strong>{{ $position->nom }}</strong>
                    </h4>
                    <p class="text-muted mb-0">
                        Cochez les permissions que vous souhaitez attribuer à cette position
                    </p>
                </div>
                <div class="card-body">
                    <form action="{{ route('positions.permissions.update', $position->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="permissions-section">
                                    <h5 class="mb-3">
                                        <i class="fas fa-list-check me-2"></i>
                                        Permissions disponibles
                                    </h5>
                                    
                                    @if($permissions->count() > 0)
                                        <div class="row">
                                            @foreach($permissions as $permission)
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-check">
                                                        <input 
                                                            class="form-check-input permission-checkbox" 
                                                            type="checkbox" 
                                                            name="permissions[]" 
                                                            value="{{ $permission->id }}" 
                                                            id="permission_{{ $permission->id }}"
                                                            {{ $position->permissions->contains($permission->id) ? 'checked' : '' }}
                                                        >
                                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                            <strong>{{ $permission->nom }}</strong>
                                                            @if($permission->description)
                                                                <br>
                                                                <small class="text-muted">{{ $permission->description }}</small>
                                                            @endif
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Aucune permission n'est disponible pour le moment.
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="position-info">
                                    <h5 class="mb-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Informations de la position
                                    </h5>
                                    
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $position->nom }}</h6>
                                            @if($position->description)
                                                <p class="card-text">{{ $position->description }}</p>
                                            @endif
                                            
                                            <div class="mt-3">
                                                <strong>Permissions actuellement assignées :</strong>
                                                <div class="mt-2">
                                                    @if($position->permissions->count() > 0)
                                                        @foreach($position->permissions as $permission)
                                                            <span class="badge bg-primary me-1 mb-1">
                                                                {{ $permission->nom }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted">Aucune permission assignée</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('positions.permissions.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>
                                        Retour à la liste
                                    </a>
                                    
                                    <div>
                                        <button type="button" class="btn btn-outline-primary me-2" id="selectAll">
                                            <i class="fas fa-check-double me-2"></i>
                                            Tout sélectionner
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary me-2" id="deselectAll">
                                            <i class="fas fa-times me-2"></i>
                                            Tout désélectionner
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>
                                            Enregistrer les modifications
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sélectionner tout
    document.getElementById('selectAll').addEventListener('click', function() {
        document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
            checkbox.checked = true;
        });
    });
    
    // Désélectionner tout
    document.getElementById('deselectAll').addEventListener('click', function() {
        document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
            checkbox.checked = false;
        });
    });
    
    // Confirmation avant soumission
    document.querySelector('form').addEventListener('submit', function(e) {
        const checkedPermissions = document.querySelectorAll('.permission-checkbox:checked').length;
        if (checkedPermissions === 0) {
            if (!confirm('Aucune permission n\'est sélectionnée. Voulez-vous vraiment continuer ?')) {
                e.preventDefault();
            }
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.permissions-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.position-info {
    position: sticky;
    top: 20px;
}

.form-check {
    padding: 10px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    background: white;
    transition: all 0.2s ease;
}

.form-check:hover {
    border-color: #007bff;
    box-shadow: 0 2px 4px rgba(0,123,255,0.1);
}

.form-check-input:checked + .form-check-label {
    color: #007bff;
    font-weight: 600;
}

.badge {
    font-size: 0.8em;
}
</style>
@endpush
@endsection 