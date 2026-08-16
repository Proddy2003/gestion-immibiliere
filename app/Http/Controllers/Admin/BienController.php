<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Bien;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class BienController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Bien::with(['images', 'proprietaire'])->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'ilike', "%{$q}%")
                    ->orWhere('ville', 'ilike', "%{$q}%")
                    ->orWhere('reference', 'ilike', "%{$q}%");
            });
        }
        if ($request->filled('type'))            $query->where('type', $request->type);
        if ($request->filled('statut'))          $query->where('statut_validation', $request->statut);
        if ($request->filled('proprietaire_id')) $query->where('user_id', $request->proprietaire_id);

        // Période optionnelle (P4C) : aucun filtre par défaut sur une liste, contrairement aux
        // dashboards. Date de référence Bien = created_at (P2A), inchangée.
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('created_at', [$periode['debut'], $periode['fin']]);
        }

        $biens = $query->paginate(15)->withQueryString();

        $stats = [
            'total'      => Bien::count(),
            'valides'    => Bien::where('statut_validation', 'valide')->count(),
            'a_valider'  => Bien::where('statut_validation', 'en_attente')->count(),
            'rejetes'    => Bien::where('statut_validation', 'rejete')->count(),
        ];

        $proprietaires = $filters->optionsProprietaires();

        return view('admin.biens.index', compact('biens', 'stats', 'proprietaires', 'periode'));
    }

    public function toggleActif(Bien $bien)
    {
        abort_unless(in_array($bien->statut_validation, ['valide', 'desactive']), 422,
            "Ce bien n'est pas encore validé, il ne peut pas être activé/désactivé ici.");

        // L'admin garde le pouvoir de désactiver un bien même sous contrat actif (supervision) :
        // l'avertissement est affiché côté formulaire, pas bloqué côté serveur. On trace juste
        // le contexte pour que le journal explique pourquoi c'était un choix délibéré.
        $contratActif = $bien->transactionActive();

        $bien->update([
            'statut_validation' => $bien->statut_validation === 'valide' ? 'desactive' : 'valide',
        ]);

        $suffixe = $contratActif ? ' (contrat #' . $contratActif->id . ' actif au moment de la désactivation)' : '';

        ActivityLog::log(
            $bien->statut_validation === 'valide' ? 'Réactivation' : 'Désactivation',
            'Bien #' . $bien->id . ' (' . $bien->nom . ')' . ($bien->statut_validation === 'desactive' ? $suffixe : '')
        );

        return back()->with('success', $bien->statut_validation === 'valide' ? 'Bien réactivé.' : 'Bien désactivé.');
    }

    public function destroy(Bien $bien)
    {
        abort_if($bien->transactionActive(), 422, 'Ce bien possède un contrat actif et ne peut pas être supprimé.');

        $bien->delete();

        ActivityLog::log('Suppression', 'Bien #' . $bien->id . ' (' . $bien->nom . ')');

        return back()->with('success', 'Bien supprimé.');
    }
}
