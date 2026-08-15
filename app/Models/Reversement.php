<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reversement extends Model
{
    use HasFactory;

    protected $fillable = [
        'proprietaire_id', 'comptable_id', 'montant',
        'periode_debut', 'periode_fin', 'statut', 'date_versement', 'notes',
    ];

    protected $casts = [
        'montant'        => 'decimal:2',
        'periode_debut'  => 'date',
        'periode_fin'    => 'date',
        'date_versement' => 'date',
    ];

    public function getMontantFormatteAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    public function proprietaire()
    {
        return $this->belongsTo(User::class, 'proprietaire_id');
    }

    public function comptable()
    {
        return $this->belongsTo(User::class, 'comptable_id');
    }
}
