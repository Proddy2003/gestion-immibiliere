<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Bien;
use App\Models\ImageBien;
use App\Models\User;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BienController extends Controller
{
    public function index(Request $request)
    {
        $query = Bien::with('images')->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'ilike', "%{$q}%")
                    ->orWhere('ville', 'ilike', "%{$q}%")
                    ->orWhere('reference', 'ilike', "%{$q}%");
            });
        }
        if ($request->filled('type'))      $query->where('type', $request->type);
        if ($request->filled('operation')) $query->where('operation', $request->operation);
        if ($request->filled('statut'))    $query->where('statut', $request->statut);

        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('created_at', [$periode['debut'], $periode['fin']]);
        }

        $biens = $query->paginate(15)->withQueryString();
        return view('agent.biens.index', compact('biens', 'periode'));
    }

    public function create()
    {
        $proprietaires = User::where('role', 'proprietaire')->get();
        // ✅ Pointe vers create.blade.php qui étend layouts.dashboard
        return view('agent.biens.create', compact('proprietaires'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'         => 'required|string|max:255',
            'type'        => 'required|in:appartement,villa,terrain,commerce,bureau',
            'operation'   => 'required|in:location,vente',
            'prix'        => 'required|numeric|min:0',
            'ville'       => 'required|string|max:100',
            'quartier'    => 'nullable|string|max:100',
            'adresse'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'surface'     => 'nullable|numeric|min:0',
            'chambres'    => 'nullable|integer|min:0',
            'salles_bain' => 'nullable|integer|min:0',
            'etage'       => 'nullable|integer|min:0',
            'user_id'     => 'nullable|exists:users,id',
            'images.*'    => 'nullable|image|max:5120',
        ]);

        $data['parking']           = $request->boolean('parking');
        $data['climatisation']     = $request->boolean('climatisation');
        $data['meuble']            = $request->boolean('meuble');
        $data['statut']            = $request->statut ?? 'libre';
        // Un bien créé directement par un agent est déjà contrôlé : validé d'office.
        $data['statut_validation'] = 'valide';

        $bien = Bien::create($data);
        $this->handleImages($request, $bien);

        ActivityLog::log('Création', 'Bien #' . $bien->id . ' (' . $bien->nom . ')');

        return redirect()->route('agent.biens.index')
            ->with('success', 'Bien créé avec succès.');
    }

    public function edit(Bien $bien)
    {
        $bien->load('images');
        $proprietaires = User::where('role', 'proprietaire')->get();
        // ✅ Pointe vers edit.blade.php qui étend layouts.dashboard
        return view('agent.biens.edit', compact('bien', 'proprietaires'));
    }

    public function update(Request $request, Bien $bien)
    {
        $data = $request->validate([
            'nom'         => 'required|string|max:255',
            'type'        => 'required|in:appartement,villa,terrain,commerce,bureau',
            'operation'   => 'required|in:location,vente',
            'prix'        => 'required|numeric|min:0',
            'ville'       => 'required|string|max:100',
            'quartier'    => 'nullable|string|max:100',
            'adresse'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'surface'     => 'nullable|numeric|min:0',
            'chambres'    => 'nullable|integer|min:0',
            'salles_bain' => 'nullable|integer|min:0',
            'etage'       => 'nullable|integer|min:0',
            'user_id'     => 'nullable|exists:users,id',
            'images.*'    => 'nullable|image|max:5120',
        ]);

        $data['parking']       = $request->boolean('parking');
        $data['climatisation'] = $request->boolean('climatisation');
        $data['meuble']        = $request->boolean('meuble');

        // Un contrat en cours ou finalisé gouverne le statut d'occupation : impossible de le
        // contredire manuellement depuis le formulaire (ex. repasser "libre" un bien vendu).
        if ($transaction = $bien->transactionActive()) {
            $data['statut'] = $transaction->type === 'vente' ? 'vendu_loue' : 'occupe';
        } else {
            $data['statut'] = $request->statut ?? $bien->statut;
        }

        $champsModifies = $this->champsModifies($bien, $data);
        if ($request->hasFile('images')) {
            $champsModifies[] = 'photos';
        }

        $bien->update($data);
        $this->handleImages($request, $bien);

        if (!empty($champsModifies)) {
            $suffixe = count($champsModifies) > 1 ? ' modifiés' : ' modifié';
            ActivityLog::log('Modification', 'Bien #' . $bien->id . ' (' . $bien->nom . ') — ' . implode(', ', $champsModifies) . $suffixe);
        }

        return redirect()->route('agent.biens.index')
            ->with('success', 'Bien modifié avec succès.');
    }

    private function champsModifies(Bien $bien, array $data): array
    {
        $labels = [
            'nom' => 'nom', 'type' => 'type', 'operation' => 'opération', 'prix' => 'prix',
            'ville' => 'ville', 'quartier' => 'quartier', 'adresse' => 'adresse',
            'description' => 'description', 'surface' => 'surface', 'chambres' => 'chambres',
            'salles_bain' => 'salles de bain', 'etage' => 'étage', 'parking' => 'parking',
            'climatisation' => 'climatisation', 'meuble' => 'meublé', 'statut' => 'statut',
        ];

        $modifies = [];
        foreach ($labels as $champ => $label) {
            if (array_key_exists($champ, $data) && $bien->{$champ} != $data[$champ]) {
                $modifies[] = $label;
            }
        }

        return $modifies;
    }

    public function destroy(Bien $bien)
    {
        abort_if($bien->transactionActive(), 422, 'Ce bien possède un contrat actif et ne peut pas être supprimé.');

        $bien->delete();
        ActivityLog::log('Suppression', 'Bien #' . $bien->id . ' (' . $bien->nom . ')');
        return redirect()->route('agent.biens.index')
            ->with('success', 'Bien supprimé.');
    }

    public function valider(Bien $bien)
    {
        $bien->update(['statut_validation' => 'valide', 'motif_rejet' => null]);
        ActivityLog::log('Validation', 'Bien #' . $bien->id . ' (' . $bien->nom . ')');
        return back()->with('success', 'Bien validé et publié.');
    }

    public function rejeter(Request $request, Bien $bien)
    {
        $data = $request->validate([
            'motif_rejet' => 'required|string|max:500',
        ]);

        $bien->update([
            'statut_validation' => 'rejete',
            'motif_rejet'       => $data['motif_rejet'],
        ]);

        ActivityLog::log('Rejet', 'Bien #' . $bien->id . ' (' . $bien->nom . ') — ' . $data['motif_rejet']);

        return back()->with('success', 'Bien rejeté. Le propriétaire verra le motif.');
    }

    public function imageDestroy(ImageBien $image)
    {
        Storage::disk('public')->delete($image->chemin);
        $image->delete();
        return back()->with('success', 'Image supprimée.');
    }

    public function imagePrincipale(ImageBien $image)
    {
        $image->bien->images()->update(['principale' => false]);
        $image->update(['principale' => true]);

        return back()->with('success', 'Photo principale mise à jour.');
    }

    private function handleImages(Request $request, Bien $bien): void
    {
        if ($request->hasFile('images')) {
            $ordre = $bien->images()->max('ordre') ?? 0;
            foreach ($request->file('images') as $file) {
                $chemin = $file->store('biens', 'public');
                $isPrincipale = $bien->images()->count() === 0;
                $bien->images()->create([
                    'chemin'     => $chemin,
                    'ordre'      => ++$ordre,
                    'principale' => $isPrincipale,
                ]);
            }
        }
    }
}
