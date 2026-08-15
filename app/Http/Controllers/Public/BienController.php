<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use Illuminate\Http\Request;

class BienController extends Controller
{
    public function index(Request $request)
    {
        $query = Bien::with('images')
            ->where('statut', 'libre')
            ->whereRaw('"valide" = true')
            ->whereRaw('"actif" = true');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'ilike', "%{$q}%")
                    ->orWhere('ville', 'ilike', "%{$q}%")
                    ->orWhere('quartier', 'ilike', "%{$q}%")
                    ->orWhere('reference', 'ilike', "%{$q}%");
            });
        }

        if ($request->filled('type'))      $query->where('type', $request->type);
        if ($request->filled('operation')) $query->where('operation', $request->operation);
        if ($request->filled('prix_max'))  $query->where('prix', '<=', $request->prix_max);

        match ($request->sort) {
            'prix_asc'  => $query->orderBy('prix', 'asc'),
            'prix_desc' => $query->orderBy('prix', 'desc'),
            default     => $query->latest(),
        };

        $biens = $query->paginate(9);

        return view('public.biens.index', compact('biens'));
    }

    public function show(Bien $bien)
    {
        $bien->load('images');

        $bien->increment('nb_vues');

        $biensSimilaires = Bien::with('images')
            ->where('statut', 'libre')
            ->whereRaw('"valide" = true')
            ->whereRaw('"actif" = true')
            ->where('type', $bien->type)
            ->where('id', '!=', $bien->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.biens.show', compact('bien', 'biensSimilaires'));
    }
}
