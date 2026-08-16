<?php

namespace App\Services;

use App\Models\Bien;
use App\Models\Reversement;
use App\Models\Transaction;
use App\Models\Visite;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Service unique pour les données de graphiques (P3). Les contrôleurs ne font que
 * transmettre la période résolue (PeriodeFilter) et lire le résultat — aucun calcul
 * de commission/agrégat financier ne doit exister ailleurs que dans ce service et
 * dans Transaction::calculReversement(), qui reste l'unique source de vérité.
 */
class ReportingService
{
    private const MAX_BUCKETS = 400; // garde-fou anti-boucle infinie sur une période mal formée

    /**
     * Découpe [debut, fin] en buckets dont la granularité s'adapte à la durée totale (P3A) :
     * ≤ 1 jour → heure, ≤ 14 jours → jour, ≤ 90 jours → semaine, sinon → mois.
     *
     * @return Collection<int, array{debut: Carbon, fin: Carbon, label: string}>
     */
    public function resolveBuckets(Carbon $debut, Carbon $fin): Collection
    {
        // diffInDays() retourne un float précis (fractions de jour) sur cette version de Carbon :
        // on tronque d'abord à minuit des deux côtés pour obtenir un compte de jours entier fiable.
        $totalJours = $debut->copy()->startOfDay()->diffInDays($fin->copy()->startOfDay()) + 1;

        $unite = match (true) {
            $totalJours <= 1  => 'heure',
            $totalJours <= 14 => 'jour',
            $totalJours <= 90 => 'semaine',
            default            => 'mois',
        };

        $buckets = collect();
        $curseur = $debut->copy();
        $iterations = 0;

        while ($curseur->lte($fin) && $iterations < self::MAX_BUCKETS) {
            $iterations++;

            switch ($unite) {
                case 'heure':
                    $bucketDebut = $curseur->copy()->startOfHour();
                    $bucketFin   = $curseur->copy()->endOfHour();
                    if ($bucketFin->gt($fin)) $bucketFin = $fin->copy();
                    $label = $bucketDebut->format('H\hi');
                    $curseur = $bucketDebut->copy()->addHour();
                    break;

                case 'jour':
                    $bucketDebut = $curseur->copy()->startOfDay();
                    $bucketFin   = $curseur->copy()->endOfDay();
                    if ($bucketFin->gt($fin)) $bucketFin = $fin->copy();
                    $label = $bucketDebut->format('d/m');
                    $curseur = $bucketDebut->copy()->addDay();
                    break;

                case 'semaine':
                    // Blocs fixes de 7 jours depuis le début de la période (pas alignés sur le lundi),
                    // exactement comme l'exemple donné : 01-07, 08-14, 15-21, 22-31.
                    $bucketDebut = $curseur->copy()->startOfDay();
                    $bucketFin   = $curseur->copy()->addDays(6)->endOfDay();
                    if ($bucketFin->gt($fin)) $bucketFin = $fin->copy()->endOfDay();
                    $label = $bucketDebut->format('d/m') . '–' . $bucketFin->format('d/m');
                    $curseur = $bucketDebut->copy()->addDays(7);
                    break;

                case 'mois':
                default:
                    $bucketDebut = $curseur->copy()->startOfMonth();
                    if ($bucketDebut->lt($debut)) $bucketDebut = $debut->copy();
                    $bucketFin = $curseur->copy()->endOfMonth();
                    if ($bucketFin->gt($fin)) $bucketFin = $fin->copy();
                    $label = $curseur->translatedFormat('M Y');
                    $curseur = $curseur->copy()->startOfMonth()->addMonthNoOverflow();
                    break;
            }

            $buckets->push([
                'debut' => $bucketDebut,
                'fin'   => $bucketFin,
                'label' => $label,
            ]);
        }

        // Un reliquat court en fin de découpage hebdomadaire (ex. 3 jours) est fusionné dans le
        // dernier bucket complet plutôt que de former un cinquième bucket minuscule à part —
        // c'est ce que montre l'exemple validé (01-07, 08-14, 15-21, 22-31).
        if ($unite === 'semaine' && $buckets->count() > 1) {
            $dernier = $buckets->pop();
            $dernierSpanJours = $dernier['debut']->diffInDays($dernier['fin']) + 1;

            if ($dernierSpanJours < 7) {
                $avantDernier = $buckets->pop();
                $avantDernier['fin']  = $dernier['fin'];
                $avantDernier['label'] = $avantDernier['debut']->format('d/m') . '–' . $dernier['fin']->format('d/m');
                $buckets->push($avantDernier);
            } else {
                $buckets->push($dernier);
            }
        }

        return $buckets;
    }

