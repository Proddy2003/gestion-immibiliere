<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visite extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bien_id', 'client_id', 'agent_id',
        'date_souhaitee', 'date_confirmee',
        'statut', 'message', 'notes_agent', 'bon_visite_pdf',
    ];

    protected $casts = [
        'date_souhaitee' => 'datetime',
        'date_confirmee' => 'datetime',
    ];

    // Libellés statuts
    public function getStatutLabelAttribute(): string
    {
        return match($this->statut) {
            'en_attente'      => 'En attente',
            'confirmee'       => 'Confirmée',
            'dossier_en_cours'=> 'Dossier en cours',
            'finalisee'       => 'Finalisée',
            'annulee'         => 'Annulée',
            default           => $this->statut,
        };
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            'en_attente'       => 'badge-warning',
            'confirmee'        => 'badge-info',
            'dossier_en_cours' => 'badge-primary',
            'finalisee'        => 'badge-success',
            'annulee'          => 'badge-danger',
            default            => 'badge-secondary',
        };
    }

    // Relations
    public function bien()   { return $this->belongsTo(Bien::class); }
    public function client() { return $this->belongsTo(User::class, 'client_id'); }
    public function agent()  { return $this->belongsTo(User::class, 'agent_id'); }
    public function transaction() { return $this->hasOne(Transaction::class); }
    public function paiements()   { return $this->hasMany(Paiement::class); }
}
