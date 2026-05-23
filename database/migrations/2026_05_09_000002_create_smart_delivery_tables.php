<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nom_entreprise');
            $table->string('adresse');
            $table->string('ville');
            $table->timestamps();
        });

        Schema::create('livreurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('vehicule')->nullable();
            $table->enum('statut', ['disponible', 'occupe', 'inactif'])->default('disponible');
            $table->decimal('position_lat', 10, 7)->nullable();
            $table->decimal('position_lng', 10, 7)->nullable();
            $table->timestamps();
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->timestamps();
        });

        Schema::create('point_collectes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('adresse');
            $table->string('ville');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

        Schema::create('livraisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained()->cascadeOnDelete();
            $table->foreignId('livreur_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('point_collecte_id')->nullable()->constrained('point_collectes')->nullOnDelete();
            $table->date('date_livraison')->nullable();
            $table->enum('statut', ['en_attente', 'assignee', 'en_collecte', 'en_route', 'livree', 'annulee'])->default('en_attente');
            $table->decimal('distance', 8, 2)->nullable();
            $table->integer('temps_estime')->nullable();
            $table->dateTime('eta')->nullable();
            $table->boolean('retard_predit')->default(false);
            $table->timestamps();
        });

        Schema::create('colis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livraison_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->decimal('poids', 8, 2)->nullable();
            $table->string('type')->nullable();
            $table->text('description')->nullable();
            $table->string('code_suivi')->unique();
            $table->enum('statut', ['en_attente', 'collecte', 'en_route', 'livre'])->default('en_attente');
            $table->timestamps();
        });

        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livraison_id')->constrained()->cascadeOnDelete();
            $table->decimal('distance_totale', 8, 2)->nullable();
            $table->integer('temps_total')->nullable();
            $table->json('itineraire')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('livraison_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message');
            $table->boolean('lu')->default(false);
            $table->timestamp('date_envoi')->nullable();
            $table->timestamps();
        });

        Schema::create('delivery_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livraison_id')->constrained()->cascadeOnDelete();
            $table->foreignId('livreur_id')->constrained()->cascadeOnDelete();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamp('recorded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_positions');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('routes');
        Schema::dropIfExists('colis');
        Schema::dropIfExists('livraisons');
        Schema::dropIfExists('point_collectes');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('livreurs');
        Schema::dropIfExists('entreprises');
    }
};
