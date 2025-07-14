<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Courrier;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    /**
     * Créer une notification
     */
    public static function create($data)
    {
        try {
            $notification = Notification::create([
                'message' => $data['message'],
                'type' => $data['type'] ?? 'info',
                'courrier_id' => $data['courrier_id'] ?? null,
                'user_id' => $data['user_id'] ?? Auth::id(),
            ]);

            Log::info('Notification créée', [
                'notification_id' => $notification->id,
                'user_id' => $notification->user_id,
                'message' => $notification->message
            ]);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de notification', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            return null;
        }
    }

    /**
     * Créer une notification pour un courrier créé
     */
    public static function courrierCreated(Courrier $courrier, User $user)
    {
        return self::create([
            'message' => "Nouveau courrier créé : {$courrier->reference}",
            'type' => 'success',
            'courrier_id' => $courrier->id,
            'user_id' => $user->id
        ]);
    }

    /**
     * Créer une notification pour un courrier mis à jour
     */
    public static function courrierUpdated(Courrier $courrier, User $user, array $changes = [])
    {
        $changeText = '';
        if (!empty($changes)) {
            $changeText = ' - Modifications : ' . implode(', ', array_keys($changes));
        }

        return self::create([
            'message' => "Courrier mis à jour : {$courrier->reference}{$changeText}",
            'type' => 'info',
            'courrier_id' => $courrier->id,
            'user_id' => $user->id
        ]);
    }

    /**
     * Créer une notification pour un changement de statut de courrier
     */
    public static function courrierStatusChanged(Courrier $courrier, User $user, $oldStatus, $newStatus)
    {
        $statusLabels = [
            'arrive' => 'Arrivée',
            'impute_division' => 'Imputé division',
            'decharge_secretaire' => 'Déchargé secrétaire',
            'impute_agent' => 'Imputé agent',
            'en_cours' => 'En cours',
            'traite' => 'Traité',
            'archive' => 'Archivé'
        ];

        $oldStatusLabel = $statusLabels[$oldStatus] ?? $oldStatus;
        $newStatusLabel = $statusLabels[$newStatus] ?? $newStatus;

        return self::create([
            'message' => "Statut du courrier {$courrier->reference} changé de '{$oldStatusLabel}' à '{$newStatusLabel}'",
            'type' => 'warning',
            'courrier_id' => $courrier->id,
            'user_id' => $user->id
        ]);
    }

    /**
     * Créer une notification pour un courrier assigné
     */
    public static function courrierAssigned(Courrier $courrier, User $assignedBy, User $assignedTo)
    {
        // Notification pour l'agent qui reçoit le courrier
        self::create([
            'message' => "Vous avez un nouveau courrier assigné : {$courrier->reference} - {$courrier->objet}",
            'type' => 'info',
            'courrier_id' => $courrier->id,
            'user_id' => $assignedTo->id
        ]);

        // Notification pour l'administrateur qui a fait l'assignation
        if ($assignedBy->id !== $assignedTo->id) {
            self::create([
                'message' => "Courrier {$courrier->reference} assigné à {$assignedTo->nom} {$assignedTo->prenom}",
                'type' => 'success',
                'courrier_id' => $courrier->id,
                'user_id' => $assignedBy->id
            ]);
        }
    }

    /**
     * Créer une notification pour un courrier supprimé
     */
    public static function courrierDeleted(Courrier $courrier, User $user)
    {
        return self::create([
            'message' => "Courrier supprimé : {$courrier->reference}",
            'type' => 'error',
            'user_id' => $user->id
        ]);
    }

    /**
     * Créer une notification pour un utilisateur créé
     */
    public static function userCreated(User $user, User $createdBy)
    {
        return self::create([
            'message' => "Nouvel utilisateur créé : {$user->nom} {$user->prenom}",
            'type' => 'success',
            'user_id' => $createdBy->id
        ]);
    }

    /**
     * Créer une notification pour un utilisateur mis à jour
     */
    public static function userUpdated(User $user, User $updatedBy)
    {
        return self::create([
            'message' => "Utilisateur mis à jour : {$user->nom} {$user->prenom}",
            'type' => 'info',
            'user_id' => $updatedBy->id
        ]);
    }

    /**
     * Créer une notification pour un utilisateur supprimé
     */
    public static function userDeleted(User $user, User $deletedBy)
    {
        return self::create([
            'message' => "Utilisateur supprimé : {$user->nom} {$user->prenom}",
            'type' => 'error',
            'user_id' => $deletedBy->id
        ]);
    }

    /**
     * Créer une notification personnalisée
     */
    public static function custom($message, $type = 'info', $userId = null, $courrierId = null)
    {
        return self::create([
            'message' => $message,
            'type' => $type,
            'user_id' => $userId,
            'courrier_id' => $courrierId
        ]);
    }

    /**
     * Marquer une notification comme lue
     */
    public static function markAsRead($notificationId, $userId = null)
    {
        try {
            $userId = $userId ?: Auth::id();
            $notification = Notification::where('user_id', $userId)
                ->findOrFail($notificationId);
            
            $notification->update(['read_at' => now()]);

            Log::info('Notification marquée comme lue', [
                'notification_id' => $notificationId,
                'user_id' => $userId
            ]);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Erreur lors du marquage de notification', [
                'notification_id' => $notificationId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Marquer toutes les notifications d'un utilisateur comme lues
     */
    public static function markAllAsRead($userId = null)
    {
        try {
            $userId = $userId ?: Auth::id();
            
            $count = Notification::where('user_id', $userId)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            Log::info('Toutes les notifications marquées comme lues', [
                'user_id' => $userId,
                'count' => $count
            ]);

            return $count;
        } catch (\Exception $e) {
            Log::error('Erreur lors du marquage de toutes les notifications', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Supprimer une notification
     */
    public static function delete($notificationId, $userId = null)
    {
        try {
            $userId = $userId ?: Auth::id();
            $notification = Notification::where('user_id', $userId)
                ->findOrFail($notificationId);
            
            $notification->delete();

            Log::info('Notification supprimée', [
                'notification_id' => $notificationId,
                'user_id' => $userId
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression de notification', [
                'notification_id' => $notificationId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Supprimer toutes les notifications lues d'un utilisateur
     */
    public static function deleteAllRead($userId = null)
    {
        try {
            $userId = $userId ?: Auth::id();
            
            $count = Notification::where('user_id', $userId)
                ->whereNotNull('read_at')
                ->delete();

            Log::info('Notifications lues supprimées', [
                'user_id' => $userId,
                'count' => $count
            ]);

            return $count;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression des notifications lues', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Obtenir les statistiques des notifications
     */
    public static function getStats($userId = null)
    {
        try {
            $userId = $userId ?: Auth::id();
            
            return [
                'total' => Notification::where('user_id', $userId)->count(),
                'unread' => Notification::where('user_id', $userId)->whereNull('read_at')->count(),
                'read' => Notification::where('user_id', $userId)->whereNotNull('read_at')->count(),
                'by_type' => Notification::where('user_id', $userId)
                    ->selectRaw('type, count(*) as count')
                    ->groupBy('type')
                    ->pluck('count', 'type')
                    ->toArray(),
                'recent' => Notification::where('user_id', $userId)
                    ->where('created_at', '>=', now()->subDays(7))
                    ->count()
            ];
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Nettoyer les anciennes notifications
     */
    public static function cleanup($days = 30)
    {
        try {
            $count = Notification::where('created_at', '<', now()->subDays($days))
                ->whereNotNull('read_at')
                ->delete();

            Log::info('Nettoyage des anciennes notifications', [
                'deleted_count' => $count,
                'older_than_days' => $days
            ]);

            return $count;
        } catch (\Exception $e) {
            Log::error('Erreur lors du nettoyage des notifications', [
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }
} 