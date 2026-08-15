<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    use HasFactory;

    protected $fillable = [
        'comptable_id', 'libelle', 'categorie', 'montant', 'date_depense', 'notes',
    ];

    protected $casts = [
        'montant'      => 'decimal:2',
        'date_depense' => 'date',
    ];

    public function getMontantFormatteAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    public function getCategorieLabelAttribute(): string
    {
        return match ($this->categorie) {
            'loyer_bureau' => 'Loyer bureau',
            'salaires'     => 'Salaires',
            'marketing'    => 'Marketing',
            'entretien'    => 'Entretien',
            'fournitures'  => 'Fournitures',
            default        => 'Autre',
        };
    }

    public function comptable()
    {
        return $this->belongsTo(User::class, 'comptable_id');
    }
}
