<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('reversements')) {
            return;
        }

        Schema::create('reversements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proprietaire_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('comptable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('montant', 15, 2);
            $table->date('periode_debut');
            $table->date('periode_fin');
            $table->enum('statut', ['en_attente', 'effectue'])->default('en_attente');
            $table->date('date_versement')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reversements');
    }
};
