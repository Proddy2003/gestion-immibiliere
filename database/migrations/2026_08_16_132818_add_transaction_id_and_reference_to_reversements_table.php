<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reversements', function (Blueprint $table) {
            // Nullable : un reversement historique peut ne couvrir aucun contrat précis,
            // mais tout nouveau reversement (Phase 2C) devra en sélectionner un.
            if (!Schema::hasColumn('reversements', 'transaction_id')) {
                $table->foreignId('transaction_id')->nullable()->after('proprietaire_id')
                    ->constrained('transactions')->nullOnDelete();
            }
            if (!Schema::hasColumn('reversements', 'reference')) {
                $table->string('reference')->nullable()->unique()->after('id');
            }
        });

        // Backfill des lignes existantes pour respecter l'unicité de reference.
        DB::table('reversements')->whereNull('reference')->orderBy('id')->get()->each(function ($row) {
            DB::table('reversements')->where('id', $row->id)->update([
                'reference' => 'REV-' . date('Y', strtotime($row->created_at)) . '-' . str_pad($row->id, 5, '0', STR_PAD_LEFT),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('reversements', function (Blueprint $table) {
            if (Schema::hasColumn('reversements', 'transaction_id')) {
                $table->dropConstrainedForeignId('transaction_id');
            }
            if (Schema::hasColumn('reversements', 'reference')) {
                $table->dropColumn('reference');
            }
        });
    }
};
