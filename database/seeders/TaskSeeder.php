<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'Bater na mãe',
            'description' => 'Autoexplicativo. Só não faça.',
            'failed' => false,
        ]);

        Task::create([
            'title' => 'Comer um alicate',
            'description' => 'A garantia não cobre danos internos.',
            'failed' => false,
        ]);

        Task::create([
            'title' => 'Beijar o sapo',
            'description' => 'Príncipes encantados não existem. Salmonela sim.',
            'failed' => false,
        ]);

        Task::create([
            'title' => 'Atualizar produção na sexta às 17h',
            'description' => 'Porque nada pode dar errado antes do fim de semana.',
            'failed' => false,
        ]);

        Task::create([
            'title' => 'Apagar banco sem backup',
            'description' => 'Viver perigosamente e confiar apenas na sorte.',
            'failed' => false,
        ]);
        

        Task::create([
            'title' => 'Bater no padre com um ventilador',
            'description' => 'Descobrir se a bênção fica mais forte com circulação de ar.',
            'failed' => false,
        ]);

        Task::create([
            'title' => 'Ensinar matemática para um pombo',
            'description' => 'Persistir até ele entender pelo menos a tabuada do dois.',
            'failed' => false,
        ]);

        Task::create([
            'title' => 'Discutir política com uma planta',
            'description' => 'Finalmente um debate com chances reais de paz.',
            'failed' => false,
        ]);

        Task::create([
            'title' => 'Pedir silêncio para o liquidificador',
            'description' => 'Resolver conflitos domésticos com diálogo.',
            'failed' => false,
        ]);
    }
}
