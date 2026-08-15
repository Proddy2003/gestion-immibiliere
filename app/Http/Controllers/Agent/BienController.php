<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\ImageBien;
use App\Models\User;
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

        $biens = $query->paginate(15);
        return view('agent.biens.index', compact('biens'));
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

        $data['parking']       = $request->boolean('parking');
        $data['climatisation'] = $request->boolean('climatisation');
        $data['meuble']        = $request->boolean('meuble');
        $data['valide']        = $request->boolean('valide');
        $data['actif']         = $request->boolean('actif', true);
        $data['statut']        = $request->statut ?? 'libre';

        $bien = Bien::create($data);
        $this->handleImages($request, $bien);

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
        $data['valide']        = $request->boolean('valide');
        $data['actif']         = $request->boolean('actif', true);
        $data['statut']        = $request->statut ?? $bien->statut;

        $bien->update($data);
        $this->handleImages($request, $bien);

        return redirect()->route('agent.biens.index')
            ->with('success', 'Bien modifié avec succès.');
    }

    public function destroy(Bien $bien)
    {
        $bien->delete();
        return redirect()->route('agent.biens.index')
            ->with('success', 'Bien supprimé.');
    }

    public function valider(Bien $bien)
    {
        $bien->update(['valide' => true, 'actif' => true]);
        return back()->with('success', 'Bien validé et publié.');
    }

    public function imageDestroy(ImageBien $image)
    {
        Storage::disk('public')->delete($image->chemin);
        $image->delete();
        return back()->with('success', 'Image supprimée.');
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
