<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'date_debut_creat', 'date_fin_creat'];

    protected $casts = [
        'date_debut_creat' => 'datetime',
        'date_fin_creat' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];



    public function positions()
    {
        return $this->hasMany(Position::class, 'id_service');
    }

    public function agentPositions()
    {
        return $this->hasMany(AgentPosition::class, 'id_service');
    }
} 