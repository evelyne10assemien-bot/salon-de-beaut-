<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'categorie',
        'heures',
        'minutes',
        'prix',
        'actif'
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'actif' => 'boolean'
    ];

    public function getDureeCompleteAttribute()
    {
        $heures = $this->heures;
        $minutes = $this->minutes;
        
        if ($heures > 0 && $minutes > 0) {
            return "{$heures}h {$minutes}min";
        } elseif ($heures > 0) {
            return "{$heures}h";
        } else {
            return "{$minutes}min";
        }
    }

    public function getDureeMinutesAttribute()
    {
        return ($this->heures * 60) + $this->minutes;
    }

    // Scopes
    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }
}
