<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('bien_id')->constrained()->onDelete('cascade');
            $table->foreignId('visite_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference')->unique();
            $table->enum('type_frais', ['frais_visite', 'frais_dossier', 'commission', 'loyer', 'acompte']);
            $table->decimal('montant', 15, 2);
            $table->enum('mode_paiement', ['especes', 'virement', 'orange_money', 'wave', 'cheque'])->default('especes');
            $table->enum('statut', ['en_attente', 'valide', 'annule'])->default('en_attente');
            $table->date('date_paiement');
            $table->string('quittance_pdf')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
