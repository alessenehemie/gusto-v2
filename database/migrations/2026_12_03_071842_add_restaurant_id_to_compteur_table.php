<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('compteurs', function (Blueprint $table) {
            $table->foreignId('restaurant_id')
                ->nullable()
                ->after('id')
                ->constrained('restaurant')
                ->cascadeOnDelete();
        });

        DB::table('compteurs')
            ->whereNull('restaurant_id')
            ->update(['restaurant_id' => 1]);
    }

    public function down(): void
    {
        Schema::table('compteurs', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->dropColumn('restaurant_id');
        });
    }
};