<?php

namespace Database\Factories\Objects;

use App\Models\Objects\ObjectModel;
use App\Models\DataBanks\Customer;
use App\Models\Contracts\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

class ObjectModelFactory extends Factory
{
    protected $model = ObjectModel::class;

    public function definition()
    {
        return [
            'customer_id' => Customer::factory(), // если есть фабрика Customer
            'contract_id' => Contract::factory(), // если есть фабрика Contract
            'subject' => $this->faker->sentence(3),
            'county' => $this->faker->state(),
            'district' => $this->faker->city(),
            'address' => $this->faker->address(),
            'number' => $this->faker->unique()->numerify('OBJ-###'),
            'date' => $this->faker->date(),
            'amount' => $this->faker->randomFloat(2, 1000, 1000000),
            'start_job' => $this->faker->date(),
            'end_job' => $this->faker->date(),
            'user_id' => 1, // можно менять
            'data_bank_id' => 1, // если есть связь с DataBanks
            'length' => $this->faker->randomFloat(2, 10, 100),
            'width' => $this->faker->randomFloat(2, 5, 50),
            'count_object' => $this->faker->numberBetween(1, 10),
            'location' => $this->faker->city(),
            'design_doc_cost' => $this->faker->randomFloat(2, 5000, 500000),
        ];
    }
}
