<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'bien_id', 'visite_id', 'transaction_id', 'agent_id',
        'reference', 'type_frais', 'montant', 'mode_paiement',
        'statut', 'motif_annulation', 'date_paiement', 'quittance_pdf', 'notes',
    ];

    protected $casts = [
        'date_paiement' => 'date',
        'montant'       => 'decimal:2',
    ];

    // Boot: générer la référence automatiquement
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($p) {
            $last = static::latest('id')->first();
            $num  = $last ? $last->id + 1 : 1;
            $p->reference = 'PAY-' . date('Y') . '-' . str_pad($num, 5, '0', STR_PAD_LEFT);
        });
    }

    public function getMontantFormateAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    public function getTypeFraisLabelAttribute(): string
    {
        return match($this->type_frais) {
            'frais_visite'  => 'Frais de visite',
            'frais_dossier' => 'Frais de dossier',
            'commission'    => 'Commission agent',
            'loyer'         => 'Loyer',
            'acompte'       => 'Acompte',
            default         => $this->type_frais,
        };
    }

    // Relations
    public function client()      { return $this->belongsTo(User::class, 'client_id'); }
    public function bien()        { return $this->belongsTo(Bien::class); }
    public function visite()      { return $this->belongsTo(Visite::class); }
    public function transaction() { return $this->belongsTo(Transaction::class); }
    public function agent()       { return $this->belongsTo(User::class, 'agent_id'); }
}
