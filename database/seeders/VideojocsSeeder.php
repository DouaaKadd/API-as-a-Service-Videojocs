<?php

namespace Database\Seeders;

use App\Models\Videojocs;
use Illuminate\Database\Seeder;

class VideojocsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Videojocs::factory(10)->create();
    }
}
