<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('biens', 'statut_validation')) {
            return;
        }

        Schema::table('biens', function (Blueprint $table) {
            $table->enum('statut_validation', ['en_attente', 'valide', 'rejete', 'desactive'])
                ->default('en_attente')->after('statut');
            $table->text('motif_rejet')->nullable()->after('statut_validation');
        });

        // Reprend l'état actuel valide/actif dans le nouveau statut unique.
        DB::table('biens')->where('valide', true)->where('actif', true)->update(['statut_validation' => 'valide']);
        DB::table('biens')->where('valide', true)->where('actif', false)->update(['statut_validation' => 'desactive']);
        DB::table('biens')->where('valide', false)->update(['statut_validation' => 'en_attente']);

        Schema::table('biens', function (Blueprint $table) {
            $table->dropColumn(['valide', 'actif']);
        });
    }

    public function down(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            $table->boolean('valide')->default(false);
            $table->boolean('actif')->default(true);
        });

        DB::table('biens')->where('statut_validation', 'valide')->update(['valide' => true, 'actif' => true]);
        DB::table('biens')->where('statut_validation', 'desactive')->update(['valide' => true, 'actif' => false]);
        DB::table('biens')->whereIn('statut_validation', ['en_attente', 'rejete'])->update(['valide' => false, 'actif' => true]);

        Schema::table('biens', function (Blueprint $table) {
            $table->dropColumn(['statut_validation', 'motif_rejet']);
        });
    }
};
