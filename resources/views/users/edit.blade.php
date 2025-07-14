@extends('layouts.app')
@section('title', 'Modifier un utilisateur')
@section('contenu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-edit"></i> Modifier l'utilisateur
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                           id="nom" name="nom" value="{{ old('nom', $user->nom) }}" required>
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                                           id="prenom" name="prenom" value="{{ old('prenom', $user->prenom) }}" required>
                                    @error('prenom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_service" class="form-label">Service</label>
                                    <select class="form-control @error('id_service') is-invalid @enderror" 
                                            id="id_service" name="id_service">
                                        <option value="">Sélectionner un service</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->nom }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_service')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_position" class="form-label">Position</label>
                                    <select class="form-control @error('id_position') is-invalid @enderror" 
                                            id="id_position" name="id_position">
                                        <option value="">Sélectionner une position</option>
                                        @foreach($positions as $position)
                                            <option value="{{ $position->id }}" 
                                                {{ old('id_position', $user->id_position) == $position->id ? 'selected' : '' }}>
                                                {{ $position->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="roles" class="form-label">Rôles</label>
                                    <select class="form-control @error('roles') is-invalid @enderror" id="roles" name="roles[]" multiple>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" 
                                                {{ in_array($role->id, old('roles', $userRoles)) ? 'selected' : '' }}>
                                                {{ $role->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('roles')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Maintenez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs rôles.</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_debut_aff" class="form-label">Date de début d'affectation <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_debut_aff') is-invalid @enderror" 
                                           id="date_debut_aff" name="date_debut_aff" 
                                           value="{{ old('date_debut_aff', $user->agentPositions->first() ? $user->agentPositions->first()->date_debut_aff : date('Y-m-d')) }}" required>
                                    @error('date_debut_aff')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Date à partir de laquelle l'utilisateur occupe cette position.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_fin_aff" class="form-label">Date de fin d'affectation</label>
                                    <input type="date" class="form-control @error('date_fin_aff') is-invalid @enderror" 
                                           id="date_fin_aff" name="date_fin_aff" 
                                           value="{{ old('date_fin_aff', $user->agentPositions->first() ? $user->agentPositions->first()->date_fin_aff : '') }}">
                                    @error('date_fin_aff')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Date de fin d'affectation (optionnel).</small>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password" class="form-label">Nouveau mot de passe</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">Confirmation du mot de passe</label>
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                           id="password_confirmation" name="password_confirmation">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Voir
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
    // Validation côté client
    const form = document.querySelector('form');
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    
    form.addEventListener('submit', function(e) {
        if (password.value || passwordConfirmation.value) {
            if (password.value !== passwordConfirmation.value) {
                e.preventDefault();
                alert('La confirmation du mot de passe ne correspond pas.');
                return false;
            }
        }
        
        // Validation des dates d'affectation
        const dateDebut = document.getElementById('date_debut_aff');
        const dateFin = document.getElementById('date_fin_aff');
        
        if (dateFin.value && dateDebut.value && dateFin.value < dateDebut.value) {
            e.preventDefault();
            alert('La date de fin doit être postérieure ou égale à la date de début.');
            return false;
        }
    });
    
    // Validation côté client pour les dates
    const dateDebut = document.getElementById('date_debut_aff');
    const dateFin = document.getElementById('date_fin_aff');
    
    dateDebut.addEventListener('change', function() {
        if (dateFin.value && dateFin.value < this.value) {
            dateFin.setCustomValidity('La date de fin doit être postérieure ou égale à la date de début');
        } else {
            dateFin.setCustomValidity('');
        }
    });
    
    dateFin.addEventListener('change', function() {
        if (this.value && dateDebut.value && this.value < dateDebut.value) {
            this.setCustomValidity('La date de fin doit être postérieure ou égale à la date de début');
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Amélioration de l'interface des rôles multiples
    const rolesSelect = document.getElementById('roles');
    if (rolesSelect) {
        // Ajouter des styles pour une meilleure UX
        rolesSelect.style.minHeight = '120px';
    }
});
</script>
@endpush 