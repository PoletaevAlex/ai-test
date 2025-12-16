<?php

namespace Database\Factories\Objects\Gpr;

use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractChartFactory extends Factory
{
    protected $model = ContractChart::class;

    public function definition()
    {
        return [
            'name' => $this->faker->sentence(2),
            'order' => $this->faker->numberBetween(1, 10),
            'parent_id' => null, // можно назначить позже для дочерних элементов
            'cost' => $this->faker->randomFloat(2, 1000, 100000),
            'start_time' => $this->faker->date(),
            'end_time' => $this->faker->date(),
            'real_start' => $this->faker->optional()->date(),
            'real_end' => $this->faker->optional()->date(),
            'object_id' => ObjectModel::factory(), // связь с объектом
        ];
    }

    /**
     * Позволяет создать дочерний элемент
     */
    public function childOf(ContractChart $parent)
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => $parent->id,
            'object_id' => $parent->object_id,
        ]);
    }
}
