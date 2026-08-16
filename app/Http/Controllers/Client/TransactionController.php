<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['bien', 'agent'])
            ->where('client_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('client.contrats.index', compact('transactions'));
    }

    public function document(Transaction $transaction)
    {
        abort_if($transaction->client_id !== Auth::id(), 403);

        $transaction->load(['bien.proprietaire', 'client', 'agent']);

        return view('pdf.contrat', compact('transaction'));
    }
}
