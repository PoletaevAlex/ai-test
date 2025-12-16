<?php

namespace Database\Factories\DataBanks;

use App\Models\DataBanks\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition()
    {
        return [
            'position' => $this->faker->jobTitle(),
            'fio' => $this->faker->name(),
            'county' => $this->faker->state(),
            'district' => $this->faker->city(),
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'contact_person' => $this->faker->name(),
            'organization' => $this->faker->company(),
            'designation_organization' => $this->faker->companySuffix(),
            'array_files' => json_encode([]),
        ];
    }
}
