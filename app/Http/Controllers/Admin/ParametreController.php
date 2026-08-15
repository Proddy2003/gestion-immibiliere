<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParametreAgence;
use Illuminate\Http\Request;

class ParametreController extends Controller
{
    public function edit()
    {
        $parametres = ParametreAgence::courant();

        return view('admin.parametres.edit', compact('parametres'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nom_agence'      => 'required|string|max:255',
            'email_contact'   => 'nullable|email|max:255',
            'telephone'       => 'nullable|string|max:20',
            'adresse'         => 'nullable|string|max:255',
            'ville'           => 'nullable|string|max:100',
            'taux_commission' => 'required|numeric|min:0|max:100',
            'description'     => 'nullable|string',
        ]);

        ParametreAgence::courant()->update($data);

        return back()->with('success', 'Paramètres mis à jour avec succès.');
    }
}
