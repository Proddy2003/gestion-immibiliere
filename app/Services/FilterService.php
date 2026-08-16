<?php

namespace App\Services;

use App\Models\Bien;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Service commun pour les options de filtrage (P4B) : propriétaires/clients/agents/biens/contrats
 * disponibles pour peupler les dropdowns, avec cascade (un propriétaire restreint ses biens,
 * un bien restreint ses contrats). Ne fait AUCUN scope de sécurité — le contrôleur appelant reste
 * responsable d'appliquer l'isolation du rôle courant avant d'utiliser ces options ou les filtres
 * reçus (cf. règle P4A : scope de sécurité d'abord, filtres demandés ensuite).
 */
class FilterService
{
    /** Propriétaires ayant au moins un bien — inutile de proposer un propriétaire sans rien à filtrer. */
    public function optionsProprietaires(): Collection
    {
        return User::where('role', 'proprietaire')
            ->whereHas('biens')
            ->orderBy('nom')
            ->get(['id', 'nom', 'prenom']);
    }

    public function optionsClients(): Collection
    {
        return User::where('role', 'client')
            ->orderBy('nom')
            ->get(['id', 'nom', 'prenom']);
    }

    public function optionsAgents(): Collection
    {
        return User::where('role', 'agent')
            ->orderBy('nom')
            ->get(['id', 'nom', 'prenom']);
    }

    /**
     * Cascade : biens du propriétaire précisé, ou tous les biens si aucun propriétaire choisi.
     * $proprietaireIdsAutorises restreint la liste à un périmètre déjà scopé (ex. les biens d'un
     * propriétaire connecté) — jamais laissé à la seule discrétion du paramètre $proprietaireId.
     */
    public function optionsBiensPour(?int $proprietaireId = null, ?Collection $proprietaireIdsAutorises = null): Collection
    {
        $query = Bien::query();

        if ($proprietaireIdsAutorises !== null) {
            $query->whereIn('user_id', $proprietaireIdsAutorises);
        }

        if ($proprietaireId !== null) {
            $query->where('user_id', $proprietaireId);
        }

        return $query->orderBy('nom')->get(['id', 'nom', 'ville', 'user_id']);
    }

    /**
     * Cascade : contrats (non annulés) du bien précisé, ou tous si aucun bien choisi.
     * $bienIdsAutorises restreint la liste à un périmètre déjà scopé, même logique que ci-dessus.
     */
    public function optionsContratsPour(?int $bienId = null, ?Collection $bienIdsAutorises = null): Collection
    {
        $query = Transaction::where('statut', '!=', 'annulee')->with('bien:id,nom');

        if ($bienIdsAutorises !== null) {
            $query->whereIn('bien_id', $bienIdsAutorises);
        }

        if ($bienId !== null) {
            $query->where('bien_id', $bienId);
        }

        return $query->latest('id')->get(['id', 'bien_id', 'type', 'statut']);
    }
}
