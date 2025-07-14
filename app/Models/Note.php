<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = ['objet', 'contenu', 'date_creation', 'courrier_id', 'user_id'];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class, 'courrier_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
} 