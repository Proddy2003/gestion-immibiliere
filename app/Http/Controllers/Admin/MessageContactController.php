<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageContact;

class MessageContactController extends Controller
{
    public function index()
    {
        $messages = MessageContact::latest()->paginate(15);

        $stats = [
            'total'   => MessageContact::count(),
            'non_lus' => MessageContact::where('lu', false)->count(),
        ];

        return view('admin.messages.index', compact('messages', 'stats'));
    }

    public function marquerLu(MessageContact $message)
    {
        $message->update(['lu' => true]);

        return back()->with('success', 'Message marqué comme lu.');
    }

    public function destroy(MessageContact $message)
    {
        $message->delete();

        return back()->with('success', 'Message supprimé.');
    }
}
