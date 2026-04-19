<?php

namespace Database\Seeders;

use App\Models\Season;
use Illuminate\Database\Seeder;

class SeasonSeeder extends Seeder
{
    public function run(): void
    {
        $seasons = [
            ['name' => 'Advent', 'display_order' => 1, 'liturgical_color' => 'Purple'],
            ['name' => 'Christmas', 'display_order' => 2, 'liturgical_color' => 'White'],
            ['name' => 'Epiphany', 'display_order' => 3, 'liturgical_color' => 'Green'],
            ['name' => 'Lent', 'display_order' => 4, 'liturgical_color' => 'Purple'],
            ['name' => 'Holy Week', 'display_order' => 5, 'liturgical_color' => 'Purple/Red'],
            ['name' => 'Easter', 'display_order' => 6, 'liturgical_color' => 'White'],
            ['name' => 'Pentecost', 'display_order' => 7, 'liturgical_color' => 'Red'],
            ['name' => 'Ordinary Time', 'display_order' => 8, 'liturgical_color' => 'Green'],
        ];

        foreach ($seasons as $season) {
            Season::create($season);
        }
    }
}
