<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Host;

class HostSeeder extends Seeder
{
    public function run()
    {
        Host::factory()->count(5)->create(); // crée 5 animateurs
    }
}
