<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('parametres_agence')) {
            return;
        }

        Schema::create('parametres_agence', function (Blueprint $table) {
            $table->id();
            $table->string('nom_agence')->default('JappoImmo');
            $table->string('email_contact')->nullable();
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->decimal('taux_commission', 5, 2)->default(5);
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_agence');
    }
};
