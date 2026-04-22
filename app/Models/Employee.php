<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        // Informations Personnelles
        'nom',
        'prenom',
        'photo',
        'telephone',
        'email',
        
        // Rôle et Compétences
        'poste',
        'services_pratiques', // JSON array de service IDs
        'niveau_acces', // employe, manager, admin
        
        // Configuration de la Performance
        'objectif_ca_mensuel',
        'taux_commission',
        'performance_mois', // calculé automatiquement
        
        // Disponibilités et Horaires
        'jours_travailles', // JSON array [Lundi, Mardi, etc.]
        'plages_horaires', // JSON object {Lundi: {debut: '09:00', fin: '18:00'}, ...}
        'disponible_jour', // boolean pour aujourd'hui
        
        // Statut
        'actif'
    ];

    protected $casts = [
        'services_pratiques' => 'array',
        'jours_travailles' => 'array',
        'plages_horaires' => 'array',
        'objectif_ca_mensuel' => 'decimal:2',
        'taux_commission' => 'decimal:2',
        'performance_mois' => 'decimal:2',
        'disponible_jour' => 'boolean',
        'actif' => 'boolean'
    ];

    // Accessors
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getServicesPratiquesNomsAttribute()
    {
        $serviceIds = $this->services_pratiques ?? [];
        return \App\Models\Service::whereIn('id', $serviceIds)->pluck('nom')->toArray();
    }

    // Scopes
    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }

    public function scopeDisponiblesAujourdHui($query)
    {
        return $query->where('disponible_jour', true);
    }

    public function scopePeuventEffectuerService($query, $serviceId)
    {
        return $query->whereJsonContains('services_pratiques', $serviceId);
    }

    // Relations
    public function services()
    {
        return $this->belongsToMany(Service::class, 'employee_services');
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'employee_id');
    }
}
