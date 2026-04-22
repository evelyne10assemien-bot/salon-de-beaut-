<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'prenom', 
        'email',
        'telephone',
        'date_naissance',
        'adresse',
        'ville',
        'code_postal',
        'type_client',
        'genre',
        'source',
        'photo_profil',
        'consentement_sms',
        'consentement_email',
        'date_derniere_visite',
        'total_depenses',
        'nombre_visites',
        'notes',
        'actif'
    ];

    protected $attributes = [
        'actif' => true, // Par défaut, un nouveau client est actif
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_derniere_visite' => 'date',
        'total_depenses' => 'decimal:2',
        'actif' => 'boolean',
        'consentement_sms' => 'boolean',
        'consentement_email' => 'boolean',
    ];

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getDerniereVisiteAttribute()
    {
        return $this->rendezVous()->max('date_heure');
    }

    public function getNiveauFideliteAttribute()
    {
        $visites = $this->rendezVous()->count();
        $total = $this->rendezVous()->sum('prix') ?? 0;
        
        if ($visites == 0) {
            return [
                'niveau' => 'Nouveau', 
                'points' => 0,
                'couleur' => 'gray'
            ];
        } elseif ($visites <= 4 && $total < 50000) {
            return [
                'niveau' => 'Bronze', 
                'points' => $visites * 10,
                'couleur' => 'orange'
            ];
        } elseif ($visites <= 9 && $total < 250000) {
            return [
                'niveau' => 'Argent', 
                'points' => $visites * 15,
                'couleur' => 'yellow'
            ];
        } elseif ($visites <= 19 && $total < 500000) {
            return [
                'niveau' => 'Or', 
                'points' => $visites * 25,
                'couleur' => 'purple'
            ];
        } else {
            return [
                'niveau' => 'Platine', 
                'points' => $visites * 50,
                'couleur' => 'blue'
            ];
        }
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}
