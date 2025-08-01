<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Department>
 */
class DepartmentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Department::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'Tecnologia',
                'Recursos Humanos',
                'Financeiro',
                'Marketing',
                'Vendas',
                'Operações',
                'Logística',
                'Qualidade',
                'Produção',
                'Administração',
                'Jurídico',
                'Compras',
                'Manutenção',
                'Segurança',
                'Treinamento'
            ]),
            'description' => $this->faker->optional(0.8)->paragraph(2),
        ];
    }

    /**
     * Indicate that the department should have a specific name.
     */
    public function withName(string $name): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $name,
        ]);
    }

    /**
     * Indicate that the department should have no description.
     */
    public function withoutDescription(): static
    {
        return $this->state(fn (array $attributes) => [
            'description' => null,
        ]);
    }
}
