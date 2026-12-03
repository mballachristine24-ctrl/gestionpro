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
        Schema::create('employes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
    $table->foreignId('manager_id')->nullable()->constrained('users')->onDelete('set null'); // Pour le module Manager ("Mon équipe")
    $table->string('matricule')->unique();
    $table->string('nom');
     $table->string('email');
    $table->string('prenom');
    $table->string('poste');
    $table->string('departement')->nullable();
    $table->string('telephone')->nullable();
    $table->text('adresse')->nullable();
    $table->date('date_embauche');
    $table->string('photo')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};
