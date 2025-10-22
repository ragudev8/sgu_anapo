<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Insert test users with identidad for testing the faltas system
        DB::table('users')->insert([
            [
                'name' => 'Juan Carlos Pérez',
                'email' => 'juan.perez@anapo.test',
                'password' => Hash::make('password'),
                'identidad' => '0801199012345',
                'anio_policial' => 2023,
                'rango_policial' => 'Cadete',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'María Elena López',
                'email' => 'maria.lopez@anapo.test', 
                'password' => Hash::make('password'),
                'identidad' => '0801199054321',
                'anio_policial' => 2022,
                'rango_policial' => 'Cadete',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Carlos Alberto Rodríguez',
                'email' => 'carlos.rodriguez@anapo.test',
                'password' => Hash::make('password'), 
                'identidad' => '0801199098765',
                'anio_policial' => 2024,
                'rango_policial' => 'Cadete',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove test users
        DB::table('users')->whereIn('identidad', [
            '0801199012345',
            '0801199054321', 
            '0801199098765'
        ])->delete();
    }
};