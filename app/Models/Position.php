<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AgentPosition;

class Position extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'date_debut_creat', 'date_fin_creat'];

    protected $casts = [
        'date_debut_creat' => 'datetime',
        'date_fin_creat' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function agentPositions()
    {
        return $this->hasMany(AgentPosition::class, 'id_position');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'position_permission');
    }

    /**
     * Vérifier si la position a une permission spécifique
     */
    public function hasPermission($permission)
    {
        if (is_string($permission)) {
            return $this->permissions()->where('nom', $permission)->exists();
        }
        
        return $this->permissions()->where('id', $permission)->exists();
    }

    /**
     * Vérifier si la position a au moins une des permissions données
     */
    public function hasAnyPermission($permissions)
    {
        if (is_string($permissions)) {
            $permissions = [$permissions];
        }
        
        return $this->permissions()->whereIn('nom', $permissions)->exists();
    }

    /**
     * Vérifier si la position a toutes les permissions données
     */
    public function hasAllPermissions($permissions)
    {
        if (is_string($permissions)) {
            $permissions = [$permissions];
        }
        
        $count = $this->permissions()->whereIn('nom', $permissions)->count();
        return $count === count($permissions);
    }
} 