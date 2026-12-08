<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    User::factory(3)->create();

    Media::create(['title' => 'Naruto', 'genre' => 'Action', 'year' => 2002, 'type' => 'Anime', 'episode_count' => 220]);
    Media::create(['title' => 'Goblin', 'genre' => 'Fantasy', 'year' => 2016, 'type' => 'Drama', 'season_count' => 1]);
}
}
