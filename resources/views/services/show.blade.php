@extends('layouts.app')
@section('title', 'Détails du service')
@section('contenu')
<h1>Détails du service</h1>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $service->nom }}</h5>
        <p class="card-text">
            <strong>Description :</strong> {{ $service->description ?? 'Aucune description' }}
        </p>
        <p class="card-text">
            <strong>Date de début :</strong> 
            @if($service->date_debut_creat && $service->date_debut_creat instanceof \Carbon\Carbon)
                {{ $service->date_debut_creat->format('d/m/Y') }}
            @else
                Non définie
            @endif
        </p>
        <p class="card-text">
            <strong>Date de fin :</strong> 
            @if($service->date_fin_creat && $service->date_fin_creat instanceof \Carbon\Carbon)
                {{ $service->date_fin_creat->format('d/m/Y') }}
            @else
                Non définie
            @endif
        </p>
        <p class="card-text">
            <strong>Créé le :</strong> 
            @if($service->created_at && $service->created_at instanceof \Carbon\Carbon)
                {{ $service->created_at->format('d/m/Y H:i') }}
            @else
                Non disponible
            @endif
        </p>
        <p class="card-text">
            <strong>Modifié le :</strong> 
            @if($service->updated_at && $service->updated_at instanceof \Carbon\Carbon)
                {{ $service->updated_at->format('d/m/Y H:i') }}
            @else
                Non disponible
            @endif
        </p>
    </div>
</div>
<div class="mt-3">
    <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">Modifier</a>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">Retour à la liste</a>
</div>
@endsection 