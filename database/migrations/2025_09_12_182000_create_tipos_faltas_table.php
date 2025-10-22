<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipos_faltas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 20)->unique();
            $table->string('articulo', 4);
            $table->timestamps();
        });

        // Insert data from SQL file
        DB::table('tipos_faltas')->insert([
            ['id' => 1, 'nombre' => 'Faltas Leves', 'articulo' => '98', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombre' => 'Faltas Graves', 'articulo' => '111', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nombre' => 'Faltas Muy Graves', 'articulo' => '115', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_faltas');
    }
};