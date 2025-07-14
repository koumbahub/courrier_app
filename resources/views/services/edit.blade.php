@extends('layouts.app')
@section('title', 'Modifier le service')
@section('contenu')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Modifier le service</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Édition du service</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="form-group">
                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom" value="{{ old('nom', $service->nom) }}" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="date_debut_creat" class="form-label">Date début <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('date_debut_creat') is-invalid @enderror" id="date_debut_creat" name="date_debut_creat" value="{{ old('date_debut_creat', \Carbon\Carbon::parse($service->date_debut_creat)->format('Y-m-d')) }}" required>
                    @error('date_debut_creat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="date_fin_creat" class="form-label">Date fin</label>
                    <input type="date" class="form-control @error('date_fin_creat') is-invalid @enderror" id="date_fin_creat" name="date_fin_creat" value="{{ old('date_fin_creat', $service->date_fin_creat ? \Carbon\Carbon::parse($service->date_fin_creat)->format('Y-m-d') : '') }}">
                    @error('date_fin_creat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 