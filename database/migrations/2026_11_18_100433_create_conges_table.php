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
    Schema::create('conges', function (Blueprint $table) {
    $table->id();
    $table->foreignId('employe_id')->constrained('employes')->onDelete('cascade');
    $table->string('type'); // Annuel, Maladie, Permission...
    $table->date('date_debut');
    $table->date('date_fin');
    $table->integer('nombre_jours');
    $table->text('motif')->nullable();
    $table->enum('statut', ['en_attente', 'approuve', 'refuse'])->default('en_attente');
    $table->foreignId('valide_par')->nullable()->constrained('users')->onDelete('set null'); // ID du manager ou admin qui valide
    $table->timestamps();
});

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conges');
    }
};
