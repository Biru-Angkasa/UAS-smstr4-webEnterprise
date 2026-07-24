<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        static $number = 1;

        return [
            'no' => 'RM' . str_pad($number++, 6, '0', STR_PAD_LEFT),
            'name' => $this->faker->name(),
            'gender' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'age' => (string) $this->faker->numberBetween(1, 90),
            'photo' => null,
            'address' => $this->faker->address(),
        ];
    }
}
