<?php

namespace Database\Seeders;

use App\Models\Bien;
use App\Models\Depense;
use App\Models\Favori;
use App\Models\Paiement;
use App\Models\Reversement;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Visite;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Créer les comptes de test ──────────────────────
        $agent = User::create([
            'nom'       => 'DEMBI',
            'prenom'    => 'Adorand',
            'email'     => 'agent@jappoimmo.sn',
            'telephone' => '77 000 00 01',
            'role'      => 'agent',
            'password'  => Hash::make('password'),
        ]);

        $comptable = User::create([
            'nom'       => 'FAYE',
            'prenom'    => 'Comptable',
            'email'     => 'comptable@jappoimmo.sn',
            'telephone' => '77 000 00 05',
            'role'      => 'comptable',
            'password'  => Hash::make('password'),
        ]);

        $proprio = User::create([
            'nom'       => 'DIAGNE',
            'prenom'    => 'Paul',
            'email'     => 'proprio@jappoimmo.sn',
            'telephone' => '77 000 00 02',
            'role'      => 'proprietaire',
            'password'  => Hash::make('password'),
        ]);

        $client = User::create([
            'nom'       => 'NSIMBA',
            'prenom'    => 'Proddy',
            'email'     => 'client@jappoimmo.sn',
            'telephone' => '78 834 25 27',
            'role'      => 'client',
            'password'  => Hash::make('password'),
        ]);

        $client2 = User::create([
            'nom'       => 'FALL',
            'prenom'    => 'Aminata',
            'email'     => 'aminata@jappoimmo.sn',
            'telephone' => '76 000 00 04',
            'role'      => 'client',
            'password'  => Hash::make('password'),
        ]);

        // ── 2. Créer les biens ────────────────────────────────
        $biens = [
            [
                'nom'         => 'Appartement F3 Moderne Plateau',
                'type'        => 'appartement',
                'operation'   => 'location',
                'prix'        => 350000,
                'ville'       => 'Dakar',
                'quartier'    => 'Plateau',
                'surface'     => 85,
                'chambres'    => 3,
                'salles_bain' => 2,
                'etage'       => 3,
                'climatisation' => true,
                'parking'     => true,
                'statut'      => 'libre',
                'valide'      => true,
                'description' => 'Bel appartement F3 entièrement rénové situé au cœur du Plateau. Lumineux, cuisine équipée, salon spacieux. Immeuble sécurisé avec gardien 24h/24.',
            ],
            [
                'nom'         => 'Villa 4 Chambres Thiès Centre',
                'type'        => 'villa',
                'operation'   => 'vente',
                'prix'        => 85000000,
                'ville'       => 'Thiès',
                'quartier'    => 'Centre',
                'surface'     => 250,
                'chambres'    => 4,
                'salles_bain' => 3,
                'parking'     => true,
                'climatisation' => true,
                'meuble'      => false,
                'statut'      => 'sous_compromis',
                'valide'      => true,
                'description' => 'Magnifique villa avec jardin, 4 chambres, 3 salles de bain, garage double. Quartier résidentiel calme.',
            ],
            [
                'nom'         => 'Terrain Titré 500m² Saly',
                'type'        => 'terrain',
                'operation'   => 'vente',
                'prix'        => 12000000,
                'ville'       => 'Mbour',
                'quartier'    => 'Saly',
                'surface'     => 500,
                'statut'      => 'libre',
                'valide'      => true,
                'description' => 'Terrain viabilisé avec titre foncier. Idéal pour construction villa ou investissement. Zone résidentielle en plein développement.',
            ],
            [
                'nom'         => 'Appartement F2 Yoff Plage',
                'type'        => 'appartement',
                'operation'   => 'location',
                'prix'        => 250000,
                'ville'       => 'Dakar',
                'quartier'    => 'Yoff',
                'surface'     => 60,
                'chambres'    => 2,
                'salles_bain' => 1,
                'etage'       => 2,
                'climatisation' => true,
                'statut'      => 'libre',
                'valide'      => true,
                'description' => 'Appartement F2 avec vue dégagée, proche de la plage de Yoff. Idéal pour couple ou petite famille.',
            ],
            [
                'nom'         => 'Bureau 80m² Mermoz',
                'type'        => 'bureau',
                'operation'   => 'location',
                'prix'        => 500000,
                'ville'       => 'Dakar',
                'quartier'    => 'Mermoz',
                'surface'     => 80,
                'parking'     => true,
                'climatisation' => true,
                'statut'      => 'libre',
                'valide'      => true,
                'description' => 'Espace bureau moderne 80m², climatisé, parking, salle de réunion, connexion fibre. Immeuble professionnel.',
            ],
            [
                'nom'         => 'Villa Duplex Almadies',
                'type'        => 'villa',
                'operation'   => 'vente',
                'prix'        => 150000000,
                'ville'       => 'Dakar',
                'quartier'    => 'Almadies',
                'surface'     => 400,
                'chambres'    => 5,
                'salles_bain' => 4,
                'parking'     => true,
                'climatisation' => true,
                'meuble'      => true,
                'statut'      => 'libre',
                'valide'      => true,
                'description' => 'Luxueux duplex aux Almadies, vue mer partielle, piscine, jardin tropical, 5 chambres toutes en suite.',
            ],
        ];

        $bienObjects = [];
        foreach ($biens as $data) {
            $bienObjects[] = $proprio->biens()->create($data);
        }

        // ── 3. Créer des visites ──────────────────────────────
        $visite1 = Visite::create([
            'bien_id'        => $bienObjects[0]->id,
            'client_id'      => $client->id,
            'agent_id'       => $agent->id,
            'date_souhaitee' => now()->addDays(2)->setHour(10),
            'statut'         => 'en_attente',
            'message'        => 'Bonjour, je suis intéressé par cet appartement.',
        ]);

        $visite2 = Visite::create([
            'bien_id'        => $bienObjects[1]->id,
            'client_id'      => $client->id,
            'agent_id'       => $agent->id,
            'date_souhaitee' => now()->addDays(3)->setHour(14),
            'date_confirmee' => now()->addDays(3)->setHour(14),
            'statut'         => 'confirmee',
            'message'        => 'Très intéressé par cette villa pour achat.',
        ]);

        $visite3 = Visite::create([
            'bien_id'        => $bienObjects[2]->id,
            'client_id'      => $client2->id,
            'agent_id'       => $agent->id,
            'date_souhaitee' => now()->subDays(5)->setHour(9),
            'date_confirmee' => now()->subDays(5)->setHour(9),
            'statut'         => 'dossier_en_cours',
            'message'        => 'Je voudrais acheter ce terrain.',
        ]);

        // ── 4. Transaction + Paiement sample ─────────────────
        $transaction = Transaction::create([
            'visite_id'        => $visite3->id,
            'bien_id'          => $bienObjects[2]->id,
            'client_id'        => $client2->id,
            'agent_id'         => $agent->id,
            'type'             => 'vente',
            'montant'          => 12000000,
            'commission'       => 600000,
            'date_transaction' => now(),
            'statut'           => 'en_cours',
        ]);

        Paiement::create([
            'client_id'      => $client2->id,
            'bien_id'        => $bienObjects[2]->id,
            'visite_id'      => $visite3->id,
            'transaction_id' => $transaction->id,
            'agent_id'       => $agent->id,
            'type_frais'     => 'frais_dossier',
            'montant'        => 25000,
            'mode_paiement'  => 'wave',
            'statut'         => 'valide',
            'date_paiement'  => now(),
        ]);

        Paiement::create([
            'client_id'     => $client->id,
            'bien_id'       => $bienObjects[0]->id,
            'visite_id'     => $visite1->id,
            'agent_id'      => $agent->id,
            'type_frais'    => 'frais_visite',
            'montant'       => 5000,
            'mode_paiement' => 'especes',
            'statut'        => 'en_attente',
            'date_paiement' => now(),
        ]);

        // ── 5. Favoris ────────────────────────────────────────
        Favori::create(['user_id' => $client->id, 'bien_id' => $bienObjects[0]->id]);
        Favori::create(['user_id' => $client->id, 'bien_id' => $bienObjects[1]->id]);
        Favori::create(['user_id' => $client->id, 'bien_id' => $bienObjects[5]->id]);

        // ── 6. Dépenses + reversement (comptable) ─────────────
        Depense::create([
            'comptable_id' => $comptable->id,
            'libelle'      => 'Loyer bureau août',
            'categorie'    => 'loyer_bureau',
            'montant'      => 300000,
            'date_depense' => now(),
        ]);

        Depense::create([
            'comptable_id' => $comptable->id,
            'libelle'      => 'Campagne publicitaire Facebook',
            'categorie'    => 'marketing',
            'montant'      => 75000,
            'date_depense' => now()->subDays(3),
        ]);

        Reversement::create([
            'proprietaire_id' => $proprio->id,
            'montant'         => 315000,
            'periode_debut'   => now()->startOfMonth(),
            'periode_fin'     => now()->endOfMonth(),
            'statut'          => 'en_attente',
        ]);

        $this->command->info('✅ Seed terminé !');
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe'],
            [
                ['Agent',        'agent@jappoimmo.sn',      'password'],
                ['Comptable',    'comptable@jappoimmo.sn',  'password'],
                ['Propriétaire', 'proprio@jappoimmo.sn',    'password'],
                ['Client',       'client@jappoimmo.sn',     'password'],
            ]
        );
    }
}
