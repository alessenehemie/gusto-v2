<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compteurs', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 100)->unique();
            $table->unsignedBigInteger('valeur')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compteurs');
    }
};