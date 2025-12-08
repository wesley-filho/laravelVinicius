<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Disciplina;
use App\Models\Turma;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@email.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Professor Silva',
            'email' => 'professor@email.com',
            'password' => Hash::make('123456'),
            'role' => 'professor'
        ]);

        User::create([
            'name' => 'Aluno João',
            'email' => 'aluno@email.com',
            'password' => Hash::make('123456'),
            'role' => 'aluno'
        ]);

        User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@email.com',
            'password' => Hash::make('123456'),
            'role' => 'aluno'
        ]);

        User::create([
            'name' => 'Pedro Oliveira',
            'email' => 'pedro@email.com',
            'password' => Hash::make('123456'),
            'role' => 'aluno'
        ]);

        $matematica = Disciplina::create([
            'nome' => 'Matemática',
            'descricao' => 'Cálculo e álgebra'
        ]);

        $historia = Disciplina::create([
            'nome' => 'História',
            'descricao' => 'História do Brasil'
        ]);

        $portugues = Disciplina::create([
            'nome' => 'Português',
            'descricao' => 'Gramática e literatura'
        ]);

 
        Turma::create([
            'nome' => '3º Ano A - Matemática',
            'disciplina_id' => $matematica->id,
            'professor_id' => 2 
        ]);

        Turma::create([
            'nome' => '3º Ano A - História',
            'disciplina_id' => $historia->id,
            'professor_id' => 2
        ]);

        Turma::create([
            'nome' => '3º Ano A - Português',
            'disciplina_id' => $portugues->id,
            'professor_id' => 2
        ]);
    }
}