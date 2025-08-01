<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create specific departments for demo
        $departments = [
            [
                'name' => 'Tecnologia da Informação',
                'description' => 'Departamento responsável por toda infraestrutura tecnológica, desenvolvimento de sistemas e suporte técnico.'
            ],
            [
                'name' => 'Recursos Humanos',
                'description' => 'Gestão de pessoas, recrutamento, seleção, treinamento e desenvolvimento organizacional.'
            ],
            [
                'name' => 'Financeiro',
                'description' => 'Controle financeiro, contabilidade, orçamentos e análise de investimentos.'
            ],
            [
                'name' => 'Marketing e Vendas',
                'description' => 'Estratégias de marketing, vendas, comunicação e relacionamento com clientes.'
            ],
            [
                'name' => 'Operações',
                'description' => 'Gestão operacional, processos, logística e cadeia de suprimentos.'
            ],
            [
                'name' => 'Qualidade',
                'description' => 'Controle de qualidade, auditorias, melhoria contínua e certificações.'
            ],
            [
                'name' => 'Administrativo',
                'description' => 'Serviços administrativos gerais, documentação e suporte organizacional.'
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }

        // Create additional random departments
        Department::factory(3)->create();
    }
}
