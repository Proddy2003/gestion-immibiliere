<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    private string $systemPrompt = "Tu es l'assistant IA de JappoImmo, une plateforme immobilière au Sénégal.

Ton rôle :
- Aider les utilisateurs à trouver des biens immobiliers (appartements, villas, terrains, bureaux, commerces)
- Répondre aux questions sur les processus de location et vente
- Guider les clients, propriétaires, agents et comptables sur l'utilisation de la plateforme
- Donner des conseils immobiliers adaptés au marché sénégalais

Services JappoImmo :
- Annonces de biens vérifiés à Dakar et dans tout le Sénégal
- Système de demande de visite en ligne
- Gestion des favoris
- Application mobile Flutter disponible
- 4 types de comptes : Client, Propriétaire, Agent, Comptable

Processus de visite : Le client demande une visite → L'agent confirme → La visite est planifiée
Processus financier : Le comptable gère les paiements, dépenses et reversements aux propriétaires

Réponds toujours en français, de manière concise, amicale et professionnelle.
Limite tes réponses à 3-4 phrases maximum sauf si nécessaire.";

    public function chat(Request $request)
    {
        $request->validate([
            'messages' => 'required|array|max:20',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:2000',
        ]);

        $apiKey = config('services.anthropic.key');

        if (!$apiKey) {
            return response()->json(['error' => 'Clé API non configurée'], 500);
        }

        try {
            $response = Http::withHeaders([
                'x-api-key'         => $apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->post('https://api.anthropic.com/v1/messages', [
                'model'      => 'claude-haiku-4-5-20251001',
                'max_tokens' => 600,
                'system'     => $this->systemPrompt,
                'messages'   => $request->messages,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'reply' => $data['content'][0]['text'] ?? 'Désolé, je ne peux pas répondre pour le moment.'
                ]);
            }

            return response()->json(['error' => 'Erreur API'], 500);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }
}
