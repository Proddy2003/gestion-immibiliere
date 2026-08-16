<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Visite;
use Illuminate\Http\Request;

class VisiteController extends Controller
{
    // ── Mes visites ───────────────────────────
    public function index(Request $request)
    {
        $visites = Visite::with('bien')
            ->where('client_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn($v) => $this->formatVisite($v));

        return response()->json($visites);
    }

    // ── Demander une visite ───────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'bien_id'        => 'required|exists:biens,id',
            'date_souhaitee' => 'required|date|after:now',
            'message'        => 'nullable|string|max:500',
        ]);

        $bien = Bien::findOrFail($data['bien_id']);
        if ($bien->statut_validation !== 'valide') {
            return response()->json([
                'message' => 'Ce bien n\'est plus disponible à la visite.'
            ], 422);
        }

        // Vérifier si une visite existe déjà
        $existe = Visite::where('client_id', $request->user()->id)
            ->where('bien_id', $data['bien_id'])
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->exists();

        if ($existe) {
            return response()->json([
                'message' => 'Vous avez déjà une visite en cours pour ce bien.'
            ], 422);
        }

        $visite = Visite::create([
            'client_id'      => $request->user()->id,
            'bien_id'        => $data['bien_id'],
            'date_souhaitee' => $data['date_souhaitee'],
            'message'        => $data['message'] ?? null,
            'statut'         => 'en_attente',
        ]);

        $visite->load('bien');

        return response()->json([
            'message' => 'Demande de visite envoyée avec succès.',
            'visite'  => $this->formatVisite($visite),
        ], 201);
    }

    // ── Annuler une visite ────────────────────
    public function destroy(Request $request, $id)
    {
        $visite = Visite::where('id', $id)
            ->where('client_id', $request->user()->id)
            ->first();

        if (!$visite) {
            return response()->json(['message' => 'Visite introuvable'], 404);
        }

        if (in_array($visite->statut, ['finalisee', 'annulee'])) {
            return response()->json(['message' => 'Cette visite ne peut plus être annulée.'], 422);
        }

        $visite->update(['statut' => 'annulee']);

        return response()->json(['message' => 'Visite annulée.']);
    }

    // ── Format réponse ────────────────────────
    private function formatVisite(Visite $visite): array
    {
        return [
            'id'             => $visite->id,
            'bien_id'        => $visite->bien_id,
            'date_souhaitee' => $visite->date_souhaitee,
            'statut'         => $visite->statut,
            'message'        => $visite->message,
            'bien'           => $visite->bien ? [
                'id'    => $visite->bien->id,
                'nom'   => $visite->bien->nom,
                'ville' => $visite->bien->ville,
            ] : null,
        ];
    }
}
