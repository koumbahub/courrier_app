@extends('layouts.app')
@section('title', 'Gérer la position de l\'utilisateur')
@section('contenu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-tag"></i> Gérer la position de {{ $user->nom }} {{ $user->prenom }}
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.updatePositions', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="position" class="form-label">Sélectionner la position</label>
                            <select class="form-control @error('position') is-invalid @enderror" id="position" name="position">
                                <option value="">Aucune position</option>
                                @foreach($positions as $position)
                                    <option value="{{ $position->id }}" 
                                        {{ in_array($position->id, $userPositions) ? 'selected' : '' }}>
                                        {{ $position->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Chaque utilisateur ne peut être affecté qu'à une seule position.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_debut_aff" class="form-label">Date de début <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_debut_aff') is-invalid @enderror" 
                                           id="date_debut_aff" name="date_debut_aff" 
                                           value="{{ old('date_debut_aff', $dateDebut ?? date('Y-m-d')) }}" required>
                                    @error('date_debut_aff')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Date à partir de laquelle l'utilisateur occupe cette position.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_fin_aff" class="form-label">Date de fin</label>
                                    <input type="date" class="form-control @error('date_fin_aff') is-invalid @enderror" 
                                           id="date_fin_aff" name="date_fin_aff" 
                                           value="{{ old('date_fin_aff', $dateFin) }}">
                                    @error('date_fin_aff')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Date de fin d'affectation.</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à jour la position
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour
                            </a>
                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Voir l'utilisateur
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dateDebutInput = document.getElementById('date_debut_aff');
    const dateFinInput = document.getElementById('date_fin_aff');
    
    // Validation côté client pour la date de fin
    dateDebutInput.addEventListener('change', function() {
        if (dateFinInput.value && dateFinInput.value < this.value) {
            dateFinInput.setCustomValidity('La date de fin doit être postérieure ou égale à la date de début');
        } else {
            dateFinInput.setCustomValidity('');
        }
    });
    
    dateFinInput.addEventListener('change', function() {
        if (this.value && dateDebutInput.value && this.value < dateDebutInput.value) {
            this.setCustomValidity('La date de fin doit être postérieure ou égale à la date de début');
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endpush 