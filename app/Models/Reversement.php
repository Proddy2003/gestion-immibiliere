<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reversement extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'proprietaire_id', 'transaction_id', 'comptable_id', 'effectue_par_id', 'montant',
        'periode_debut', 'periode_fin', 'statut', 'date_versement', 'date_execution', 'notes',
    ];

    protected $casts = [
        'montant'        => 'decimal:2',
        'periode_debut'  => 'date',
        'periode_fin'    => 'date',
        'date_versement' => 'date',
        'date_execution' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($r) {
            if (!$r->reference) {
                $last = static::latest('id')->first();
                $num  = $last ? $last->id + 1 : 1;
                $r->reference = 'REV-' . date('Y') . '-' . str_pad($num, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function getMontantFormateAttribute(): string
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

    public function effectuePar()
    {
        return $this->belongsTo(User::class, 'effectue_par_id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
