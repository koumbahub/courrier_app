<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Note;
use Carbon\Carbon;

class Courrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'objet', 'origine', 'type', 'statut', 'date_reception', 'date_traitement',
        'id_agent', 'id_service', 'id_position', 'fichier_pdf',
        'date_limite', 'delai_reglementaire_jours', 'motif_delai',
        'alerte_biosurveillance', 'type_alerte_bio', 'description_alerte', 'niveau_urgence_bio'
    ];

    protected $casts = [
        'alerte_biosurveillance' => 'boolean',
        'date_limite' => 'datetime',
        'date_reception' => 'datetime',
        'date_traitement' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'id_agent');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'id_position');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'courrier_id');
    }

    // Méthodes pour la gestion des délais réglementaires
    public function isEnRetard()
    {
        if (!$this->date_limite) return false;
        return Carbon::now()->isAfter($this->date_limite);
    }

    public function getJoursRestants()
    {
        // Si le courrier est traité ou archivé, le délai n'est plus pertinent
        if (in_array($this->statut, ['traite', 'archive'])) {
            return null;
        }
        
        if (!$this->date_limite) return null;
        return Carbon::now()->diffInDays($this->date_limite, false);
    }

    public function getDelaiColor()
    {
        // Si le courrier est traité ou archivé, afficher en vert
        if (in_array($this->statut, ['traite', 'archive'])) {
            return 'success';
        }
        
        $joursRestants = $this->getJoursRestants();
        if ($joursRestants === null) return 'secondary';
        if ($joursRestants < 0) return 'danger';
        if ($joursRestants <= 3) return 'warning';
        if ($joursRestants <= 7) return 'info';
        return 'success';
    }

    public function getDelaiStatus()
    {
        // Si le courrier est traité ou archivé
        if (in_array($this->statut, ['traite', 'archive'])) {
            return 'Traité';
        }
        
        $joursRestants = $this->getJoursRestants();
        if ($joursRestants === null) return 'Aucun délai';
        if ($joursRestants < 0) return 'En retard';
        if ($joursRestants <= 3) return 'Urgent';
        if ($joursRestants <= 7) return 'Attention';
        return 'Normal';
    }

    // Scope pour les requêtes courantes
    public function scopeEnRetard($query)
    {
        return $query->where('date_limite', '<', Carbon::today());
    }

    public function scopeDelaiProche($query)
    {
        return $query->where('date_limite', '<=', Carbon::now()->addDays(7))
                    ->where('date_limite', '>', Carbon::today());
    }
} 