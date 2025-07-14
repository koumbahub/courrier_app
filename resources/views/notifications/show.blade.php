@extends('layouts.app')
@section('title', 'Détails de la notification')
@section('contenu')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Détails de la notification</h1>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Notification #{{ $notification->id }}</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Informations générales</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>ID:</strong></td>
                            <td>{{ $notification->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Message:</strong></td>
                            <td>{{ $notification->message }}</td>
                        </tr>
                        <tr>
                            <td><strong>Type:</strong></td>
                            <td>
                                <span class="badge badge-{{ $notification->type == 'info' ? 'info' : ($notification->type == 'warning' ? 'warning' : ($notification->type == 'error' ? 'danger' : 'success')) }}">
                                    {{ ucfirst($notification->type) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Lu le:</strong></td>
                            <td>{{ $notification->read_at ? $notification->read_at->format('d/m/Y H:i') : 'Non lu' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Créé le:</strong></td>
                            <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                
                @if($notification->courrier)
                <div class="col-md-6">
                    <h5>Courrier associé</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Numéro:</strong></td>
                            <td>{{ $notification->courrier->numero }}</td>
                        </tr>
                        <tr>
                            <td><strong>Objet:</strong></td>
                            <td>{{ $notification->courrier->objet }}</td>
                        </tr>
                        <tr>
                            <td><strong>Date:</strong></td>
                            <td>{{ $notification->courrier->date_reception }}</td>
                        </tr>
                    </table>
                </div>
                @endif
            </div>
            
            <div class="mt-4">
                <a href="{{ route('notifications.edit', $notification->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <a href="{{ route('notifications.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 