<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametreAgence extends Model
{
    use HasFactory;

    protected $table = 'parametres_agence';

    protected $fillable = [
        'nom_agence', 'email_contact', 'telephone', 'adresse',
        'ville', 'taux_commission', 'description', 'logo',
    ];

    protected $casts = [
        'taux_commission' => 'decimal:2',
    ];

    public static function courant(): self
    {
        return static::firstOrCreate(['id' => 1], ['nom_agence' => config('app.name')]);
    }
}
