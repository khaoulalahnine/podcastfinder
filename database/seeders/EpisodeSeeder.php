<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Episode;

Episode::create([
    'title' => 'Episode 1: Introduction',
    'description' => 'Présentation du podcast TechTalk',
    'audio_file' => 'episodes/ep1.mp3',
    'podcast_id' => 1
]);
