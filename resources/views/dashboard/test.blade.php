@extends('layouts.app')

@section('title', 'Test Dashboard')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Test Dashboard - Debug</h4>
                </div>
                <div class="card-body">
                    <h5>Informations utilisateur :</h5>
                    <ul>
                        <li><strong>ID :</strong> {{ Auth::user()->id }}</li>
                        <li><strong>Nom :</strong> {{ Auth::user()->nom }} {{ Auth::user()->prenom }}</li>
                        <li><strong>Email :</strong> {{ Auth::user()->email }}</li>
                        <li><strong>Service :</strong> {{ Auth::user()->service->nom ?? 'Aucun' }}</li>
                    </ul>
                    
                    <h5>Rôles :</h5>
                    @if(Auth::user()->roles->count() > 0)
                        <ul>
                            @foreach(Auth::user()->roles as $role)
                                <li>{{ $role->nom }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Aucun rôle assigné</p>
                    @endif
                    
                    <h5>Positions actives :</h5>
                    @php
                        $activePositions = Auth::user()->getActivePositions();
                    @endphp
                    @if($activePositions->count() > 0)
                        <ul>
                            @foreach($activePositions as $position)
                                <li>{{ $position->nom }} ({{ $position->permissions->count() }} permissions)</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Aucune position active</p>
                    @endif
                    
                    <h5>Test des permissions :</h5>
                    <ul>
                        <li>gestion_courriers : {{ Auth::user()->hasPermission('gestion_courriers') ? 'Oui' : 'Non' }}</li>
                        <li>supervision : {{ Auth::user()->hasPermission('supervision') ? 'Oui' : 'Non' }}</li>
                        <li>administration : {{ Auth::user()->hasPermission('administration') ? 'Oui' : 'Non' }}</li>
                    </ul>
                    
                    <hr>
                    
                    <h5>Test des vues :</h5>
                    <div class="d-grid gap-2 d-md-block">
                        <a href="{{ route('dashboard.index') }}" class="btn btn-primary">Dashboard Principal</a>
                        <a href="{{ route('dashboard') }}" class="btn btn-success">Dashboard (/)</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 