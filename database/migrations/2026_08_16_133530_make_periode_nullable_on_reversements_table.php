<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Les reversements sont désormais rattachés à un contrat plutôt qu'à une période
    // saisie à la main ; ces colonnes deviennent optionnelles (conservées pour l'historique).
    public function up(): void
    {
        DB::statement('ALTER TABLE reversements ALTER COLUMN periode_debut DROP NOT NULL');
        DB::statement('ALTER TABLE reversements ALTER COLUMN periode_fin DROP NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE reversements ALTER COLUMN periode_debut SET NOT NULL');
        DB::statement('ALTER TABLE reversements ALTER COLUMN periode_fin SET NOT NULL');
    }
};
