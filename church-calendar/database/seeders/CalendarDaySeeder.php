<?php

namespace Database\Seeders;

use App\Models\CalendarDay;
use App\Models\Season;
use Illuminate\Database\Seeder;

class CalendarDaySeeder extends Seeder
{
    public function run(): void
    {
        $seasons = Season::pluck('id', 'name');

        // Advent
        $adventId = $seasons['Advent'];
        $adventDays = [
            ['name' => 'First Sunday in Advent', 'season_id' => $adventId, 'week_number' => 1, 'weekday' => 0, 'relative_to' => 'Christmas', 'offset_days' => -28, 'is_fixed_date' => false, 'precedence_rank' => 10, 'is_major_feast' => true],
            ['name' => 'Second Sunday in Advent', 'season_id' => $adventId, 'week_number' => 2, 'weekday' => 0, 'relative_to' => 'Christmas', 'offset_days' => -21, 'is_fixed_date' => false, 'precedence_rank' => 10, 'is_major_feast' => true],
            ['name' => 'Third Sunday in Advent', 'season_id' => $adventId, 'week_number' => 3, 'weekday' => 0, 'relative_to' => 'Christmas', 'offset_days' => -14, 'is_fixed_date' => false, 'precedence_rank' => 10, 'is_major_feast' => true],
            ['name' => 'Fourth Sunday in Advent', 'season_id' => $adventId, 'week_number' => 4, 'weekday' => 0, 'relative_to' => 'Christmas', 'offset_days' => -7, 'is_fixed_date' => false, 'precedence_rank' => 10, 'is_major_feast' => true],
        ];

        // Christmas
        $christmasId = $seasons['Christmas'];
        $christmasDays = [
            ['name' => 'The Nativity of Our Lord', 'season_id' => $christmasId, 'week_number' => null, 'weekday' => null, 'relative_to' => null, 'offset_days' => null, 'is_fixed_date' => true, 'fixed_month' => 12, 'fixed_day' => 25, 'precedence_rank' => 20, 'is_major_feast' => true],
            ['name' => 'Christmas Eve', 'season_id' => $christmasId, 'week_number' => null, 'weekday' => null, 'relative_to' => null, 'offset_days' => null, 'is_fixed_date' => true, 'fixed_month' => 12, 'fixed_day' => 24, 'precedence_rank' => 20, 'is_major_feast' => true],
            ['name' => 'First Sunday after Christmas', 'season_id' => $christmasId, 'week_number' => 1, 'weekday' => 0, 'relative_to' => 'Christmas', 'offset_days' => 3, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Circumcision and Name of Jesus', 'season_id' => $christmasId, 'week_number' => null, 'weekday' => null, 'relative_to' => null, 'offset_days' => null, 'is_fixed_date' => true, 'fixed_month' => 1, 'fixed_day' => 1, 'precedence_rank' => 18, 'is_major_feast' => true],
            ['name' => 'Second Sunday after Christmas', 'season_id' => $christmasId, 'week_number' => 2, 'weekday' => 0, 'relative_to' => 'Christmas', 'offset_days' => 10, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
        ];

        // Epiphany
        $epiphanyId = $seasons['Epiphany'];
        $epiphanyDays = [
            ['name' => 'The Epiphany of Our Lord', 'season_id' => $epiphanyId, 'week_number' => null, 'weekday' => null, 'relative_to' => null, 'offset_days' => null, 'is_fixed_date' => true, 'fixed_month' => 1, 'fixed_day' => 6, 'precedence_rank' => 20, 'is_major_feast' => true],
            ['name' => 'The Baptism of Our Lord', 'season_id' => $epiphanyId, 'week_number' => null, 'weekday' => 0, 'relative_to' => 'Epiphany', 'offset_days' => 5, 'is_fixed_date' => false, 'precedence_rank' => 18, 'is_major_feast' => true],
            ['name' => 'Second Sunday after the Epiphany', 'season_id' => $epiphanyId, 'week_number' => 2, 'weekday' => 0, 'relative_to' => 'Epiphany', 'offset_days' => 12, 'is_fixed_date' => false, 'precedence_rank' => 12, 'is_major_feast' => true],
            ['name' => 'Third Sunday after the Epiphany', 'season_id' => $epiphanyId, 'week_number' => 3, 'weekday' => 0, 'relative_to' => 'Epiphany', 'offset_days' => 19, 'is_fixed_date' => false, 'precedence_rank' => 12, 'is_major_feast' => true],
            ['name' => 'Fourth Sunday after the Epiphany', 'season_id' => $epiphanyId, 'week_number' => 4, 'weekday' => 0, 'relative_to' => 'Epiphany', 'offset_days' => 26, 'is_fixed_date' => false, 'precedence_rank' => 12, 'is_major_feast' => true],
            ['name' => 'Fifth Sunday after the Epiphany', 'season_id' => $epiphanyId, 'week_number' => 5, 'weekday' => 0, 'relative_to' => 'Epiphany', 'offset_days' => 33, 'is_fixed_date' => false, 'precedence_rank' => 12, 'is_major_feast' => true],
            ['name' => 'The Transfiguration of Our Lord', 'season_id' => $epiphanyId, 'week_number' => null, 'weekday' => 0, 'relative_to' => 'Ash Wednesday', 'offset_days' => -3, 'is_fixed_date' => false, 'precedence_rank' => 18, 'is_major_feast' => true],
        ];

        // Lent
        $lentId = $seasons['Lent'];
        $lentDays = [
            ['name' => 'Ash Wednesday', 'season_id' => $lentId, 'week_number' => null, 'weekday' => 3, 'relative_to' => 'Easter', 'offset_days' => -46, 'is_fixed_date' => false, 'precedence_rank' => 20, 'is_major_feast' => true],
            ['name' => 'First Sunday in Lent', 'season_id' => $lentId, 'week_number' => 1, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => -42, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Second Sunday in Lent', 'season_id' => $lentId, 'week_number' => 2, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => -35, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Third Sunday in Lent', 'season_id' => $lentId, 'week_number' => 3, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => -28, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Fourth Sunday in Lent', 'season_id' => $lentId, 'week_number' => 4, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => -21, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Fifth Sunday in Lent', 'season_id' => $lentId, 'week_number' => 5, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => -14, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
        ];

        // Holy Week
        $holyWeekId = $seasons['Holy Week'];
        $holyWeekDays = [
            ['name' => 'Palm Sunday', 'season_id' => $holyWeekId, 'week_number' => 6, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => -7, 'is_fixed_date' => false, 'precedence_rank' => 25, 'is_major_feast' => true],
            ['name' => 'Holy Thursday', 'season_id' => $holyWeekId, 'week_number' => null, 'weekday' => 4, 'relative_to' => 'Easter', 'offset_days' => -3, 'is_fixed_date' => false, 'precedence_rank' => 25, 'is_major_feast' => true],
            ['name' => 'Good Friday', 'season_id' => $holyWeekId, 'week_number' => null, 'weekday' => 5, 'relative_to' => 'Easter', 'offset_days' => -2, 'is_fixed_date' => false, 'precedence_rank' => 25, 'is_major_feast' => true],
        ];

        // Easter
        $easterId = $seasons['Easter'];
        $easterDays = [
            ['name' => 'The Resurrection of Our Lord', 'season_id' => $easterId, 'week_number' => null, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 0, 'is_fixed_date' => false, 'precedence_rank' => 30, 'is_major_feast' => true],
            ['name' => 'Second Sunday of Easter', 'season_id' => $easterId, 'week_number' => 2, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 7, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Third Sunday of Easter', 'season_id' => $easterId, 'week_number' => 3, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 14, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Fourth Sunday of Easter', 'season_id' => $easterId, 'week_number' => 4, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 21, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Fifth Sunday of Easter', 'season_id' => $easterId, 'week_number' => 5, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 28, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'Sixth Sunday of Easter', 'season_id' => $easterId, 'week_number' => 6, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 35, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
            ['name' => 'The Ascension of Our Lord', 'season_id' => $easterId, 'week_number' => null, 'weekday' => 4, 'relative_to' => 'Easter', 'offset_days' => 39, 'is_fixed_date' => false, 'precedence_rank' => 20, 'is_major_feast' => true],
            ['name' => 'Seventh Sunday of Easter', 'season_id' => $easterId, 'week_number' => 7, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 42, 'is_fixed_date' => false, 'precedence_rank' => 15, 'is_major_feast' => true],
        ];

        // Pentecost
        $pentecostId = $seasons['Pentecost'];
        $pentecostDays = [
            ['name' => 'The Day of Pentecost', 'season_id' => $pentecostId, 'week_number' => null, 'weekday' => 0, 'relative_to' => 'Easter', 'offset_days' => 49, 'is_fixed_date' => false, 'precedence_rank' => 25, 'is_major_feast' => true],
            ['name' => 'The Holy Trinity', 'season_id' => $pentecostId, 'week_number' => null, 'weekday' => 0, 'relative_to' => 'Pentecost', 'offset_days' => 7, 'is_fixed_date' => false, 'precedence_rank' => 20, 'is_major_feast' => true],
        ];

        // Ordinary Time - Pentecost Sundays
        $ordinaryId = $seasons['Ordinary Time'];
        $ordinals = [2 => 'Second', 3 => 'Third', 4 => 'Fourth', 5 => 'Fifth', 6 => 'Sixth', 7 => 'Seventh', 8 => 'Eighth', 9 => 'Ninth', 10 => 'Tenth', 11 => 'Eleventh', 12 => 'Twelfth', 13 => 'Thirteenth', 14 => 'Fourteenth', 15 => 'Fifteenth', 16 => 'Sixteenth', 17 => 'Seventeenth', 18 => 'Eighteenth', 19 => 'Nineteenth', 20 => 'Twentieth', 21 => 'Twenty-First', 22 => 'Twenty-Second', 23 => 'Twenty-Third', 24 => 'Twenty-Fourth', 25 => 'Twenty-Fifth', 26 => 'Twenty-Sixth', 27 => 'Twenty-Seventh'];

        $ordinaryDays = [];
        for ($i = 2; $i <= 27; $i++) {
            $ordinaryDays[] = [
                'name' => $ordinals[$i].' Sunday after Pentecost',
                'season_id' => $ordinaryId,
                'week_number' => $i,
                'weekday' => 0,
                'relative_to' => 'Pentecost',
                'offset_days' => 7 + ($i - 2) * 7,
                'is_fixed_date' => false,
                'precedence_rank' => 10,
                'is_major_feast' => false,
            ];
        }

        // Insert all calendar days
        foreach (array_merge($adventDays, $christmasDays, $epiphanyDays, $lentDays, $holyWeekDays, $easterDays, $pentecostDays, $ordinaryDays) as $day) {
            CalendarDay::create($day);
        }
    }
}
