<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@uniguairaca.edu.br',
            'password' => Hash::make('admin123'),
            'tipo_usuario' => 'admin',
        ]);

        User::create([
            'name' => 'Professor João Silva',
            'email' => 'prof1@uniguairaca.edu.br',
            'password' => Hash::make('professor123'),
            'tipo_usuario' => 'professor',
        ]);

        User::create([
            'name' => 'Professora Maria Santos',
            'email' => 'prof2@uniguairaca.edu.br',
            'password' => Hash::make('professor123'),
            'tipo_usuario' => 'professor',
        ]);
    }
}