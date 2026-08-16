<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reversements', function (Blueprint $table) {
            // comptable_id = créateur du reversement (Phase 2C).
            // effectue_par_id = comptable ayant réellement exécuté le versement (Phase 2D) : peut différer.
            if (!Schema::hasColumn('reversements', 'effectue_par_id')) {
                $table->foreignId('effectue_par_id')->nullable()->after('comptable_id')
                    ->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('reversements', 'date_execution')) {
                $table->timestamp('date_execution')->nullable()->after('date_versement');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reversements', function (Blueprint $table) {
            if (Schema::hasColumn('reversements', 'effectue_par_id')) {
                $table->dropConstrainedForeignId('effectue_par_id');
            }
            if (Schema::hasColumn('reversements', 'date_execution')) {
                $table->dropColumn('date_execution');
            }
        });
    }
};
