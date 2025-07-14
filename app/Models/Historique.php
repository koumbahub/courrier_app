<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    use HasFactory;

    protected $fillable = [
        'action',
        'description',
        'courrier_id',
        'user_id',
        'date_action',
    ];

    protected $casts = [
        'date_action' => 'datetime',
    ];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
} 