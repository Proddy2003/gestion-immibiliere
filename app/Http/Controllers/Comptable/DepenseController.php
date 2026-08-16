<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\Depense;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class DepenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Depense::latest('date_depense');

        if ($request->filled('categorie')) $query->where('categorie', $request->categorie);

        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('date_depense', [$periode['debut'], $periode['fin']]);
        }

        $depenses = $query->paginate(15)->withQueryString();

        $stats = [
            'total_mois' => Depense::whereRaw("EXTRACT(MONTH FROM date_depense) = EXTRACT(MONTH FROM NOW())")
                ->whereRaw("EXTRACT(YEAR FROM date_depense) = EXTRACT(YEAR FROM NOW())")
                ->sum('montant'),
            'total_general' => Depense::sum('montant'),
            'nombre'     => Depense::count(),
        ];

        return view('comptable.depenses.index', compact('depenses', 'stats', 'periode'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle'      => 'required|string|max:255',
            'categorie'    => 'required|in:loyer_bureau,salaires,marketing,entretien,fournitures,autre',
            'montant'      => 'required|numeric|min:0',
            'date_depense' => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        Depense::create($data + ['comptable_id' => auth()->id()]);

        return redirect()->route('comptable.depenses.index')
            ->with('success', 'Dépense enregistrée avec succès.');
    }

    public function destroy(Depense $depense)
    {
        $depense->delete();
        return back()->with('success', 'Dépense supprimée.');
    }
}
