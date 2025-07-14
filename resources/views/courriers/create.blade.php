@extends('layouts.app')
@section('title', 'Nouveau courrier')
@section('contenu')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1><i class="fas fa-plus"></i> Nouveau courrier</h1>
        </div>
        <div class="col-md-6 text-end">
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
                        <i class="fas fa-plus"></i> Créer un nouveau courrier
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle"></i> Erreurs de validation :</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('courriers.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
                        @csrf
                        




                        
                        <div class="row">

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="origine" class="form-label">
                                        Origine <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control @error('origine') is-invalid @enderror" id="origine" name="origine" 
                                            rows="3" required maxlength="500" placeholder="Origine du courrier ">{{ old('origine') }}</textarea>
                                    <div class="form-text">Maximum 500 caractères</div>
                                    @error('origine')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="objet" class="form-label">
                                        Objet <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control @error('objet') is-invalid @enderror" id="objet" name="objet" 
                                            rows="3" required maxlength="500" placeholder="Décrivez brièvement l'objet du courrier">{{ old('objet') }}</textarea>
                                    <div class="form-text">Maximum 500 caractères</div>
                                    @error('objet')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            
                        </div>








                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="reference" class="form-label">
                                        Référence <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('reference') is-invalid @enderror" 
                                           id="reference" name="reference" value="{{ old('reference') }}" 
                                           required maxlength="50" placeholder="">
                                    <div class="form-text"></div>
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
                                        <option value="arrive" {{ old('type') == 'arrive' ? 'selected' : '' }}>Arrivée</option>
                                        <option value="depart" {{ old('type') == 'depart' ? 'selected' : '' }}>Départ</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>                    
                        



                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="statut" class="form-label">
                                        Statut <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select @error('statut') is-invalid @enderror" id="statut" name="statut" required>
                                        <option value="">Sélectionner un statut...</option>
                                        <option value="arrive" {{ old('statut') == 'arrive' ? 'selected' : '' }}>Arrivée</option>
                                        <option value="impute_division" {{ old('statut') == 'impute_division' ? 'selected' : '' }}>Imputé division</option>
                                        <option value="decharge_secretaire" {{ old('statut') == 'decharge_secretaire' ? 'selected' : '' }}>Déchargé secrétaire</option>
                                        <option value="impute_agent" {{ old('statut') == 'impute_agent' ? 'selected' : '' }}>Imputé agent</option>
                                        <option value="en_cours" {{ old('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                        <option value="traite" {{ old('statut') == 'traite' ? 'selected' : '' }}>Traité</option>
                                        <option value="archive" {{ old('statut') == 'archive' ? 'selected' : '' }}>Archivé</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fichier_pdf" class="form-label">Fichier PDF</label>
                                    <input type="file" class="form-control @error('fichier_pdf') is-invalid @enderror" id="fichier_pdf" name="fichier_pdf" accept=".pdf">
                                    @error('fichier_pdf')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section Délais Réglementaires -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-clock"></i> Délais Réglementaires
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="date_limite" class="form-label">Date Limite Traitement</label>
                                            <input type="date" class="form-control @error('date_limite') is-invalid @enderror" id="date_limite" name="date_limite" value="{{ old('date_limite') }}">
                                            @error('date_limite')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="delai_reglementaire_jours" class="form-label">Délai en Jours</label>
                                            <input type="number" class="form-control @error('delai_reglementaire_jours') is-invalid @enderror" id="delai_reglementaire_jours" name="delai_reglementaire_jours" value="{{ old('delai_reglementaire_jours') }}" min="1">
                                            @error('delai_reglementaire_jours')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="motif_delai" class="form-label">Motif du Délai</label>
                                            <textarea class="form-control @error('motif_delai') is-invalid @enderror" id="motif_delai" name="motif_delai" rows="2">{{ old('motif_delai') }}</textarea>
                                            @error('motif_delai')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="date_reception" class="form-label">Date de réception</label>
                            <input type="datetime-local" class="form-control @error('date_reception') is-invalid @enderror" 
                                   id="date_reception" name="date_reception" 
                                   value="{{ old('date_reception', now()->format('Y-m-d\TH:i')) }}">
                            @error('date_reception')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="agent_id" class="form-label">Agent assigné</label>
                                    <select class="form-select @error('agent_id') is-invalid @enderror" id="agent_id" name="agent_id">
                                        <option value="">Sélectionner un agent...</option>
                                        @foreach($agents as $agent)
                                            <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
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
                                            <option value="{{ $service->id }}" {{ old('id_service') == $service->id ? 'selected' : '' }}>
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
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" 
                                      rows="4" maxlength="1000" placeholder="Description détaillée du courrier (optionnel)">{{ old('description') }}</textarea>
                            <div class="form-text">Maximum 1000 caractères</div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Créer le courrier
                            </button>
                            <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar avec aide -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-question-circle"></i> Aide
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6>Types de courriers :</h6>
                        <ul class="mb-0">
                            <li><strong>Arrivée :</strong> Courrier reçu par la DPB</li>
                            <li><strong>Départ :</strong> Courrier envoyé par la DPB</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-warning">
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

                    <div class="alert alert-success">
                        <h6>Conseils :</h6>
                        <ul class="mb-0">
                            <li>Utilisez une référence unique et descriptive</li>
                            <li>Décrivez clairement l'objet du courrier</li>
                            <li>Assignez un agent si nécessaire</li>
                            <li>Joignez le PDF si disponible</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Prévisualisation -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-eye"></i> Prévisualisation
                    </h5>
                </div>
                <div class="card-body">
                    <div id="preview">
                        <p class="text-muted">Remplissez le formulaire pour voir la prévisualisation</p>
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
    const form = document.getElementById('createForm');
    const reference = document.getElementById('reference');
    const objet = document.getElementById('objet');
    const description = document.getElementById('description');

    // Validation de la référence
    reference.addEventListener('input', function() {
        if (this.value.length > 50) {
            this.value = this.value.substring(0, 50);
        }
        updatePreview();
    });

    // Validation de l'objet
    objet.addEventListener('input', function() {
        if (this.value.length > 500) {
            this.value = this.value.substring(0, 500);
        }
        updatePreview();
    });

    // Validation de la description
    description.addEventListener('input', function() {
        if (this.value.length > 1000) {
            this.value = this.value.substring(0, 1000);
        }
        updatePreview();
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
        const requiredFields = ['reference', 'objet', 'type', 'statut'];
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

    // Mise à jour de la prévisualisation
    function updatePreview() {
        const preview = document.getElementById('preview');
        const ref = reference.value || 'Non définie';
        const obj = objet.value || 'Non défini';
        const type = document.getElementById('type').value || 'Non défini';
        const statut = document.getElementById('statut').value || 'Non défini';
        
        preview.innerHTML = `
            <div class="border rounded p-3">
                <h6>Référence : <strong>${ref}</strong></h6>
                <h6>Objet : <strong>${obj}</strong></h6>
                <h6>Type : <strong>${type}</strong></h6>
                <h6>Statut : <strong>${statut}</strong></h6>
            </div>
        `;
    }

    // Écouter les changements pour la prévisualisation
    document.getElementById('type').addEventListener('change', updatePreview);
    document.getElementById('statut').addEventListener('change', updatePreview);
});

// Effacer le fichier sélectionné
function clearFile() {
    document.getElementById('fichier_pdf').value = '';
}
</script>
@endpush 