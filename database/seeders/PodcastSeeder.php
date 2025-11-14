<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Podcast;

Podcast::create([
    'title' => 'TechTalk',
    'description' => 'Podcast sur les nouvelles technologies',
    'image' => 'podcasts/techtalk.jpg',
    'host_id' => 1
]);
