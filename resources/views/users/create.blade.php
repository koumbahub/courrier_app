@extends('layouts.app')
@section('title', 'Nouvel utilisateur')
@section('contenu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-plus"></i> Nouvel utilisateur
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom') }}" required>
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom" name="prenom" value="{{ old('prenom') }}" required>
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
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="roles" class="form-label">Rôles</label>
                                    <select class="form-control @error('roles') is-invalid @enderror" id="roles" name="roles[]" multiple>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" {{ in_array($role->id, old('roles', [])) ? 'selected' : '' }}>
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
                        <div class="row" id="agent-fields" style="display: {{ old('role', 'agent') == 'agent' ? 'flex' : 'none' }};">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_service" class="form-label">Service</label>
                                    <select class="form-control @error('id_service') is-invalid @enderror" id="id_service" name="id_service">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_position" class="form-label">Position</label>
                                    <select class="form-control @error('id_position') is-invalid @enderror" id="id_position" name="id_position">
                                        <option value="">Sélectionner une position</option>
                                        @foreach($positions as $position)
                                            <option value="{{ $position->id }}" {{ old('id_position') == $position->id ? 'selected' : '' }}>{{ $position->nom }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row" id="affectation-fields" style="display: {{ old('role', 'agent') == 'agent' ? 'flex' : 'none' }};">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_debut_aff" class="form-label">Date de début d'affectation <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_debut_aff') is-invalid @enderror" 
                                           id="date_debut_aff" name="date_debut_aff" 
                                           value="{{ old('date_debut_aff', date('Y-m-d')) }}" required>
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
                                           value="{{ old('date_fin_aff') }}">
                                    @error('date_fin_aff')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Date de fin d'affectation.</small>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation" class="form-label">Confirmation du mot de passe <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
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
    // Affichage dynamique des champs agent
    const roleSelect = document.getElementById('role');
    const agentFields = document.getElementById('agent-fields');
    const affectationFields = document.getElementById('affectation-fields');
    function toggleAgentFields() {
        if (roleSelect.value === 'agent') {
            agentFields.style.display = 'flex';
            affectationFields.style.display = 'flex';
            // Rendre seulement la date de début obligatoire si agent
            document.getElementById('date_debut_aff').setAttribute('required', 'required');
        } else {
            agentFields.style.display = 'none';
            affectationFields.style.display = 'none';
            document.getElementById('date_debut_aff').removeAttribute('required');
        }
    }
    roleSelect.addEventListener('change', toggleAgentFields);
    toggleAgentFields();

    // Validation côté client
    const form = document.querySelector('form');
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    form.addEventListener('submit', function(e) {
        if (password.value !== passwordConfirmation.value) {
            e.preventDefault();
            alert('La confirmation du mot de passe ne correspond pas.');
            return false;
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
});
</script>
@endpush 