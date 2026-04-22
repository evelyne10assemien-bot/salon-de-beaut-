<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            
            // Informations Personnelles
            $table->string('nom');
            $table->string('prenom');
            $table->string('photo')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            
            // Rôle et Compétences
            $table->string('poste');
            $table->json('services_pratiques')->nullable();
            $table->string('niveau_acces')->default('employe'); // employe, manager, admin
            
            // Configuration de la Performance
            $table->decimal('objectif_ca_mensuel', 10, 2)->default(0.00);
            $table->decimal('taux_commission', 5, 2)->default(0.00);
            $table->decimal('performance_mois', 5, 2)->default(0.00);
            
            // Disponibilités et Horaires
            $table->json('jours_travailles')->nullable();
            $table->json('plages_horaires')->nullable();
            $table->boolean('disponible_jour')->default(true);
            
            // Statut
            $table->boolean('actif')->default(true);
            
            $table->timestamps();
        });

        // Table pivot pour la relation many-to-many avec services
        Schema::create('employee_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['employee_id', 'service_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_services');
        Schema::dropIfExists('employees');
    }
};
