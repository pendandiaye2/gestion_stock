<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained('produits')->restrictOnDelete();
            $table->string('type');
            $table->integer('quantite');
            $table->decimal('prix_unitaire', 15, 2)->default(0);
            $table->decimal('valeur_totale', 15, 2)->default(0);
            $table->foreignId('entrepot_id')->constrained('entrepots')->restrictOnDelete();
            $table->foreignId('entrepot_destination_id')->nullable()->constrained('entrepots')->nullOnDelete();
            $table->string('reference_doc')->nullable();
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->nullOnDelete();
            $table->unsignedBigInteger('commande_achat_id')->nullable(); // FK ajoutée après
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->text('motif')->nullable();
            $table->timestamp('date_mouvement')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements');
    }
};