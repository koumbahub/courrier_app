@extends('layouts.app')
@section('title', 'Nouvelle notification')
@section('contenu')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Nouvelle notification</h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Créer une notification</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('notifications.store') }}" method="POST">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="3" required>{{ old('message') }}</textarea>
                </div>
                
                <div class="form-group">
                    <label for="type">Type</label>
                    <select class="form-control" id="type" name="type" required>
                        <option value="">Sélectionner un type</option>
                        <option value="info" {{ old('type') == 'info' ? 'selected' : '' }}>Information</option>
                        <option value="warning" {{ old('type') == 'warning' ? 'selected' : '' }}>Avertissement</option>
                        <option value="error" {{ old('type') == 'error' ? 'selected' : '' }}>Erreur</option>
                        <option value="success" {{ old('type') == 'success' ? 'selected' : '' }}>Succès</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="courrier_id">Courrier (optionnel)</label>
                    <select class="form-control" id="courrier_id" name="courrier_id">
                        <option value="">Aucun courrier</option>
                        @foreach($courriers as $courrier)
                            <option value="{{ $courrier->id }}" {{ old('courrier_id') == $courrier->id ? 'selected' : '' }}>
                                {{ $courrier->numero }} - {{ $courrier->objet }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Créer</button>
                <a href="{{ route('notifications.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection 