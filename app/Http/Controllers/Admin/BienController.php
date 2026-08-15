<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use Illuminate\Http\Request;

class BienController extends Controller
{
    public function index(Request $request)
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
        if ($request->filled('type'))   $query->where('type', $request->type);
        if ($request->filled('statut')) {
            if ($request->statut === 'inactif') {
                $query->whereRaw('"actif" = false');
            } else {
                $query->whereRaw('"actif" = true');
            }
        }

        $biens = $query->paginate(15);

        $stats = [
            'total'    => Bien::count(),
            'actifs'   => Bien::whereRaw('"actif" = true')->count(),
            'inactifs' => Bien::whereRaw('"actif" = false')->count(),
            'a_valider'=> Bien::whereRaw('"valide" = false')->count(),
        ];

        return view('admin.biens.index', compact('biens', 'stats'));
    }

    public function toggleActif(Bien $bien)
    {
        $bien->update(['actif' => ! $bien->actif]);

        return back()->with('success', $bien->actif ? 'Bien réactivé.' : 'Bien désactivé.');
    }

    public function destroy(Bien $bien)
    {
        $bien->delete();

        return back()->with('success', 'Bien supprimé.');
    }
}
