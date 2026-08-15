<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bien_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('date_souhaitee');
            $table->datetime('date_confirmee')->nullable();
            $table->enum('statut', ['en_attente', 'confirmee', 'dossier_en_cours', 'finalisee', 'annulee'])->default('en_attente');
            $table->text('message')->nullable(); // message du client
            $table->text('notes_agent')->nullable();
            $table->string('bon_visite_pdf')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};
