<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Log an activity
     *
     * @param string $message
     * @param array $context
     * @param string $level
     * @return void
     */
    protected function logActivity($message, $context = [], $level = 'info')
    {
        $context['user_id'] = Auth::id();
        $context['ip_address'] = request()->ip();
        $context['user_agent'] = request()->userAgent();
        $context['timestamp'] = now()->toISOString();

        Log::channel('activity')->$level($message, $context);
    }

    /**
     * Log user creation
     *
     * @param mixed $user
     * @param array $data
     * @return void
     */
    protected function logUserCreated($user, $data = [])
    {
        $this->logActivity('Utilisateur créé', [
            'created_by' => Auth::id(),
            'user_id' => $user->id,
            'email' => $user->email,
            'data' => $this->sanitizeData($data)
        ]);
    }

    /**
     * Log user update
     *
     * @param mixed $user
     * @param array $changes
     * @return void
     */
    protected function logUserUpdated($user, $changes = [])
    {
        $this->logActivity('Utilisateur mis à jour', [
            'updated_by' => Auth::id(),
            'user_id' => $user->id,
            'changes' => $this->sanitizeData($changes)
        ]);
    }

    /**
     * Log user deletion
     *
     * @param mixed $user
     * @return void
     */
    protected function logUserDeleted($user)
    {
        $this->logActivity('Utilisateur supprimé', [
            'deleted_by' => Auth::id(),
            'user_id' => $user->id,
            'email' => $user->email
        ]);
    }

    /**
     * Sanitize data for logging (remove sensitive fields)
     *
     * @param array $data
     * @return array
     */
    protected function sanitizeData($data)
    {
        $excludeFields = config('activity.exclude_fields', [
            'password',
            'password_confirmation',
            'current_password',
            'new_password'
        ]);

        foreach ($excludeFields as $field) {
            unset($data[$field]);
        }

        return $data;
    }
} 