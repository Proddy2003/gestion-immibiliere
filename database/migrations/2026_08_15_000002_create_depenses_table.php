<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('depenses')) {
            return;
        }

        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comptable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('libelle');
            $table->enum('categorie', ['loyer_bureau', 'salaires', 'marketing', 'entretien', 'fournitures', 'autre'])->default('autre');
            $table->decimal('montant', 15, 2);
            $table->date('date_depense');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};
