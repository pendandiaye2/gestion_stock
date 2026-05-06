<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
            $table->foreignId('entrepot_id')->constrained('entrepots')->cascadeOnDelete();
            $table->integer('quantite')->default(0);
            $table->decimal('valeur_unitaire', 15, 2)->default(0); // Prix moyen pondéré actuel
            $table->timestamp('date_maj')->useCurrent();
            $table->timestamps();
            
            // Un produit ne peut avoir qu'un stock par entrepôt
            $table->unique(['produit_id', 'entrepot_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};