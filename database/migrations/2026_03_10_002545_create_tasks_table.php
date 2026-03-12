<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id(); // Identifiant [cite: 10]
        $table->string('title'); // Titre [cite: 11]
        $table->text('description')->nullable(); // Description [cite: 12]
        $table->enum('status', ['En cours', 'Terminé'])->default('En cours'); // Statut [cite: 13]
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
