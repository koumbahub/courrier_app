<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentPosition extends Model
{
    use HasFactory;

    protected $table = 'agent_position';
    protected $fillable = ['id_agent', 'id_position', 'date_debut_aff', 'date_fin_aff'];

    public function agent()
    {
        return $this->belongsTo(User::class, 'id_agent');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_agent');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'id_position');
    }
} 