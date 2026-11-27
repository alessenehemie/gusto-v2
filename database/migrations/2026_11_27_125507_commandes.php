<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_restaurant_id')->constrained('tables_restaurant')->restrictOnDelete();
            $table->string('nom_client', 100);
            $table->string('prenom_client', 100);
            $table->string('code_suivi', 64)->unique();
            $table->string('statut', 20)->default('recue')->index();
            $table->foreignId('serveur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cuisinier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('transmise_at')->nullable()->index();
            $table->text('motif_refus')->nullable();
            $table->unsignedInteger('total')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};