@extends('layouts.app')
@section('title', 'Modifier une position')
@section('contenu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-edit"></i> Modifier la position
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('positions.update', $position->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom" class="form-label">Nom de la position <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                           id="nom" name="nom" value="{{ old('nom', $position->nom) }}" required>
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_debut_creat" class="form-label">Date de début <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_debut_creat') is-invalid @enderror" 
                                           id="date_debut_creat" name="date_debut_creat" 
                                           value="{{ old('date_debut_creat', $position->date_debut_creat ? $position->date_debut_creat->format('Y-m-d') : '') }}" required>
                                    @error('date_debut_creat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_fin_creat" class="form-label">Date de fin</label>
                                    <input type="date" class="form-control @error('date_fin_creat') is-invalid @enderror" 
                                           id="date_fin_creat" name="date_fin_creat" 
                                           value="{{ old('date_fin_creat', $position->date_fin_creat ? $position->date_fin_creat->format('Y-m-d') : '') }}">
                                    @error('date_fin_creat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>



                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                            <a href="{{ route('positions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                            <a href="{{ route('positions.show', $position->id) }}" class="btn btn-info">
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
    // Validation côté client pour les dates
    const dateDebut = document.getElementById('date_debut_creat');
    const dateFin = document.getElementById('date_fin_creat');
    
    dateFin.addEventListener('change', function() {
        if (dateDebut.value && dateFin.value) {
            if (new Date(dateFin.value) <= new Date(dateDebut.value)) {
                alert('La date de fin doit être postérieure à la date de début.');
                dateFin.value = '';
            }
        }
    });
    
    dateDebut.addEventListener('change', function() {
        if (dateFin.value && dateDebut.value) {
            if (new Date(dateFin.value) <= new Date(dateDebut.value)) {
                alert('La date de fin doit être postérieure à la date de début.');
                dateFin.value = '';
            }
        }
    });


});
</script>
@endpush 