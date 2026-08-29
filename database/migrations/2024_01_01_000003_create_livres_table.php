<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('auteur');
            $table->string('isbn')->unique();
            $table->unsignedSmallInteger('annee');
            $table->unsignedInteger('quantite')->default(0);
            $table->foreignId('categorie_id')
                  ->constrained('categories')
                  ->onDelete('cascade');
            $table->timestamps();

            $table->index(['titre', 'auteur']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
