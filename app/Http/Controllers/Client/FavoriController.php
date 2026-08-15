<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Favori;
use Illuminate\Support\Facades\Auth;

class FavoriController extends Controller
{
    public function index()
    {
        $favorisBienIds = Favori::where('user_id', Auth::id())->pluck('bien_id');

        $favoris = Bien::with('images')
            ->whereIn('id', $favorisBienIds)
            ->latest()
            ->paginate(12);

        return view('client.favoris.index', compact('favoris'));
    }

    public function toggle(Bien $bien)
    {
        $userId = Auth::id();
        $favori = Favori::where('user_id', $userId)
            ->where('bien_id', $bien->id)
            ->first();

        if ($favori) {
            $favori->delete();
            $isFavori = false;
        } else {
            Favori::create([
                'user_id' => $userId,
                'bien_id' => $bien->id,
            ]);
            $isFavori = true;
        }

        if (request()->expectsJson()) {
            return response()->json(['favori' => $isFavori]);
        }

        return back()->with('success', $isFavori ? 'Ajouté aux favoris ❤️' : 'Retiré des favoris');
    }
}
