<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\Depense;
use Illuminate\Http\Request;

class DepenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Depense::latest('date_depense');

        if ($request->filled('categorie')) $query->where('categorie', $request->categorie);

        $depenses = $query->paginate(15);

        $stats = [
            'total_mois' => Depense::whereRaw("EXTRACT(MONTH FROM date_depense) = EXTRACT(MONTH FROM NOW())")
                ->whereRaw("EXTRACT(YEAR FROM date_depense) = EXTRACT(YEAR FROM NOW())")
                ->sum('montant'),
            'total_general' => Depense::sum('montant'),
            'nombre'     => Depense::count(),
        ];

        return view('comptable.depenses.index', compact('depenses', 'stats'));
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
