@extends('layouts.app')
@section('title', 'Détails de la position')
@section('contenu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-tie"></i> Détails de la position
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="card-title">{{ $position->nom }}</h5>
                            <p class="card-text">
                                <strong>Date de début :</strong> 
                                @if($position->date_debut_creat && $position->date_debut_creat instanceof \Carbon\Carbon)
                                    {{ $position->date_debut_creat->format('d/m/Y') }}
                                @else
                                    Non définie
                                @endif
                            </p>
                            <p class="card-text">
                                <strong>Date de fin :</strong> 
                                @if($position->date_fin_creat && $position->date_fin_creat instanceof \Carbon\Carbon)
                                    {{ $position->date_fin_creat->format('d/m/Y') }}
                                @else
                                    Non définie
                                @endif
                            </p>
                            <p class="card-text">
                                <strong>Créé le :</strong> 
                                @if($position->created_at && $position->created_at instanceof \Carbon\Carbon)
                                    {{ $position->created_at->format('d/m/Y H:i') }}
                                @else
                                    Non disponible
                                @endif
                            </p>
                            <p class="card-text">
                                <strong>Modifié le :</strong> 
                                @if($position->updated_at && $position->updated_at instanceof \Carbon\Carbon)
                                    {{ $position->updated_at->format('d/m/Y H:i') }}
                                @else
                                    Non disponible
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Agents assignés</h6>
                            @if($position->agentPositions && $position->agentPositions->count() > 0)
                                <div class="list-group">
                                    @foreach($position->agentPositions as $agentPosition)
                                        @if($agentPosition->user)
                                            <div class="list-group-item">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $agentPosition->user->nom }} {{ $agentPosition->user->prenom }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $agentPosition->user->email }}</small>
                                                    </div>
                                                    <span class="badge bg-info">{{ $agentPosition->user->role }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Aucun agent assigné à cette position</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('positions.edit', $position->id) }}" class="btn btn-warning">
        <i class="fas fa-edit"></i> Modifier
    </a>
    <a href="{{ route('positions.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour à la liste
    </a>
    <form action="{{ route('positions.destroy', $position->id) }}" method="POST" class="d-inline" 
          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette position ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash"></i> Supprimer
        </button>
    </form>
</div>
@endsection 