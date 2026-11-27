<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('unite', 20);
            $table->decimal('quantite_stock', 12, 3)->unsigned()->default(0);
            $table->decimal('seuil_min', 12, 3)->unsigned()->default(0);
            $table->date('date_peremption')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE ingredients ADD CONSTRAINT chk_quantite_stock_positif CHECK (quantite_stock >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};