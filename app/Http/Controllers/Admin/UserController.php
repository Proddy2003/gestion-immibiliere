<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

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

    public function updateRole(Request $request, User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Vous ne pouvez pas modifier votre propre rôle.');

        $data = $request->validate([
            'role' => 'required|in:client,proprietaire,agent,comptable,admin',
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Rôle mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Vous ne pouvez pas suspendre votre propre compte.');

        $user->delete();

        return back()->with('success', 'Compte suspendu.');
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return back()->with('success', 'Compte réactivé.');
    }
}
