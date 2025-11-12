<?php

namespace Database\Seeders;

use App\Models\Sala;
use Illuminate\Database\Seeder;

class SalaSeeder extends Seeder
{
    public function run(): void
    {
        Sala::create([
            'nome' => 'Auditório 1',
            'capacidade' => 100,
            'descricao' => 'Auditório principal com projetor e sistema de som',
        ]);

        Sala::create([
            'nome' => 'Sala de Informática',
            'capacidade' => 30,
            'descricao' => 'Laboratório de informática com 30 computadores',
        ]);

        Sala::create([
            'nome' => 'Sala de Palestras',
            'capacidade' => 50,
            'descricao' => 'Sala para palestras e reuniões',
        ]);

        Sala::create([
            'nome' => 'Sala 101',
            'capacidade' => 25,
            'descricao' => 'Sala de aula convencional',
        ]);

        Sala::create([
            'nome' => 'Laboratório de Química',
            'capacidade' => 20,
            'descricao' => 'Laboratório equipado para práticas de química',
        ]);
    }
}