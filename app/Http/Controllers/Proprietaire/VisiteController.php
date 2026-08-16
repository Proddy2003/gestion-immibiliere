<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisiteController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        // Scope de sécurité en tête de requête : uniquement les biens du propriétaire connecté.
        // Tout filtre ajouté ensuite s'AND-combine avec ce scope, donc un bien_id forgé
        // pointant vers un autre propriétaire ne peut jamais renvoyer de résultat.
        $query = Visite::with(['client', 'bien', 'agent'])
            ->whereHas('bien', fn ($q) => $q->where('user_id', Auth::id()));

        if ($request->filled('statut'))  $query->where('statut', $request->statut);
        if ($request->filled('bien_id')) $query->where('bien_id', $request->bien_id);

        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereNotNull('date_confirmee')->whereBetween('date_confirmee', [$periode['debut'], $periode['fin']]);
        }

        $visites = $query->latest()->paginate(10)->withQueryString();

        $biens = $filters->optionsBiensPour(Auth::id());

        return view('proprietaire.visites.index', compact('visites', 'biens', 'periode'));
    }
}
