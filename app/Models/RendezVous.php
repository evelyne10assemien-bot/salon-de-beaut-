<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $fillable = [
        'client_id',
        'service_id',
        'employee_id',
        'date_heure',
        'statut',
        'services',
        'prix',
        'duree_minutes',
        'notes',
        'employe',
        'rappel_envoye'
    ];

    protected $casts = [
        'date_heure' => 'datetime',
        'prix' => 'decimal:2',
        'duree_minutes' => 'integer',
        'rappel_envoye' => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function getStatutLabelAttribute()
    {
        $labels = [
            'en_attente' => 'En attente',
            'confirme' => 'Confirmé',
            'en_cours' => 'En cours',
            'annule' => 'Annulé',
            'termine' => 'Terminé'
        ];
        return $labels[$this->statut] ?? $this->statut;
    }

    public function getStatutColorAttribute()
    {
        $colors = [
            'en_attente' => 'yellow',
            'confirme' => 'green',
            'en_cours' => 'blue',
            'annule' => 'red',
            'termine' => 'gray'
        ];
        return $colors[$this->statut] ?? 'gray';
    }
}
