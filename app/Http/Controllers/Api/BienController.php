<?php

namespace App\Http\Controllers\Api;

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

        match ($request->get('sort', 'recent')) {
            'prix_asc'  => $query->orderBy('prix', 'asc'),
            'prix_desc' => $query->orderBy('prix', 'desc'),
            default     => $query->latest(),
        };

        $biens = $query->paginate(10);

        // ✅ collect() pour convertir l'array en Collection
        return response()->json([
            'data'         => collect($biens->items())->map(fn($b) => $this->formatBien($b))->values(),
            'current_page' => $biens->currentPage(),
            'last_page'    => $biens->lastPage(),
            'total'        => $biens->total(),
        ]);
    }

    public function show($id)
    {
        $bien = Bien::with('images')->find($id);

        if (!$bien) {
            return response()->json(['message' => 'Bien introuvable'], 404);
        }

        $bien->increment('nb_vues');

        return response()->json($this->formatBien($bien, true));
    }

    private function formatBien(Bien $bien, bool $detail = false): array
    {
        $data = [
            'id'           => $bien->id,
            'reference'    => $bien->reference,
            'nom'          => $bien->nom,
            'type'         => $bien->type,
            'operation'    => $bien->operation,
            'prix'         => $bien->prix,
            'prix_label'   => $bien->prix_label,
            'ville'        => $bien->ville,
            'quartier'     => $bien->quartier,
            'surface'      => $bien->surface,
            'chambres'     => $bien->chambres,
            'salles_bain'  => $bien->salles_bain,
            'parking'      => $bien->parking,
            'climatisation'=> $bien->climatisation,
            'meuble'       => $bien->meuble,
            'statut'       => $bien->statut,
            'nb_vues'      => $bien->nb_vues,
            'images'       => $bien->images->map(fn($img) => [
                'id'         => $img->id,
                'url'        => $img->url,
                'principale' => $img->principale,
            ])->values(),
        ];

        if ($detail) {
            $data['adresse']     = $bien->adresse;
            $data['description'] = $bien->description;
            $data['created_at']  = $bien->created_at?->format('d/m/Y');
        }

        return $data;
    }
}
