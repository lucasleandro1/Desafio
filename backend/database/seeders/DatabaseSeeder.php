<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            ItemSeeder::class,
        ]);

        $this->command->info('🎉 Database seeded successfully!');
        $this->command->info('📊 Summary:');
        $this->command->info('   - Departments: ' . \App\Models\Department::count());
        $this->command->info('   - Items: ' . \App\Models\Item::count());
        $this->command->info('   - Low stock items: ' . \App\Models\Item::where('quantity', '<=', 10)->count());
    }
}
