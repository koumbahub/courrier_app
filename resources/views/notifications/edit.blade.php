@extends('layouts.app')
@section('title', 'Modifier la notification')
@section('contenu')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Modifier la notification</h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Modifier la notification #{{ $notification->id }}</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('notifications.update', $notification->id) }}" method="POST">
                @csrf
                @method('PUT')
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
                    <textarea class="form-control" id="message" name="message" rows="3" required>{{ old('message', $notification->message) }}</textarea>
                </div>
                
                <div class="form-group">
                    <label for="type">Type</label>
                    <select class="form-control" id="type" name="type" required>
                        <option value="">Sélectionner un type</option>
                        <option value="info" {{ old('type', $notification->type) == 'info' ? 'selected' : '' }}>Information</option>
                        <option value="warning" {{ old('type', $notification->type) == 'warning' ? 'selected' : '' }}>Avertissement</option>
                        <option value="error" {{ old('type', $notification->type) == 'error' ? 'selected' : '' }}>Erreur</option>
                        <option value="success" {{ old('type', $notification->type) == 'success' ? 'selected' : '' }}>Succès</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="courrier_id">Courrier (optionnel)</label>
                    <select class="form-control" id="courrier_id" name="courrier_id">
                        <option value="">Aucun courrier</option>
                        @foreach($courriers as $courrier)
                            <option value="{{ $courrier->id }}" {{ old('courrier_id', $notification->courrier_id) == $courrier->id ? 'selected' : '' }}>
                                {{ $courrier->numero }} - {{ $courrier->objet }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="read_at">Marquer comme lu</label>
                    <select class="form-control" id="read_at" name="read_at">
                        <option value="">Non lu</option>
                        <option value="{{ now() }}" {{ $notification->read_at ? 'selected' : '' }}>Lu maintenant</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('notifications.show', $notification->id) }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection 