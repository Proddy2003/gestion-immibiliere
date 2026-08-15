<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MessageContact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'       => 'required|string|max:100',
            'email'     => 'required|email|max:255',
            'sujet'     => 'required|string|max:150',
            'message'   => 'required|string|max:2000',
        ]);

        MessageContact::create([
            'nom'     => $data['nom'],
            'email'   => $data['email'],
            'message' => "Sujet : {$data['sujet']}\n\n{$data['message']}",
        ]);

        return back()->with('success', 'Votre message a bien été envoyé. Nous vous répondrons sous 24h.');
    }
}
