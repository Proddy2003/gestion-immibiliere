<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favori;
use App\Models\Bien;
use Illuminate\Http\Request;

class FavoriController extends Controller
{
    // ── Toggle favori ─────────────────────────
    public function toggle(Request $request, $bienId)
    {
        $bien = Bien::find($bienId);
        if (!$bien) {
            return response()->json(['message' => 'Bien introuvable'], 404);
        }

        $userId  = $request->user()->id;
        $favori  = Favori::where('user_id', $userId)->where('bien_id', $bienId)->first();

        if ($favori) {
            $favori->delete();
            return response()->json(['favori' => false, 'message' => 'Retiré des favoris']);
        }

        Favori::create(['user_id' => $userId, 'bien_id' => $bienId]);
        return response()->json(['favori' => true, 'message' => 'Ajouté aux favoris']);
    }

    // ── Liste des favoris ─────────────────────
    public function index(Request $request)
    {
        $favoriIds = Favori::where('user_id', $request->user()->id)->pluck('bien_id');

        $biens = Bien::with('images')
            ->whereIn('id', $favoriIds)
            ->get()
            ->map(fn($b) => [
                'id'        => $b->id,
                'nom'       => $b->nom,
                'type'      => $b->type,
                'operation' => $b->operation,
                'prix'      => $b->prix,
                'prix_label'=> $b->prix_label,
                'ville'     => $b->ville,
                'statut'    => $b->statut,
                'images'    => $b->images->map(fn($img) => ['url' => $img->url]),
            ]);

        return response()->json($biens);
    }
}
