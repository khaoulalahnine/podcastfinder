<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User; // ← il fallait l'importer
use App\Models\Host;

class HostFactory extends Factory
{
    protected $model = Host::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'host']), // correct maintenant
            'bio'     => $this->faker->paragraph(),
            'photo'   => null,
        ];
    }
}
