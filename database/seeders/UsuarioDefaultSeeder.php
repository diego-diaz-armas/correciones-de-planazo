<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioDefaultSeeder extends Seeder
{
        public function run(): void
    {
        DB::table('organizadores')->delete();
        DB::table('usuarios')->delete();

        $usuarioNormalId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Usuario Normal',
            'email' => 'usuario@ejemplo.com',
            'password' => Hash::make('123456'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $organizadorId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Organizador Principal',
            'email' => 'organizador@ejemplo.com',
            'password' => Hash::make('organizador123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organizadores')->insert([
            'usuario_id' => $organizadorId,
            'contacto' => '099123456 / organizador@ejemplo.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
