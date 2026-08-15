<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'visite_id', 'bien_id', 'client_id', 'agent_id',
        'type', 'montant', 'commission',
        'date_transaction', 'statut',
        'contrat_pdf', 'attestation_pdf', 'notes',
    ];

    protected $casts = [
        'date_transaction' => 'date',
        'montant'          => 'decimal:2',
        'commission'       => 'decimal:2',
    ];

    public function getMontantFormatteAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    public function getCommissionFormatteAttribute(): string
    {
        return number_format($this->commission, 0, ',', ' ') . ' FCFA';
    }

    // Relations
    public function visite()  { return $this->belongsTo(Visite::class); }
    public function bien()    { return $this->belongsTo(Bien::class); }
    public function client()  { return $this->belongsTo(User::class, 'client_id'); }
    public function agent()   { return $this->belongsTo(User::class, 'agent_id'); }
    public function paiements(){ return $this->hasMany(Paiement::class); }
}
