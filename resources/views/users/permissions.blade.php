@extends('layouts.app')
@section('title', 'Permissions de l\'utilisateur')
@section('contenu')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1><i class="fas fa-user-shield"></i> Permissions de {{ $user->nom }} {{ $user->prenom }}</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('users.show', $user) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au profil
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informations de l'utilisateur -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user"></i> Informations utilisateur
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="fw-bold">Nom complet :</label>
                        <p>{{ $user->nom }} {{ $user->prenom }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Email :</label>
                        <p>{{ $user->email }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Service :</label>
                        <p>{{ $user->service->nom ?? 'Aucun service' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Rôles :</label>
                        <div>
                            @foreach($user->roles as $role)
                                <span class="badge bg-primary me-1">{{ $role->nom }}</span>
                            @endforeach
                            @if($user->roles->isEmpty())
                                <span class="text-muted">Aucun rôle</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Positions actives -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-tie"></i> Positions actives et permissions
                    </h5>
                </div>
                <div class="card-body">
                    @if($activePositions->count() > 0)
                        @foreach($activePositions as $position)
                            <div class="position-card mb-4 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-user-tie text-primary"></i>
                                            {{ $position->nom }}
                                        </h6>
                                        <small class="text-muted">
                                            Position active depuis {{ $position->pivot->date_debut_aff }}
                                            @if($position->pivot->date_fin_aff)
                                                jusqu'au {{ $position->pivot->date_fin_aff }}
                                            @endif
                                        </small>
                                    </div>
                                    <span class="badge bg-success">{{ $position->permissions->count() }} permissions</span>
                                </div>

                                @if($position->permissions->count() > 0)
                                    <div class="permissions-list">
                                        <h6 class="text-muted mb-2">Permissions :</h6>
                                        <div class="row">
                                            @foreach($position->permissions as $permission)
                                                <div class="col-md-6 col-lg-4 mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-check-circle text-success me-2"></i>
                                                        <span class="small">{{ $permission->nom }}</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="text-muted">
                                        <i class="fas fa-info-circle"></i>
                                        Aucune permission attribuée à cette position
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-user-slash fa-3x mb-3"></i>
                            <h5>Aucune position active</h5>
                            <p>Cet utilisateur n'a actuellement aucune position active.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Résumé des permissions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list-check"></i> Résumé des permissions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Permissions via les rôles :</h6>
                            @php
                                $rolePermissions = collect();
                                foreach($user->roles as $role) {
                                    $rolePermissions = $rolePermissions->merge($role->permissions);
                                }
                                $rolePermissions = $rolePermissions->unique('id');
                            @endphp
                            
                            @if($rolePermissions->count() > 0)
                                <div class="row">
                                    @foreach($rolePermissions as $permission)
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-shield-alt text-primary me-2"></i>
                                                <span class="small">{{ $permission->nom }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Aucune permission via les rôles</p>
                            @endif
                        </div>
                        
                        <div class="col-md-6">
                            <h6>Permissions via les positions :</h6>
                            @php
                                $positionPermissions = collect();
                                foreach($activePositions as $position) {
                                    $positionPermissions = $positionPermissions->merge($position->permissions);
                                }
                                $positionPermissions = $positionPermissions->unique('id');
                            @endphp
                            
                            @if($positionPermissions->count() > 0)
                                <div class="row">
                                    @foreach($positionPermissions as $permission)
                                        <div class="col-md-6 mb-2">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-tie text-success me-2"></i>
                                                <span class="small">{{ $permission->nom }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Aucune permission via les positions</p>
                            @endif
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-12">
                            <h6>Permissions totales (rôles + positions) :</h6>
                            @php
                                $allPermissions = $rolePermissions->merge($positionPermissions)->unique('id');
                            @endphp
                            
                            @if($allPermissions->count() > 0)
                                <div class="row">
                                    @foreach($allPermissions as $permission)
                                        <div class="col-md-4 col-lg-3 mb-2">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-key text-info me-2"></i>
                                                <span class="small">{{ $permission->nom }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-info">Total : {{ $allPermissions->count() }} permissions</span>
                                </div>
                            @else
                                <p class="text-muted">Aucune permission totale</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.position-card {
    background-color: #f8f9fa;
    border-left: 4px solid #007bff !important;
}

.permissions-list {
    background-color: white;
    padding: 15px;
    border-radius: 5px;
    border: 1px solid #dee2e6;
}

.badge {
    font-size: 0.75rem;
}
</style>
@endpush
@endsection 