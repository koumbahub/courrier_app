@extends('layouts.app')

@section('title', 'Test des permissions')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Test des permissions - Debug</h4>
                </div>
                <div class="card-body">
                    <h5>Informations de debug :</h5>
                    
                    @if(isset($positions))
                        <p><strong>Positions trouvées :</strong> {{ $positions->count() }}</p>
                        <ul>
                            @foreach($positions as $position)
                                <li>{{ $position->id }} - {{ $position->nom }} ({{ $position->permissions->count() }} permissions)</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-danger">Aucune position trouvée</p>
                    @endif
                    
                    @if(isset($permissions))
                        <p><strong>Permissions trouvées :</strong> {{ $permissions->count() }}</p>
                        <ul>
                            @foreach($permissions as $permission)
                                <li>{{ $permission->id }} - {{ $permission->nom }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-danger">Aucune permission trouvée</p>
                    @endif
                    
                    <hr>
                    
                    <h5>Test des routes :</h5>
                    <ul>
                        <li><a href="{{ route('positions.permissions.index') }}">Gestion générale des permissions</a></li>
                        <li><a href="{{ route('test.permissions') }}">Test route simple</a></li>
                    </ul>
                    
                    <hr>
                    
                    <h5>Test des modèles :</h5>
                    <p>Test de récupération des positions :</p>
                    @php
                        try {
                            $testPositions = \App\Models\Position::all();
                            echo '<p class="text-success">✓ Positions récupérées : ' . $testPositions->count() . '</p>';
                        } catch (Exception $e) {
                            echo '<p class="text-danger">✗ Erreur positions : ' . $e->getMessage() . '</p>';
                        }
                        
                        try {
                            $testPermissions = \App\Models\Permission::all();
                            echo '<p class="text-success">✓ Permissions récupérées : ' . $testPermissions->count() . '</p>';
                        } catch (Exception $e) {
                            echo '<p class="text-danger">✗ Erreur permissions : ' . $e->getMessage() . '</p>';
                        }
                    @endphp
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 