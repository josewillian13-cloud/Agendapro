<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <-- ADICIONE ESTA LINHA

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@admin.com'], // Busca por este e-mail
            [
                'name' => 'Administrador do Sistema',
                'password' => Hash::make('admin123'), // Senha padrão
                'role' => 'admin',    // Definido na nossa migration
                'active' => true,      // Já nasce ativo para poder logar
            ]
        );
    }
}
