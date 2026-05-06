<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('designation');
            $table->text('description')->nullable();
            $table->foreignId('categorie_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->nullOnDelete();
            $table->string('unite')->default('pièce'); // pièce, kg, litre, boîte, carton...
            $table->decimal('prix_achat', 15, 2)->default(0);
            $table->decimal('prix_vente', 15, 2)->default(0);
            $table->string('code_barre')->nullable()->unique();
            $table->string('qr_code_path')->nullable();
            $table->integer('seuil_alerte')->default(10); // quantité minimale avant alerte
            $table->integer('stock_securite')->default(5);
            $table->string('methode_valorisation')->default('PMP'); // FIFO, LIFO, PMP
            $table->string('emplacement')->nullable(); // Allée/Rayon dans entrepôt principal
            $table->string('image')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};