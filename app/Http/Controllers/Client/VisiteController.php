<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Visite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisiteController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $visites = Visite::with('bien')
            ->where('client_id', $user->id)
            ->latest()
            ->paginate(10);

        $stats = [
            'en_attente' => Visite::where('client_id', $user->id)->where('statut', 'en_attente')->count(),
            'confirmee'  => Visite::where('client_id', $user->id)->where('statut', 'confirmee')->count(),
            'finalisee'  => Visite::where('client_id', $user->id)->where('statut', 'finalisee')->count(),
            'annulee'    => Visite::where('client_id', $user->id)->where('statut', 'annulee')->count(),
        ];

        return view('client.visites.index', compact('visites', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bien_id'       => 'required|exists:biens,id',
            'date_souhaitee'=> 'required|date|after:now',
            'message'       => 'nullable|string|max:500',
        ]);

        $bien = Bien::findOrFail($request->bien_id);
        abort_if($bien->statut_validation !== 'valide', 422, 'Ce bien n\'est plus disponible à la visite.');

        // Vérifier si une visite en attente existe déjà
        $existe = Visite::where('client_id', Auth::id())
            ->where('bien_id', $request->bien_id)
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->exists();

        if ($existe) {
            return back()->with('error', 'Vous avez déjà une visite en cours pour ce bien.');
        }

        Visite::create([
            'client_id'      => Auth::id(),
            'bien_id'        => $request->bien_id,
            'date_souhaitee' => $request->date_souhaitee,
            'message'        => $request->message,
            'statut'         => 'en_attente',
        ]);

        return back()->with('success', 'Demande de visite envoyée ! Un agent vous contactera sous 24h.');
    }

    public function destroy(Visite $visite)
    {
        abort_if($visite->client_id !== Auth::id(), 403);
        abort_if(in_array($visite->statut, ['finalisee', 'annulee']), 422, 'Cette visite ne peut plus être annulée.');

        $visite->update(['statut' => 'annulee']);

        return back()->with('success', 'Visite annulée.');
    }
}
