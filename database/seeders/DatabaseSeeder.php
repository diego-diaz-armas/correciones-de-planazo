<?php

namespace Database\Seeders;

use App\Models\Usuarios;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
        UsuarioDefaultSeeder::class,
        CategoriasSeeder::class,
        EventoSeeder::class,
        ]);
    }
}
