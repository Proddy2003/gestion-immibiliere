<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withTrashed()->latest();

        if ($request->filled('role'))   $query->where('role', $request->role);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'ilike', "%{$q}%")
                    ->orWhere('prenom', 'ilike', "%{$q}%")
                    ->orWhere('email', 'ilike', "%{$q}%");
            });
        }

        $users = $query->paginate(15);

        $stats = [
            'total'       => User::count(),
            'clients'     => User::where('role', 'client')->count(),
            'proprios'    => User::where('role', 'proprietaire')->count(),
            'suspendus'   => User::onlyTrashed()->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|max:255|unique:users,email',
            'telephone' => 'nullable|string|max:20',
            'role'      => 'required|in:client,proprietaire,agent,comptable,admin',
            'password'  => ['required', 'confirmed', Password::defaults()],
        ]);

        $newUser = User::create([
            'nom'       => $data['nom'],
            'prenom'    => $data['prenom'],
            'email'     => $data['email'],
            'telephone' => $data['telephone'] ?? null,
            'role'      => $data['role'],
            'password'  => Hash::make($data['password']),
        ]);

        ActivityLog::log('Création', 'Utilisateur #' . $newUser->id . ' (' . $newUser->nom_complet . ')');

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'telephone' => 'nullable|string|max:20',
            'role'      => 'required|in:client,proprietaire,agent,comptable,admin',
            'password'  => ['nullable', 'confirmed', Password::defaults()],
        ]);

        abort_if(
            $user->id === auth()->id() && $data['role'] !== $user->role,
            403,
            'Vous ne pouvez pas modifier votre propre rôle.'
        );

        $labels = [
            'nom'       => 'nom',
            'prenom'    => 'prénom',
            'email'     => 'email',
            'telephone' => 'téléphone',
        ];

        $champsModifies = [];
        foreach ($labels as $champ => $label) {
            $nouvelleValeur = $data[$champ] ?? null;
            if ($user->{$champ} !== $nouvelleValeur) {
                $champsModifies[] = $label;
            }
        }

        $user->nom       = $data['nom'];
        $user->prenom    = $data['prenom'];
        $user->email     = $data['email'];
        $user->telephone = $data['telephone'] ?? null;
        $user->role      = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
            $champsModifies[] = 'mot de passe';
        }

        $user->save();

        if (!empty($champsModifies)) {
            $suffixe = count($champsModifies) > 1 ? ' modifiés' : ' modifié';
            ActivityLog::log('Modification', 'Utilisateur #' . $user->id . ' (' . $user->nom_complet . ') — ' . implode(', ', $champsModifies) . $suffixe);
        }

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur modifié avec succès.');
    }

    public function updateRole(Request $request, User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Vous ne pouvez pas modifier votre propre rôle.');

        $data = $request->validate([
            'role' => 'required|in:client,proprietaire,agent,comptable,admin',
        ]);

        $user->update(['role' => $data['role']]);

        ActivityLog::log('Changement de rôle', 'Utilisateur #' . $user->id . ' → ' . $data['role']);

        return back()->with('success', 'Rôle mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Vous ne pouvez pas suspendre votre propre compte.');

        $user->delete();

        ActivityLog::log('Suspension', 'Utilisateur #' . $user->id . ' (' . $user->nom_complet . ')');

        return back()->with('success', 'Compte suspendu.');
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        ActivityLog::log('Réactivation', 'Utilisateur #' . $user->id . ' (' . $user->nom_complet . ')');

        return back()->with('success', 'Compte réactivé.');
    }
}
