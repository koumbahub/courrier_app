@extends('layouts.app')
@section('title', 'Modifier le courrier')
@section('contenu')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1><i class="fas fa-edit"></i> Modifier le courrier</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('courriers.show', $courrier) }}" class="btn btn-info">
                <i class="fas fa-eye"></i> Voir
            </a>
            <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Informations du courrier
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('courriers.update', $courrier) }}" method="POST" enctype="multipart/form-data" id="editForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="reference" class="form-label">
                                        Référence <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                                           id="reference" name="reference" value="{{ old('reference', $courrier->reference) }}" 
                                           required maxlength="50">
                                    @error('reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">
                                        Type <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Sélectionner un type...</option>
                                        <option value="arrive" {{ old('type', $courrier->type) == 'arrive' ? 'selected' : '' }}>Arrivée</option>
                                        <option value="depart" {{ old('type', $courrier->type) == 'depart' ? 'selected' : '' }}>Départ</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="objet" class="form-label">
                                Objet <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('objet') is-invalid @enderror" id="objet" name="objet" 
                                      rows="3" required maxlength="500">{{ old('objet', $courrier->objet) }}</textarea>
                            <div class="form-text">Maximum 500 caractères</div>
                            @error('objet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="origine" class="form-label">
                                Origine <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('origine') is-invalid @enderror" id="origine" name="origine" 
                                    rows="3" required maxlength="500">{{ old('origine', $courrier->origine) }}</textarea>
                            <div class="form-text">Maximum 500 caractères</div>
                            @error('origine')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="statut" class="form-label">
                                        Statut <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('statut') is-invalid @enderror" id="statut" name="statut" required>
                                        <option value="">Sélectionner un statut...</option>
                                        <option value="arrive" {{ old('statut', $courrier->statut) == 'arrivée' ? 'selected' : '' }}>Arrivée</option>
                                        <option value="impute_division" {{ old('statut', $courrier->statut) == 'impute_division' ? 'selected' : '' }}>Imputé division</option>
                                        <option value="decharge_secretaire" {{ old('statut', $courrier->statut) == 'decharge_secretaire' ? 'selected' : '' }}>Déchargé secrétaire</option>
                                        <option value="impute_agent" {{ old('statut', $courrier->statut) == 'impute_agent' ? 'selected' : '' }}>Imputé agent</option>
                                        <option value="en_cours" {{ old('statut', $courrier->statut) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                        <option value="traite" {{ old('statut', $courrier->statut) == 'traite' ? 'selected' : '' }}>Traité</option>
                                        <option value="archive" {{ old('statut', $courrier->statut) == 'archive' ? 'selected' : '' }}>Archivé</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_reception" class="form-label">Date de réception</label>
                                    <input type="datetime-local" class="form-control @error('date_reception') is-invalid @enderror" 
                                           id="date_reception" name="date_reception" 
                                           value="{{ old('date_reception', $courrier->date_reception ? \Carbon\Carbon::parse($courrier->date_reception)->format('Y-m-d\TH:i') : '') }}">
                                    @error('date_reception')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="agent_id" class="form-label">Agent assigné</label>
                                    <select class="form-select @error('agent_id') is-invalid @enderror" id="agent_id" name="agent_id">
                                        <option value="">Sélectionner un agent...</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ old('agent_id', $courrier->agent_id) == $agent->id ? 'selected' : '' }}>
                                                {{ $agent->nom }} {{ $agent->prenom }} - {{ $agent->service->nom ?? 'Sans service' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="id_service" class="form-label">Service</label>
                                    <select class="form-select @error('id_service') is-invalid @enderror" id="id_service" name="id_service">
                                        <option value="">Sélectionner un service...</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ old('id_service', $courrier->id_service) == $service->id ? 'selected' : '' }}>
                                                {{ $service->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_service')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="fichier_pdf" class="form-label">Pièce jointe (PDF)</label>
                            @if($courrier->fichier_pdf)
                                <div class="mb-2">
                                    <a href="{{ asset('storage/'.$courrier->fichier_pdf) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-file-pdf"></i> Voir le PDF actuel
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeCurrentFile()">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('fichier_pdf') is-invalid @enderror" 
                                   id="fichier_pdf" name="fichier_pdf" accept="application/pdf">
                            <div class="form-text">Format accepté : PDF uniquement, taille max : 10MB</div>
                            @error('fichier_pdf')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <input type="hidden" id="remove_file" name="remove_file" value="0">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" 
                                      rows="4" maxlength="1000">{{ old('description', $courrier->description) }}</textarea>
                            <div class="form-text">Maximum 1000 caractères</div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                            <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar avec informations -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle"></i> Informations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Créé le</label>
                        <p class="form-control-plaintext">
                            {{ \Carbon\Carbon::parse($courrier->created_at)->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Modifié le</label>
                        <p class="form-control-plaintext">
                            {{ \Carbon\Carbon::parse($courrier->updated_at)->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Créé par</label>
                        <p class="form-control-plaintext">
                            {{ $courrier->creator->nom ?? 'Système' }} {{ $courrier->creator->prenom ?? '' }}
                        </p>
                    </div>
                    @if($courrier->agent)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Agent actuel</label>
                        <p class="form-control-plaintext">
                            {{ $courrier->agent->nom }} {{ $courrier->agent->prenom }}
                            <br><small class="text-muted">{{ $courrier->agent->email }}</small>
                        </p>
                    </div>
                    @endif
                    @if($courrier->service)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Service actuel</label>
                        <p class="form-control-plaintext">{{ $courrier->service->nom }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Aide -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-question-circle"></i> Aide
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6>Statuts possibles :</h6>
                        <ul class="mb-0">
                            <li><strong>Arrivée :</strong> Courrier reçu</li>
                            <li><strong>Imputé division :</strong> Assigné à une division</li>
                            <li><strong>Déchargé secrétaire :</strong> Traité par le secrétariat</li>
                            <li><strong>Imputé agent :</strong> Assigné à un agent</li>
                            <li><strong>En cours :</strong> En cours de traitement</li>
                            <li><strong>Traité :</strong> Traitement terminé</li>
                            <li><strong>Archivé :</strong> Courrier archivé</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validation en temps réel
    const form = document.getElementById('editForm');
    const reference = document.getElementById('reference');
    const objet = document.getElementById('objet');
    const origine = document.getElementById('origine');
    const description = document.getElementById('description');

    // Validation de la référence
    reference.addEventListener('input', function() {
        if (this.value.length > 50) {
            this.value = this.value.substring(0, 50);
        }
    });

    // Validation de l'objet
    objet.addEventListener('input', function() {
        if (this.value.length > 500) {
            this.value = this.value.substring(0, 500);
        }
    });

    // Validation de l'origine
    origine.addEventListener('input', function() {
        if (this.value.length > 500) {
            this.value = this.value.substring(0, 500);
        }
    });

    // Validation de la description
    description.addEventListener('input', function() {
        if (this.value.length > 1000) {
            this.value = this.value.substring(0, 1000);
        }
    });

    // Validation du fichier
    const fichierPdf = document.getElementById('fichier_pdf');
    fichierPdf.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            // Vérifier le type
            if (file.type !== 'application/pdf') {
                alert('Veuillez sélectionner un fichier PDF.');
                this.value = '';
                return;
            }
            
            // Vérifier la taille (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Le fichier est trop volumineux. Taille maximum : 10MB.');
                this.value = '';
                return;
            }
        }
    });

    // Soumission du formulaire
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validation des champs requis
        const requiredFields = ['reference', 'objet', 'origine', 'type', 'statut'];
        requiredFields.forEach(field => {
            const element = document.getElementById(field);
            if (!element.value.trim()) {
                element.classList.add('is-invalid');
                isValid = false;
            } else {
                element.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires.');
        }
    });
});

// Supprimer le fichier actuel
function removeCurrentFile() {
    if (confirm('Voulez-vous supprimer le fichier PDF actuel ?')) {
        document.getElementById('remove_file').value = '1';
        document.getElementById('fichier_pdf').value = '';
        // Masquer le bouton de suppression
        event.target.parentElement.style.display = 'none';
    }
}
</script>
@endpush 