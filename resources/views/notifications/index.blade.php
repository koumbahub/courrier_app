@extends('layouts.app')
@section('title', 'Notifications')
@section('contenu')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bell"></i> Notifications
                        @if($unreadCount > 0)
                            <span class="badge bg-danger ms-2">{{ $unreadCount }} {{ $unreadCount == 1 ? 'non lu' : 'non lus' }}</span>
                        @endif
                    </h5>
                    <div>
                        @if($unreadCount > 0)
                            <button class="btn btn-success btn-sm" onclick="markAllAsRead()">
                                <i class="fas fa-check-double"></i> Marquer tout comme lu
                            </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filtres -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <form method="GET" action="{{ route('notifications.index') }}" class="row g-3">
                                <div class="col-md-6">
                                    <select class="form-control" name="status">
                                        <option value="">Tous les statuts</option>
                                        <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Non lues</option>
                                        <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Lues</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Filtrer
                                    </button>
                                    <a href="{{ route('notifications.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Réinitialiser
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Liste des notifications -->
                    <div class="notifications-list">
                        @forelse($notifications as $notification)
                            <div class="notification-item border rounded p-3 mb-3 {{ $notification->read_at ? 'bg-light' : 'bg-white border-primary' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="badge bg-{{ $notification->type }} me-2">
                                                <i class="fas fa-{{ $notification->type == 'info' ? 'info-circle' : ($notification->type == 'warning' ? 'exclamation-triangle' : ($notification->type == 'error' ? 'times-circle' : 'check-circle')) }}"></i>
                                            </span>
                                            <span class="text-muted small">
                                                {{ formatDateFr($notification->created_at) }}
                                            </span>
                                            @if(!$notification->read_at)
                                                <span class="badge bg-primary ms-2">Nouveau</span>
                                            @endif
                                        </div>
                                        
                                        <div class="notification-message">
                                            <p class="mb-2">{{ $notification->message }}</p>
                                            
                                            @if($notification->courrier)
                                                <div class="courrier-info bg-light p-2 rounded">
                                                    <small class="text-muted">
                                                        <strong>Courrier :</strong> {{ $notification->courrier->reference }} - {{ Str::limit($notification->courrier->objet, 50) }}
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="notification-actions">
                                        @if(!$notification->read_at)
                                            <button class="btn btn-sm btn-outline-success" onclick="markAsRead({{ $notification->id }})" title="Marquer comme lu">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteNotification({{ $notification->id }})" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucune notification</h5>
                                <p class="text-muted">Vous n'avez aucune notification pour le moment.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($notifications->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $notifications->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/notifications/api/mark-read/${notificationId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Erreur:', error));
}

function markAllAsRead() {
    fetch('/notifications/api/mark-read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Erreur:', error));
}

function deleteNotification(notificationId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')) {
        fetch(`/notifications/api/delete/${notificationId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Erreur:', error));
    }
}
</script>
@endsection 