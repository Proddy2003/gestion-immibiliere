<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'visite_id', 'bien_id', 'client_id', 'agent_id',
        'type', 'montant', 'commission', 'taux_commission',
        'date_transaction', 'statut', 'motif_annulation',
        'contrat_pdf', 'attestation_pdf', 'notes',
    ];

    protected $casts = [
        'date_transaction' => 'date',
        'montant'          => 'decimal:2',
        'commission'       => 'decimal:2',
        'taux_commission'  => 'decimal:2',
    ];

    public function getMontantFormateAttribute(): string
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    public function getCommissionFormateAttribute(): string
    {
        return number_format($this->commission, 0, ',', ' ') . ' FCFA';
    }

    // Relations
    public function visite()  { return $this->belongsTo(Visite::class); }
    public function bien()    { return $this->belongsTo(Bien::class); }
    public function client()  { return $this->belongsTo(User::class, 'client_id'); }
    public function agent()   { return $this->belongsTo(User::class, 'agent_id'); }
    public function paiements(){ return $this->hasMany(Paiement::class); }
    public function reversements(){ return $this->hasMany(Reversement::class); }

    // Types de paiements considérés comme des recettes reversables au propriétaire.
    private const TYPES_FRAIS_REVERSABLES = ['loyer', 'acompte'];

    /**
     * Calcule ce qui reste dû au propriétaire sur ce contrat :
     * paiements validés (loyer + acompte) → commission du contrat → net → moins déjà reversé.
     *
     * $debut/$fin sont optionnels et ne restreignent QUE le total encaissé (et donc la commission
     * et le net qui en découlent) à une période, en se basant sur la date de validation du paiement
     * (date_paiement) — utilisé pour le reporting temporel. Sans eux, le comportement est exactement
     * celui d'avant (tout l'historique) : c'est ce que continuent d'utiliser le garde-fou de création
     * d'un reversement et tous les appels existants, jamais impactés par cet ajout.
     * deja_reverse/disponible restent toujours calculés sur tout l'historique : un "disponible sur une
     * période" n'a pas de sens métier, seul le solde réel (global) compte pour ne pas sur-reverser.
     */
    public function calculReversement(?Carbon $debut = null, ?Carbon $fin = null): array
    {
        $paiementsQuery = $this->paiements()
            ->where('statut', 'valide')
            ->whereIn('type_frais', self::TYPES_FRAIS_REVERSABLES);

        if ($debut && $fin) {
            $paiementsQuery->whereBetween('date_paiement', [$debut, $fin]);
        }

        $totalEncaisse = (float) $paiementsQuery->sum('montant');

        $commission = round($totalEncaisse * (float) $this->taux_commission / 100, 2);
        $montantNet = $totalEncaisse - $commission;

        $dejaReverse = (float) $this->reversements()
            ->whereIn('statut', ['en_attente', 'effectue'])
            ->sum('montant');

        return [
            'total_encaisse' => $totalEncaisse,
            'commission'     => $commission,
            'montant_net'    => $montantNet,
            'deja_reverse'   => $dejaReverse,
            'disponible'     => $montantNet - $dejaReverse,
        ];
    }
}
