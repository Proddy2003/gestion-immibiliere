<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $data['user_id']       = Auth::id();
        $data['parking']       = $request->boolean('parking');
        $data['climatisation'] = $request->boolean('climatisation');
        $data['meuble']        = $request->boolean('meuble');
        $data['valide']        = false;
        $data['actif']         = true;
        $data['statut']        = 'libre';

        $bien = Bien::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $file) {
                $chemin = $file->store('biens', 'public');
                $bien->images()->create(['chemin' => $chemin, 'ordre' => $i + 1, 'principale' => $i === 0]);
            }
        }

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

        $bien->update($data);

        if ($request->hasFile('images')) {
            $ordre = $bien->images()->max('ordre') ?? 0;
            foreach ($request->file('images') as $file) {
                $chemin = $file->store('biens', 'public');
                $bien->images()->create(['chemin' => $chemin, 'ordre' => ++$ordre, 'principale' => false]);
            }
        }

        return redirect()->route('proprietaire.biens.index')
            ->with('success', 'Bien modifié avec succès.');
    }

    public function destroy(Bien $bien)
    {
        abort_if($bien->user_id !== Auth::id(), 403);
        $bien->delete();
        return redirect()->route('proprietaire.biens.index')
            ->with('success', 'Bien supprimé.');
    }
}
