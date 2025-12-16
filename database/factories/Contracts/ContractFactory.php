<?php

namespace Database\Factories\Contracts;

use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition()
    {
        return [
            'date' => $this->faker->date(),
            'subject' => $this->faker->sentence(3),
            'number' => $this->faker->unique()->numerify('CON-####'),
            'customer_id' => Customer::factory(), // создаем связанного клиента
            'data_bank_id' => Customer::factory(), // можно указать null или создать другую фабрику
            'start_job' => $this->faker->date(),
            'end_job' => $this->faker->date(),
            'amount' => $this->faker->randomFloat(2, 10000, 1000000),
        ];
    }
}
