<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes_achats', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('fournisseur_id')->constrained('fournisseurs')->restrictOnDelete();
            $table->foreignId('entrepot_id')->constrained('entrepots')->restrictOnDelete();
            $table->string('statut')->default('brouillon');
            $table->date('date_commande');
            $table->date('date_livraison_prevue')->nullable();
            $table->date('date_livraison_reelle')->nullable();
            $table->decimal('total_ht', 15, 2)->default(0);
            $table->decimal('tva', 5, 2)->default(18);
            $table->decimal('total_ttc', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
        });

        // Ajout de la FK vers commandes_achats dans mouvements (créée après)
        Schema::table('mouvements', function (Blueprint $table) {
            $table->foreign('commande_achat_id')
                  ->references('id')
                  ->on('commandes_achats')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mouvements', function (Blueprint $table) {
            $table->dropForeign(['commande_achat_id']);
        });
        Schema::dropIfExists('commandes_achats');
    }
};