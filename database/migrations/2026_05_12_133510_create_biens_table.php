<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // propriétaire
            $table->string('reference')->unique();
            $table->string('nom');
            $table->enum('type', ['appartement', 'villa', 'terrain', 'commerce', 'bureau', 'autre']);
            $table->enum('operation', ['location', 'vente']);
            $table->decimal('prix', 15, 2);
            $table->text('description')->nullable();
            $table->string('ville');
            $table->string('quartier')->nullable();
            $table->string('adresse')->nullable();
            $table->decimal('surface', 10, 2)->nullable();
            $table->integer('chambres')->nullable();
            $table->integer('salles_bain')->nullable();
            $table->integer('etage')->nullable();
            $table->boolean('parking')->default(false);
            $table->boolean('climatisation')->default(false);
            $table->boolean('meuble')->default(false);
            $table->enum('statut', ['libre', 'occupe', 'sous_compromis', 'vendu_loue'])->default('libre');
            $table->boolean('valide')->default(false); // validé par l'agent
            $table->boolean('actif')->default(true);
            $table->integer('nb_vues')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biens');
    }
};
