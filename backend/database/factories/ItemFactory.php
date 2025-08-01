<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = Item::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $products = [
            'Notebook Dell',
            'Mouse Logitech',
            'Teclado Mecânico',
            'Monitor LG',
            'Cadeira Ergonômica',
            'Mesa de Escritório',
            'Impressora HP',
            'Scanner Epson',
            'Webcam Logitech',
            'Headset Gamer',
            'Tablet Samsung',
            'Smartphone iPhone',
            'Carregador USB',
            'Hub USB',
            'Cabo HDMI',
            'Pendrive 32GB',
            'HD Externo',
            'SSD 500GB',
            'Memória RAM',
            'Placa de Vídeo'
        ];

        return [
            'name' => $this->faker->randomElement($products) . ' ' . $this->faker->randomElement(['Pro', 'Plus', 'Premium', 'Standard', 'Basic']),
            'description' => $this->faker->optional(0.7)->paragraph(1),
            'price' => $this->faker->randomFloat(2, 10.00, 5000.00),
            'quantity' => $this->faker->numberBetween(0, 500),
            'code' => $this->faker->optional(0.6)->unique()->bothify('ITM-###-???'),
            'department_id' => Department::factory(),
        ];
    }

    /**
     * Indicate that the item should have low stock.
     */
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->numberBetween(0, 10),
        ]);
    }

    /**
     * Indicate that the item should have high stock.
     */
    public function highStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->numberBetween(100, 1000),
        ]);
    }

    /**
     * Indicate that the item should be expensive.
     */
    public function expensive(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->randomFloat(2, 1000.00, 10000.00),
        ]);
    }

    /**
     * Indicate that the item should be cheap.
     */
    public function cheap(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->randomFloat(2, 1.00, 50.00),
        ]);
    }

    /**
     * Indicate that the item should have no code.
     */
    public function withoutCode(): static
    {
        return $this->state(fn (array $attributes) => [
            'code' => null,
        ]);
    }

    /**
     * Indicate that the item should belong to a specific department.
     */
    public function forDepartment(Department $department): static
    {
        return $this->state(fn (array $attributes) => [
            'department_id' => $department->id,
        ]);
    }
}
