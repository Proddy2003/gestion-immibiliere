<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reversement;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class ReversementController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Reversement::with(['proprietaire', 'comptable'])->latest();

        if ($request->filled('statut'))          $query->where('statut', $request->statut);
        if ($request->filled('proprietaire_id')) $query->where('proprietaire_id', $request->proprietaire_id);

        // Période optionnelle (P4C), date de référence Reversement = date_execution (P2A),
        // uniquement pertinente pour un reversement 'effectue'. Un 'en_attente' n'a jamais de
        // date_execution : whereNotNull + whereBetween l'exclut naturellement, sans avoir besoin
        // de forcer statut=effectue explicitement — même règle qu'en P2/P3.
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereNotNull('date_execution')->whereBetween('date_execution', [$periode['debut'], $periode['fin']]);
        }

        $reversements = $query->paginate(15)->withQueryString();

        $stats = [
            'en_attente'  => Reversement::where('statut', 'en_attente')->count(),
            'total_du'    => Reversement::where('statut', 'en_attente')->sum('montant'),
            'total_verse' => Reversement::where('statut', 'effectue')->sum('montant'),
        ];

        $proprietaires = $filters->optionsProprietaires();

        return view('admin.reversements.index', compact('reversements', 'stats', 'proprietaires', 'periode'));
    }
}
