<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PatientFactory extends Factory
{
    protected static bool $avatarServiceReachable = true;

    public function definition(): array
    {
        static $number = 1;

        $gender = $this->faker->randomElement(['Laki-laki', 'Perempuan']);
        $name = $this->faker->name($gender === 'Laki-laki' ? 'male' : 'female');
        $no = 'RM' . str_pad($number++, 6, '0', STR_PAD_LEFT);

        return [
            'no' => $no,
            'name' => $name,
            'gender' => $gender,
            'age' => (string) $this->faker->numberBetween(1, 90),
            'photo' => $this->generateAvatar($no),
            'address' => $this->faker->address(),
        ];
    }

    protected function generateAvatar(string $seed): ?string
    {
        if (! static::$avatarServiceReachable) {
            return null;
        }

        try {
            $response = Http::timeout(5)
                ->connectTimeout(3)
                ->get("https://api.dicebear.com/9.x/avataaars/png", [
                    'seed' => $seed,
                    'size' => 300,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $path = 'patients/' . $seed . '.png';
            Storage::disk('public')->put($path, $response->body());

            return $path;
        } catch (\Throwable $e) {
            static::$avatarServiceReachable = false;

            return null;
        }
    }
}
