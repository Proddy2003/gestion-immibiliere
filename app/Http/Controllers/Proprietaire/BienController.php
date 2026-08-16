<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Bien;
use App\Models\ImageBien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BienController extends Controller
{
    public function index()
    {
        $biens = Bien::with('images')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);
        return view('proprietaire.biens.index', compact('biens'));
    }

    public function create()
    {
        return view('proprietaire.biens.form');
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
            'description' => 'nullable|string',
            'surface'     => 'nullable|numeric|min:0',
            'chambres'    => 'nullable|integer|min:0',
            'salles_bain' => 'nullable|integer|min:0',
            'etage'       => 'nullable|integer|min:0',
            'images.*'    => 'nullable|image|max:5120',
        ]);

        $data['user_id']           = Auth::id();
        $data['parking']           = $request->boolean('parking');
        $data['climatisation']     = $request->boolean('climatisation');
        $data['meuble']            = $request->boolean('meuble');
        $data['statut']            = 'libre';
        $data['statut_validation'] = 'en_attente';

        $bien = Bien::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $chemin = $file->store('biens', 'public');
                $bien->images()->create(['chemin' => $chemin, 'ordre' => $i + 1, 'principale' => $i === 0]);
            }
        }

        ActivityLog::log('Création', 'Bien #' . $bien->id . ' (' . $bien->nom . ')');

        return redirect()->route('proprietaire.biens.index')
            ->with('success', 'Bien ajouté ! Il sera visible après validation par un agent.');
    }

    public function edit(Bien $bien)
    {
        abort_if($bien->user_id !== Auth::id(), 403);
        $bien->load('images');
        return view('proprietaire.biens.form', compact('bien'));
    }

    public function update(Request $request, Bien $bien)
    {
        abort_if($bien->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'nom'         => 'required|string|max:255',
            'type'        => 'required|in:appartement,villa,terrain,commerce,bureau',
            'operation'   => 'required|in:location,vente',
            'prix'        => 'required|numeric|min:0',
            'ville'       => 'required|string|max:100',
            'quartier'    => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'surface'     => 'nullable|numeric|min:0',
            'chambres'    => 'nullable|integer|min:0',
            'salles_bain' => 'nullable|integer|min:0',
            'etage'       => 'nullable|integer|min:0',
            'images.*'    => 'nullable|image|max:5120',
        ]);

        $data['parking']       = $request->boolean('parking');
        $data['climatisation'] = $request->boolean('climatisation');
        $data['meuble']        = $request->boolean('meuble');

        // Une correction après un rejet renvoie automatiquement le bien en attente de contrôle.
        $etaitRejete = $bien->estRejete();
        if ($etaitRejete) {
            $data['statut_validation'] = 'en_attente';
            $data['motif_rejet']       = null;
        }

        $champsModifies = $this->champsModifies($bien, $data);
        if ($request->hasFile('images')) {
            $champsModifies[] = 'photos';
        }

        $bien->update($data);

        if ($request->hasFile('images')) {
            $ordre = $bien->images()->max('ordre') ?? 0;
            foreach ($request->file('images') as $file) {
                $chemin = $file->store('biens', 'public');
                $bien->images()->create(['chemin' => $chemin, 'ordre' => ++$ordre, 'principale' => false]);
            }
        }

        if (!empty($champsModifies)) {
            $suffixe = count($champsModifies) > 1 ? ' modifiés' : ' modifié';
            ActivityLog::log('Modification', 'Bien #' . $bien->id . ' (' . $bien->nom . ') — ' . implode(', ', $champsModifies) . $suffixe);
        }

        return redirect()->route('proprietaire.biens.index')
            ->with('success', $etaitRejete
                ? 'Bien corrigé et resoumis pour validation.'
                : 'Bien modifié avec succès.');
    }

    private function champsModifies(Bien $bien, array $data): array
    {
        $labels = [
            'nom' => 'nom', 'type' => 'type', 'operation' => 'opération', 'prix' => 'prix',
            'ville' => 'ville', 'quartier' => 'quartier', 'description' => 'description',
            'surface' => 'surface', 'chambres' => 'chambres', 'salles_bain' => 'salles de bain',
            'etage' => 'étage', 'parking' => 'parking', 'climatisation' => 'climatisation',
            'meuble' => 'meublé',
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
        abort_if($bien->user_id !== Auth::id(), 403);
        abort_if($bien->transactionActive(), 422, 'Ce bien possède un contrat actif et ne peut pas être supprimé.');

        $bien->delete();
        ActivityLog::log('Suppression', 'Bien #' . $bien->id . ' (' . $bien->nom . ')');
        return redirect()->route('proprietaire.biens.index')
            ->with('success', 'Bien supprimé.');
    }

    public function imageDestroy(ImageBien $image)
    {
        abort_if($image->bien->user_id !== Auth::id(), 403);

        Storage::disk('public')->delete($image->chemin);
        $image->delete();

        return back()->with('success', 'Photo supprimée.');
    }

    public function imagePrincipale(ImageBien $image)
    {
        abort_if($image->bien->user_id !== Auth::id(), 403);

        $image->bien->images()->update(['principale' => false]);
        $image->update(['principale' => true]);

        return back()->with('success', 'Photo principale mise à jour.');
    }
}
