<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\Reversement;
use App\Models\User;
use Illuminate\Http\Request;

class ReversementController extends Controller
{
    public function index(Request $request)
    {
        $query = Reversement::with('proprietaire')->latest();

        if ($request->filled('statut')) $query->where('statut', $request->statut);

        $reversements = $query->paginate(15);

        $stats = [
            'en_attente' => Reversement::where('statut', 'en_attente')->count(),
            'total_du'   => Reversement::where('statut', 'en_attente')->sum('montant'),
            'total_verse'=> Reversement::where('statut', 'effectue')->sum('montant'),
        ];

        $proprietaires = User::where('role', 'proprietaire')->get();

        return view('comptable.reversements.index', compact('reversements', 'stats', 'proprietaires'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'proprietaire_id' => 'required|exists:users,id',
            'montant'         => 'required|numeric|min:0',
            'periode_debut'   => 'required|date',
            'periode_fin'     => 'required|date|after_or_equal:periode_debut',
            'notes'           => 'nullable|string',
        ]);

        Reversement::create($data + ['statut' => 'en_attente']);

        return redirect()->route('comptable.reversements.index')
            ->with('success', 'Reversement créé avec succès.');
    }

    public function marquerEffectue(Reversement $reversement)
    {
        $reversement->update([
            'statut'         => 'effectue',
            'comptable_id'   => auth()->id(),
            'date_versement' => now(),
        ]);

        return back()->with('success', 'Reversement marqué comme effectué.');
    }

    public function destroy(Reversement $reversement)
    {
        $reversement->delete();
        return back()->with('success', 'Reversement supprimé.');
    }
}
