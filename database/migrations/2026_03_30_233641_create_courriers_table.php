<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usagers', function (Blueprint $table) {
            $table->id('idusager');
            $table->string('nom', 100);
            $table->string('prenom', 100)->nullable();
            $table->string('contact', 20)->nullable();
            $table->enum('type_usager', ['Particulier','Direction_regionale','Structure','Cabinet']);
            $table->string('structure', 255)->nullable();
            $table->string('service', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id('idservice');
            $table->string('intitule', 200);
            $table->string('localisation', 100)->nullable();
            $table->string('chef_service', 150)->nullable();
            $table->enum('type_service', ['DRH','Sous_direction','Service_rattache']);
            $table->timestamps();
        });

        Schema::create('courriers', function (Blueprint $table) {
            $table->id('idcourrier');
            $table->string('num_courrier', 20)->unique();
            $table->enum('type_courrier', ['Entrant','Sortant']);
            $table->enum('origine_courrier', ['Cabinet','Direction_centrale','DREN','Particulier','Structure'])->nullable();
            $table->date('date_arrivee')->nullable();
            $table->date('date_depart')->nullable();
            $table->string('objet', 255);
            $table->string('destinataire', 200)->nullable();
            $table->enum('statut', ['Non_traite','En_attente','En_cours','Traite','Archive'])->default('Non_traite');
            $table->string('chemin_pdf', 255)->nullable();
            $table->text('reponse_courrier')->nullable();

            $table->foreignId('idusager')->nullable()->constrained('usagers', 'idusager')->nullOnDelete();
            $table->foreignId('idservice')->nullable()->constrained('services', 'idservice')->nullOnDelete();
            $table->foreignId('idutilisateur')->constrained('users')->restrictOnDelete();

            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_modification')->nullable();
            $table->timestamp('date_suppression')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers');
        Schema::dropIfExists('services');
        Schema::dropIfExists('usagers');
    }
};