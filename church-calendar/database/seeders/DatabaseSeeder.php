<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LiturgicalCycleSeeder::class,
            SeasonSeeder::class,
            ReadingTypeSeeder::class,
            ChurchYearSeeder::class,
            BookSeeder::class,
            CalendarDaySeeder::class,
            CalendarDateSeeder::class,
            PassageAndReadingSeeder::class,
            TagSeeder::class,
            EventSeeder::class,
        ]);
    }
}
