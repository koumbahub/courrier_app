<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Service;
use App\Models\Position;
use App\Models\AgentPosition;
use App\Models\Role;

/**
 * @method bool hasPermission(string $permission)
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'role',
        'email',
        'password',
        'id_service',
        'id_position',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin()
    {
        return $this->role === 'administrateur';
    }

    public function isAgent()
    {
        return $this->role === 'agent';
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'id_position');
    }

    public function agentPositions()
    {
        return $this->hasMany(AgentPosition::class, 'id_agent');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function courriers()
    {
        return $this->hasMany(Courrier::class, 'id_agent');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'user_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function historiques()
    {
        return $this->hasMany(Historique::class, 'user_id');
    }

    /**
     * Obtenir les positions actives de l'utilisateur
     */
    public function getActivePositions()
    {
        return $this->agentPositions()
            ->where('date_fin_aff', null)
            ->orWhere('date_fin_aff', '>', now())
            ->with('position.permissions')
            ->get()
            ->map(function($agentPosition) {
                $position = $agentPosition->position;
                $position->pivot = $agentPosition;
                return $position;
            });
    }

    /**
     * Vérifier si l'utilisateur a une permission via ses positions
     */
    public function hasPermission($permission)
    {
        // Vérifier d'abord via les rôles
        foreach ($this->roles as $role) {
            if ($role->permissions->pluck('nom')->contains($permission)) {
                return true;
            }
        }

        // Vérifier via les positions actives
        $activePositions = $this->getActivePositions();
        foreach ($activePositions as $position) {
            if ($position->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur a au moins une des permissions données
     */
    public function hasAnyPermission($permissions)
    {
        if (is_string($permissions)) {
            $permissions = [$permissions];
        }

        // Vérifier d'abord via les rôles
        foreach ($this->roles as $role) {
            if ($role->permissions->pluck('nom')->intersect($permissions)->count() > 0) {
                return true;
            }
        }

        // Vérifier via les positions actives
        $activePositions = $this->getActivePositions();
        foreach ($activePositions as $position) {
            if ($position->hasAnyPermission($permissions)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifier si l'utilisateur a toutes les permissions données
     */
    public function hasAllPermissions($permissions)
    {
        if (is_string($permissions)) {
            $permissions = [$permissions];
        }

        // Vérifier d'abord via les rôles
        foreach ($this->roles as $role) {
            if ($role->permissions->pluck('nom')->intersect($permissions)->count() === count($permissions)) {
                return true;
            }
        }

        // Vérifier via les positions actives
        $activePositions = $this->getActivePositions();
        foreach ($activePositions as $position) {
            if ($position->hasAllPermissions($permissions)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Route notifications for the mail channel.
     *
     * @return string
     */
    public function routeNotificationForMail()
    {
        return $this->email;
    }
}