    /**
     * Séries Agent : visites confirmées, contrats créés, biens ajoutés (par bucket),
     * + répartition (donut) des contrats créés pendant TOUTE la période par statut actuel.
     */
    public function getAgentSeries(Carbon $debut, Carbon $fin): array
    {
        $buckets = $this->resolveBuckets($debut, $fin);

        $repartition = Transaction::whereBetween('date_transaction', [$debut, $fin])
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return [
            'labels' => $buckets->pluck('label')->values(),
            'visites_confirmees' => $buckets->map(
                fn ($b) => Visite::whereBetween('date_confirmee', [$b['debut'], $b['fin']])->count()
            )->values(),
            'contrats_crees' => $buckets->map(
                fn ($b) => Transaction::whereBetween('date_transaction', [$b['debut'], $b['fin']])->count()
            )->values(),
            'biens_ajoutes' => $buckets->map(
                fn ($b) => Bien::whereBetween('created_at', [$b['debut'], $b['fin']])->count()
            )->values(),
            'repartition_contrats' => [
                'en_cours'  => (int) ($repartition['en_cours'] ?? 0),
                'finalisee' => (int) ($repartition['finalisee'] ?? 0),
                'annulee'   => (int) ($repartition['annulee'] ?? 0),
            ],
        ];
    }

    /**
     * Séries financières communes à Comptable/Propriétaire/Admin : pour chaque bucket,
     * calculReversement($bucketDebut, $bucketFin) est rappelé par contrat et sommé —
     * jamais un filtre sur date_transaction avant l'agrégation (un contrat créé en juin
     * peut très bien avoir un loyer encaissé en août, il doit apparaître dans le bucket d'août).
     *
     * $bienIds  : scope propriétaire (biens possédés) — null = global (comptable/admin).
     * $proprietaireId : scope des reversements pour un propriétaire précis — null = global.
     */
    public function getFinancialSeries(Carbon $debut, Carbon $fin, ?Collection $bienIds = null, ?int $proprietaireId = null): array
    {
        $buckets = $this->resolveBuckets($debut, $fin);

        $transactionsQuery = Transaction::where('statut', '!=', 'annulee');
        if ($bienIds !== null) {
            $transactionsQuery->whereIn('bien_id', $bienIds);
        }
        $transactions = $transactionsQuery->get();

        $encaisseReversable = collect();
        $commissionAgence   = collect();
        $netProprietaire    = collect();
        $reversementsEffectues = collect();

        foreach ($buckets as $bucket) {
            $totalEncaisseBucket = 0.0;
            $commissionBucket    = 0.0;

            foreach ($transactions as $transaction) {
                $calcul = $transaction->calculReversement($bucket['debut'], $bucket['fin']);
                $totalEncaisseBucket += $calcul['total_encaisse'];
                $commissionBucket    += $calcul['commission'];
            }

            $encaisseReversable->push($totalEncaisseBucket);
            $commissionAgence->push($commissionBucket);
            $netProprietaire->push($totalEncaisseBucket - $commissionBucket);

            $reversementsQuery = Reversement::where('statut', 'effectue')
                ->whereNotNull('date_execution')
                ->whereBetween('date_execution', [$bucket['debut'], $bucket['fin']]);

            if ($proprietaireId !== null) {
                $reversementsQuery->where('proprietaire_id', $proprietaireId);
            }

            $reversementsEffectues->push((float) $reversementsQuery->sum('montant'));
        }

        return [
            'labels'                 => $buckets->pluck('label')->values(),
            'encaisse_reversable'    => $encaisseReversable,
            'commission_agence'      => $commissionAgence,
            'net_proprietaire'       => $netProprietaire,
            'reversements_effectues' => $reversementsEffectues,
        ];
    }

    /**
     * Séries Admin : biens/visites/contrats globaux + série financière globale.
     */
    public function getAdminSeries(Carbon $debut, Carbon $fin): array
    {
        $buckets = $this->resolveBuckets($debut, $fin);

        return [
            'labels' => $buckets->pluck('label')->values(),
            'biens_ajoutes' => $buckets->map(
                fn ($b) => Bien::whereBetween('created_at', [$b['debut'], $b['fin']])->count()
            )->values(),
            'visites_confirmees' => $buckets->map(
                fn ($b) => Visite::whereBetween('date_confirmee', [$b['debut'], $b['fin']])->count()
            )->values(),
            'contrats_crees' => $buckets->map(
                fn ($b) => Transaction::whereBetween('date_transaction', [$b['debut'], $b['fin']])->count()
            )->values(),
            'financier' => $this->getFinancialSeries($debut, $fin),
        ];
    }
}
