<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class VisiteController extends Controller
{
    // Deux visites confirmées à moins d'une heure d'écart, pour le même agent
    // ou le même bien, sont considérées comme étant sur le même créneau.
    private const FENETRE_CONFLIT_MINUTES = 60;

    public function index(Request $request, FilterService $filters)
    {
        $query = Visite::with(['client', 'bien', 'agent'])->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        // Date demandée (date_souhaitee) : jour exact, distinct de la période ci-dessous
        // (date_confirmee, en plage) — les deux sont cumulatifs, jamais contradictoires.
        if ($request->filled('date')) {
            $query->whereRaw('"date_souhaitee"::date = ?', [$request->date]);
        }
        if ($request->filled('bien_id'))   $query->where('bien_id', $request->bien_id);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);

        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereNotNull('date_confirmee')->whereBetween('date_confirmee', [$periode['debut'], $periode['fin']]);
        }

        $visites = $query->paginate(15)->withQueryString();

        $stats = [
            'en_attente' => Visite::where('statut', 'en_attente')->count(),
            'confirmee'  => Visite::where('statut', 'confirmee')->count(),
            'finalisee'  => Visite::where('statut', 'finalisee')->count(),
            'annulee'    => Visite::where('statut', 'annulee')->count(),
        ];

        $biens   = $filters->optionsBiensPour();
        $clients = $filters->optionsClients();

        return view('agent.visites.index', compact('visites', 'stats', 'biens', 'clients', 'periode'));
    }

    public function confirmer(Request $request, Visite $visite)
    {
        abort_if($visite->statut !== 'en_attente', 422, 'Seule une visite en attente peut être confirmée.');
        abort_if($visite->bien->statut_validation !== 'valide', 422, 'Ce bien n\'est plus disponible, la visite ne peut pas être confirmée.');

        $data = $request->validate([
            'date_confirmee' => 'required|date',
        ]);

        $dateConfirmee = Carbon::parse($data['date_confirmee']);
        $debut = $dateConfirmee->copy()->subMinutes(self::FENETRE_CONFLIT_MINUTES);
        $fin   = $dateConfirmee->copy()->addMinutes(self::FENETRE_CONFLIT_MINUTES);

        $conflitAgent = Visite::where('agent_id', auth()->id())
            ->where('statut', 'confirmee')
            ->where('id', '!=', $visite->id)
            ->whereBetween('date_confirmee', [$debut, $fin])
            ->exists();

        if ($conflitAgent) {
            return back()->with('error', 'Vous avez déjà une visite confirmée à ce créneau.');
        }

        $conflitBien = Visite::where('bien_id', $visite->bien_id)
            ->where('statut', 'confirmee')
            ->where('id', '!=', $visite->id)
            ->whereBetween('date_confirmee', [$debut, $fin])
            ->exists();

        if ($conflitBien) {
            return back()->with('error', 'Ce bien a déjà une visite confirmée à ce créneau.');
        }

        $visite->update([
            'statut'         => 'confirmee',
            'agent_id'       => auth()->id(),
            'date_confirmee' => $dateConfirmee,
        ]);

        return back()->with('success', 'Visite confirmée pour le ' . $dateConfirmee->format('d/m/Y à H:i') . '.');
    }

    public function finaliser(Visite $visite)
    {
        abort_if($visite->statut !== 'confirmee', 422, 'Seule une visite confirmée peut être finalisée.');

        $visite->update(['statut' => 'finalisee']);
        return back()->with('success', 'Visite finalisée.');
    }

    public function annuler(Visite $visite)
    {
        abort_if(in_array($visite->statut, ['finalisee', 'annulee']), 422, 'Cette visite ne peut plus être annulée.');

        $visite->update(['statut' => 'annulee']);
        return back()->with('success', 'Visite annulée.');
    }

    public function destroy(Visite $visite)
    {
        $visite->delete();
        return back()->with('success', 'Visite supprimée.');
    }

    // Méthode PDF (placeholder)
    public function bonVisite(Visite $visite)
    {
        return back()->with('success', 'Fonctionnalité PDF bientôt disponible.');
    }
}
