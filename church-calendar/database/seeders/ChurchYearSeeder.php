<?php

namespace Database\Seeders;

use App\Models\ChurchYear;
use App\Models\LiturgicalCycle;
use Illuminate\Database\Seeder;

class ChurchYearSeeder extends Seeder
{
    public function run(): void
    {
        $cycleA = LiturgicalCycle::where('name', 'A')->first();

        ChurchYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-11-30',
            'end_date' => '2026-11-22',
            'cycle_id' => $cycleA->id,
        ]);
    }
}
