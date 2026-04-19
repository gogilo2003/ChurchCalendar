<?php

namespace Database\Seeders;

use App\Models\CalendarDate;
use App\Models\CalendarDay;
use App\Models\ChurchYear;
use App\Models\LiturgicalCycle;
use Illuminate\Database\Seeder;

class CalendarDateSeeder extends Seeder
{
    public function run(): void
    {
        $cycleA = LiturgicalCycle::where('name', 'A')->first();
        $churchYear2025_2026 = ChurchYear::where('name', '2025-2026')->first();

        if (! $cycleA || ! $churchYear2025_2026) {
            $this->command->error('Cycle A or Church Year 2025-2026 not found. Run previous seeders first.');

            return;
        }

        $calendarDatesData = [
            // Advent 2025
            ['First Sunday in Advent', '2025-11-30'],
            ['Second Sunday in Advent', '2025-12-07'],
            ['Third Sunday in Advent', '2025-12-14'],
            ['Fourth Sunday in Advent', '2025-12-21'],

            // Christmas 2025-2026
            ['Christmas Eve', '2025-12-24'],
            ['The Nativity of Our Lord', '2025-12-25'],
            ['First Sunday after Christmas', '2025-12-28'],
            ['Circumcision and Name of Jesus', '2026-01-01'],
            ['Second Sunday after Christmas', '2026-01-04'],

            // Epiphany 2026
            ['The Epiphany of Our Lord', '2026-01-06'],
            ['The Baptism of Our Lord', '2026-01-11'],
            ['Second Sunday after the Epiphany', '2026-01-18'],
            ['Third Sunday after the Epiphany', '2026-01-25'],
            ['Fourth Sunday after the Epiphany', '2026-02-01'],
            ['Fifth Sunday after the Epiphany', '2026-02-08'],
            ['The Transfiguration of Our Lord', '2026-02-15'],

            // Lent 2026
            ['Ash Wednesday', '2026-02-18'],
            ['First Sunday in Lent', '2026-02-22'],
            ['Second Sunday in Lent', '2026-03-01'],
            ['Third Sunday in Lent', '2026-03-08'],
            ['Fourth Sunday in Lent', '2026-03-15'],
            ['Fifth Sunday in Lent', '2026-03-22'],

            // Holy Week 2026
            ['Palm Sunday', '2026-03-29'],
            ['Holy Thursday', '2026-04-02'],
            ['Good Friday', '2026-04-03'],

            // Easter 2026
            ['The Resurrection of Our Lord', '2026-04-05'],
            ['Second Sunday of Easter', '2026-04-12'],
            ['Third Sunday of Easter', '2026-04-19'],
            ['Fourth Sunday of Easter', '2026-04-26'],
            ['Fifth Sunday of Easter', '2026-05-03'],
            ['Sixth Sunday of Easter', '2026-05-10'],
            ['The Ascension of Our Lord', '2026-05-14'],
            ['Seventh Sunday of Easter', '2026-05-17'],

            // Pentecost and Trinity 2026
            ['The Day of Pentecost', '2026-05-24'],
            ['The Holy Trinity', '2026-05-31'],

            // Ordinary Time (Pentecost Sundays) 2026
            ['Second Sunday after Pentecost', '2026-06-07'],
            ['Third Sunday after Pentecost', '2026-06-14'],
            ['Fourth Sunday after Pentecost', '2026-06-21'],
            ['Fifth Sunday after Pentecost', '2026-06-28'],
            ['Sixth Sunday after Pentecost', '2026-07-05'],
            ['Seventh Sunday after Pentecost', '2026-07-12'],
            ['Eighth Sunday after Pentecost', '2026-07-19'],
            ['Ninth Sunday after Pentecost', '2026-07-26'],
            ['Tenth Sunday after Pentecost', '2026-08-02'],
            ['Eleventh Sunday after Pentecost', '2026-08-09'],
            ['Twelfth Sunday after Pentecost', '2026-08-16'],
            ['Thirteenth Sunday after Pentecost', '2026-08-23'],
            ['Fourteenth Sunday after Pentecost', '2026-08-30'],
            ['Fifteenth Sunday after Pentecost', '2026-09-06'],
            ['Sixteenth Sunday after Pentecost', '2026-09-13'],
            ['Seventeenth Sunday after Pentecost', '2026-09-20'],
            ['Eighteenth Sunday after Pentecost', '2026-09-27'],
            ['Nineteenth Sunday after Pentecost', '2026-10-04'],
            ['Twentieth Sunday after Pentecost', '2026-10-11'],
            ['Twenty-First Sunday after Pentecost', '2026-10-18'],
            ['Twenty-Second Sunday after Pentecost', '2026-10-25'],
            ['Twenty-Third Sunday after Pentecost', '2026-11-01'],
            ['Twenty-Fourth Sunday after Pentecost', '2026-11-08'],
            ['Twenty-Fifth Sunday after Pentecost', '2026-11-15'],
            ['Twenty-Sixth Sunday after Pentecost', '2026-11-22'],
        ];

        foreach ($calendarDatesData as $data) {
            $calendarDay = CalendarDay::where('name', $data[0])->first();

            if (! $calendarDay) {
                $this->command->warn("Calendar day not found: {$data[0]}");

                continue;
            }

            CalendarDate::create([
                'calendar_day_id' => $calendarDay->id,
                'church_year_id' => $churchYear2025_2026->id,
                'cycle_id' => $cycleA->id,
                'date' => $data[1],
            ]);
        }

        $this->command->info('Calendar dates seeded successfully!');
    }
}
