<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'message',
        'type',
        'read_at',
        'courrier_id',
        'user_id',
    ];

    protected $casts = [
        'read_at' => 'datetime',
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
