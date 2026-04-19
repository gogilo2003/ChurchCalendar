<?php

namespace Database\Seeders;

use App\Models\LiturgicalCycle;
use Illuminate\Database\Seeder;

class LiturgicalCycleSeeder extends Seeder
{
    public function run(): void
    {
        $cycles = [
            ['name' => 'A', 'description' => 'Year A - Gospel of Matthew'],
            ['name' => 'B', 'description' => 'Year B - Gospel of Mark'],
            ['name' => 'C', 'description' => 'Year C - Gospel of Luke'],
        ];

        foreach ($cycles as $cycle) {
            LiturgicalCycle::create($cycle);
        }
    }
}
