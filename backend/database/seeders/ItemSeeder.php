<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();

        if ($departments->isEmpty()) {
            $this->command->warn('No departments found. Please run DepartmentSeeder first.');
            return;
        }

        // Create specific items for TI department
        $tiDepartment = $departments->where('name', 'Tecnologia da Informação')->first();
        if ($tiDepartment) {
            $tiItems = [
                [
                    'name' => 'Notebook Dell Inspiron 15',
                    'description' => 'Notebook para desenvolvimento com 16GB RAM e SSD 512GB',
                    'price' => 3500.00,
                    'quantity' => 25,
                    'code' => 'NB-DELL-001',
                    'department_id' => $tiDepartment->id
                ],
                [
                    'name' => 'Monitor LG UltraWide 29"',
                    'description' => 'Monitor ultrawide para programadores e designers',
                    'price' => 1200.00,
                    'quantity' => 15,
                    'code' => 'MON-LG-001',
                    'department_id' => $tiDepartment->id
                ],
                [
                    'name' => 'Teclado Mecânico Logitech',
                    'description' => 'Teclado mecânico com switches Cherry MX',
                    'price' => 450.00,
                    'quantity' => 30,
                    'code' => 'TEC-LOG-001',
                    'department_id' => $tiDepartment->id
                ],
                [
                    'name' => 'Mouse Gamer Razer',
                    'description' => 'Mouse óptico de alta precisão para desenvolvimento',
                    'price' => 280.00,
                    'quantity' => 8, // Low stock
                    'code' => 'MOU-RAZ-001',
                    'department_id' => $tiDepartment->id
                ],
            ];

            foreach ($tiItems as $item) {
                Item::create($item);
            }
        }

        // Create specific items for RH department
        $rhDepartment = $departments->where('name', 'Recursos Humanos')->first();
        if ($rhDepartment) {
            $rhItems = [
                [
                    'name' => 'Impressora Multifuncional HP',
                    'description' => 'Impressora laser multifuncional para documentos',
                    'price' => 1800.00,
                    'quantity' => 3,
                    'code' => 'IMP-HP-001',
                    'department_id' => $rhDepartment->id
                ],
                [
                    'name' => 'Scanner de Documentos Epson',
                    'description' => 'Scanner de alta velocidade para digitalização',
                    'price' => 2200.00,
                    'quantity' => 2,
                    'code' => 'SCN-EPS-001',
                    'department_id' => $rhDepartment->id
                ],
            ];

            foreach ($rhItems as $item) {
                Item::create($item);
            }
        }

        // Create random items for all departments
        foreach ($departments as $department) {
            // Create 5-15 random items per department
            $itemCount = rand(5, 15);
            
            Item::factory($itemCount)
                ->forDepartment($department)
                ->create();

            // Create some low stock items
            Item::factory(2)
                ->lowStock()
                ->forDepartment($department)
                ->create();
        }

        $this->command->info('Items seeded successfully!');
        $this->command->info('Total items created: ' . Item::count());
        $this->command->info('Low stock items: ' . Item::where('quantity', '<=', 10)->count());
    }
}
