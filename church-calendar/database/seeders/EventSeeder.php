<?php

namespace Database\Seeders;

use App\Models\CalendarDate;
use App\Models\ChurchYear;
use App\Models\Event;
use App\Models\LiturgicalCycle;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $cycleA = LiturgicalCycle::where('name', 'A')->first();
        $churchYear = ChurchYear::where('name', '2025-2026')->first();

        if (! $cycleA || ! $churchYear) {
            $this->command->error('Cycle A or Church Year 2025-2026 not found.');

            return;
        }

        // Helper to get calendar_date_id by date
        $getCalendarDateId = function ($date) use ($churchYear) {
            $calendarDate = CalendarDate::where('date', $date)
                ->where('church_year_id', $churchYear->id)
                ->first();

            return $calendarDate?->id;
        };

        // Advent Events
        $this->createEvent('Advent Midweek Service', 'Midweek Advent prayer service focusing on hope and preparation', '2025-12-03', $getCalendarDateId('2025-12-03'), 'Sanctuary', false);
        $this->createEvent('Advent Midweek Service', 'Midweek Advent prayer service focusing on peace and reconciliation', '2025-12-10', $getCalendarDateId('2025-12-10'), 'Sanctuary', false);
        $this->createEvent('Advent Midweek Service', 'Midweek Advent prayer service focusing on joy and celebration', '2025-12-17', $getCalendarDateId('2025-12-17'), 'Sanctuary', false);
        $this->createEvent('Advent Lessons and Carols', 'Traditional service of Scripture readings and hymns for Advent', '2025-12-14', $getCalendarDateId('2025-12-14'), 'Sanctuary', false);
        $this->createEvent('Blue Christmas Service', 'A contemplative service for those experiencing grief or loss during the holiday season', '2025-12-21', $getCalendarDateId('2025-12-21'), 'Chapel', false);

        // Christmas Events
        $this->createEvent('Christmas Eve Family Service', 'Early Christmas Eve service with children\'s message and carols', '2025-12-24', $getCalendarDateId('2025-12-24'), 'Sanctuary', false);
        $this->createEvent('Christmas Eve Candlelight Service', 'Traditional midnight service with Holy Communion and candles', '2025-12-24', $getCalendarDateId('2025-12-24'), 'Sanctuary', false);
        $this->createEvent('Christmas Day Festival Eucharist', 'Festive service celebrating the Nativity of our Lord', '2025-12-25', $getCalendarDateId('2025-12-25'), 'Sanctuary', false);
        $this->createEvent('Christmas Breakfast', 'Congregational fellowship breakfast following Christmas Day service', '2025-12-25', $getCalendarDateId('2025-12-25'), 'Fellowship Hall', false);
        $this->createEvent('New Year\'s Eve Watch Night Service', 'Service of prayer and reflection to welcome the new year', '2025-12-31', null, 'Sanctuary', false);
        $this->createEvent('Epiphany Eve Service', 'Service marking the conclusion of the Christmas season', '2026-01-05', null, 'Sanctuary', false);

        // Epiphany Events
        $this->createEvent('Epiphany Potluck', 'Congregational potluck celebrating the revelation of Christ to the nations', '2026-01-06', $getCalendarDateId('2026-01-06'), 'Fellowship Hall', false);
        $this->createEvent('Chalking the Doors', 'Traditional blessing of homes for the new year', '2026-01-10', null, 'Various Homes', false);
        $this->createEvent('Baptismal Remembrance Service', 'Special service focusing on our baptismal covenant', '2026-01-11', $getCalendarDateId('2026-01-11'), 'Sanctuary', false);

        // Lent Events
        $this->createEvent('Ash Wednesday Service (Noon)', 'Imposition of ashes and Holy Communion', '2026-02-18', $getCalendarDateId('2026-02-18'), 'Sanctuary', false);
        $this->createEvent('Ash Wednesday Service (Evening)', 'Imposition of ashes and Holy Communion', '2026-02-18', $getCalendarDateId('2026-02-18'), 'Sanctuary', false);

        // Lenten Soup Suppers and Services
        for ($week = 1; $week <= 5; $week++) {
            $soupDate = match ($week) {
                1 => '2026-02-25',
                2 => '2026-03-04',
                3 => '2026-03-11',
                4 => '2026-03-18',
                5 => '2026-03-25',
            };
            $soupCalDateId = $getCalendarDateId($soupDate);

            $this->createEvent('Lenten Soup Supper', 'Simple meal before midweek Lenten service', $soupDate, $soupCalDateId, 'Fellowship Hall', false);
            $this->createEvent('Lenten Midweek Service', 'Midweek Lenten service focusing on the passion of Christ', $soupDate, $soupCalDateId, 'Sanctuary', false);
        }

        $this->createEvent('Lenten Retreat', 'Day of prayer and reflection for the Lenten journey', '2026-03-14', null, 'Retreat Center', true);

        // Holy Week Events
        $palmDate = '2026-03-29';
        $palmCalDateId = $getCalendarDateId($palmDate);
        $this->createEvent('Palm Sunday Procession', 'Procession with palms before the main service', $palmDate, $palmCalDateId, 'Church Grounds', false);
        $this->createEvent('Palm Sunday Passion Reading', 'Dramatic reading of the Passion narrative', $palmDate, $palmCalDateId, 'Sanctuary', false);

        $this->createEvent('Holy Monday Service', 'Scripture and prayer focusing on Jesus in Bethany', '2026-03-30', null, 'Chapel', false);
        $this->createEvent('Holy Tuesday Service', 'Scripture and prayer focusing on Jesus teaching in the temple', '2026-03-31', null, 'Chapel', false);
        $this->createEvent('Holy Wednesday Service (Spy Wednesday)', 'Service focusing on Judas\' betrayal', '2026-04-01', null, 'Chapel', false);
        $this->createEvent('Tenebrae Service', 'Service of darkness marking the betrayal and arrest of Jesus', '2026-04-01', null, 'Sanctuary', false);

        $maundyDate = '2026-04-02';
        $maundyCalDateId = $getCalendarDateId($maundyDate);
        $this->createEvent('Maundy Thursday Agape Meal', 'Simple meal reenacting the Last Supper fellowship', $maundyDate, $maundyCalDateId, 'Fellowship Hall', false);
        $this->createEvent('Maundy Thursday Foot Washing', 'Service including the washing of feet', $maundyDate, $maundyCalDateId, 'Sanctuary', false);
        $this->createEvent('Maundy Thursday Eucharist', 'Service of Holy Communion with stripping of the altar', $maundyDate, $maundyCalDateId, 'Sanctuary', false);

        $goodFridayDate = '2026-04-03';
        $goodFridayCalDateId = $getCalendarDateId($goodFridayDate);
        $this->createEvent('Good Friday Seven Last Words', 'Three-hour service meditating on Christ\'s final words', $goodFridayDate, $goodFridayCalDateId, 'Sanctuary', false);
        $this->createEvent('Good Friday Stations of the Cross', 'Walking meditation on the Via Dolorosa', $goodFridayDate, $goodFridayCalDateId, 'Sanctuary/Grounds', false);
        $this->createEvent('Good Friday Solemn Liturgy', 'Traditional Good Friday service with veneration of the cross', $goodFridayDate, $goodFridayCalDateId, 'Sanctuary', false);

        $this->createEvent('Holy Saturday Morning Prayer', 'Quiet service of prayer and reflection', '2026-04-04', null, 'Chapel', false);
        $this->createEvent('Easter Vigil', 'The Great Vigil of Easter with new fire, readings, and first Eucharist of Easter', '2026-04-04', null, 'Sanctuary', false);

        // Easter Events
        $easterDate = '2026-04-05';
        $easterCalDateId = $getCalendarDateId($easterDate);
        $this->createEvent('Easter Sunrise Service', 'Outdoor service celebrating the resurrection at dawn', $easterDate, $easterCalDateId, 'Church Garden', false);
        $this->createEvent('Easter Breakfast', 'Festive breakfast before the main Easter service', $easterDate, $easterCalDateId, 'Fellowship Hall', false);
        $this->createEvent('Easter Festival Eucharist', 'Principal Easter service with brass and choir', $easterDate, $easterCalDateId, 'Sanctuary', false);
        $this->createEvent('Easter Egg Hunt', 'Children\'s Easter egg hunt following the service', $easterDate, $easterCalDateId, 'Church Grounds', false);
        $this->createEvent('Easter Monday Service', 'Octave day service continuing Easter celebration', '2026-04-06', null, 'Chapel', false);

        // Ascension and Pentecost Events
        $ascensionDate = '2026-05-14';
        $ascensionCalDateId = $getCalendarDateId($ascensionDate);
        $this->createEvent('Ascension Day Service', 'Service celebrating Christ\'s ascension into heaven', $ascensionDate, $ascensionCalDateId, 'Sanctuary', false);
        $this->createEvent('Ascension Day Picnic', 'Congregational picnic celebrating the Ascension', $ascensionDate, $ascensionCalDateId, 'Church Grounds', false);

        $this->createEvent('Prayer Vigil for Pentecost', 'All-night prayer vigil leading to Pentecost Sunday', '2026-05-23', null, 'Prayer Chapel', false);

        $pentecostDate = '2026-05-24';
        $pentecostCalDateId = $getCalendarDateId($pentecostDate);
        $this->createEvent('Pentecost Sunday Service', 'Festive service with red paraments and focus on the Holy Spirit', $pentecostDate, $pentecostCalDateId, 'Sanctuary', false);
        $this->createEvent('Pentecost Potluck', 'Celebration meal with international foods representing the nations', $pentecostDate, $pentecostCalDateId, 'Fellowship Hall', false);

        $trinityDate = '2026-05-31';
        $trinityCalDateId = $getCalendarDateId($trinityDate);
        $this->createEvent('Trinity Sunday Service', 'Service focusing on the Triune God', $trinityDate, $trinityCalDateId, 'Sanctuary', false);

        // Special Services and Regular Events
        $this->createEvent('Bible Study - Gospel of Matthew', 'Weekly Bible study focusing on the Gospel readings for Year A', '2026-01-07', null, 'Education Building', false);
        $this->createEvent('Confirmation Classes', 'Weekly confirmation instruction for youth', '2026-01-08', null, 'Education Building', false);
        $this->createEvent('Church Council Meeting', 'Monthly church council meeting', '2026-01-13', null, 'Conference Room', false);
        $this->createEvent('Women\'s Bible Study', 'Weekly women\'s Bible study and fellowship', '2026-01-14', null, 'Fellowship Hall', false);
        $this->createEvent('Men\'s Fellowship Breakfast', 'Monthly men\'s breakfast and fellowship', '2026-01-17', null, 'Fellowship Hall', false);
        $this->createEvent('Youth Group Meeting', 'Weekly youth group activities and faith formation', '2026-01-21', null, 'Youth Room', false);
        $this->createEvent('Senior Saints Luncheon', 'Monthly luncheon for senior members', '2026-01-28', null, 'Fellowship Hall', false);

        // Vacation Bible School (5 days)
        for ($i = 0; $i < 5; $i++) {
            $vbsDate = date('Y-m-d', strtotime('2026-07-13 + '.$i.' days'));
            $this->createEvent('Vacation Bible School', 'Week-long VBS for children - "The Great Adventure"', $vbsDate, null, 'Church Grounds', true);
        }

        $picnicDate = '2026-08-16';
        $picnicCalDateId = $getCalendarDateId($picnicDate);
        $this->createEvent('Church Picnic', 'Annual church picnic and outdoor service', $picnicDate, $picnicCalDateId, 'City Park', true);

        $harvestDate = '2026-10-11';
        $harvestCalDateId = $getCalendarDateId($harvestDate);
        $this->createEvent('Harvest Festival', 'Celebration of the harvest with food and fellowship', $harvestDate, $harvestCalDateId, 'Church Grounds', false);

        $this->createEvent('Reformation Day Service', 'Service commemorating the Reformation', '2026-10-31', null, 'Sanctuary', false);

        $allSaintsDate = '2026-11-01';
        $allSaintsCalDateId = $getCalendarDateId($allSaintsDate);
        $this->createEvent('All Saints\' Day Service', 'Service remembering departed loved ones', $allSaintsDate, $allSaintsCalDateId, 'Sanctuary', false);

        $this->createEvent('Thanksgiving Eve Service', 'Ecumenical service of thanksgiving', '2026-11-25', null, 'Sanctuary', false);

        $this->createEvent('Christmas Pageant Rehearsal', 'Rehearsal for the children\'s Christmas pageant', '2026-12-12', null, 'Sanctuary', false);

        $pageantDate = '2026-12-20';
        $pageantCalDateId = $getCalendarDateId($pageantDate);
        $this->createEvent('Christmas Pageant', 'Children\'s Christmas pageant during worship', $pageantDate, $pageantCalDateId, 'Sanctuary', false);
        $this->createEvent('Lessons and Carols', 'Festival of Nine Lessons and Carols', $pageantDate, $pageantCalDateId, 'Sanctuary', false);

        $christmasEve = '2026-12-24';
        $christmasEveCalDateId = $getCalendarDateId($christmasEve);
        $this->createEvent('Christmas Eve Children\'s Service', 'Early service designed for families with children', $christmasEve, $christmasEveCalDateId, 'Sanctuary', false);
        $this->createEvent('Christmas Eve Candlelight Service', 'Traditional midnight mass for Christmas', $christmasEve, $christmasEveCalDateId, 'Sanctuary', false);

        $christmasDay = '2026-12-25';
        $christmasDayCalDateId = $getCalendarDateId($christmasDay);
        $this->createEvent('Christmas Day Festival', 'Christmas Day celebration with Holy Communion', $christmasDay, $christmasDayCalDateId, 'Sanctuary', false);

        // Community Outreach Events - Monthly Food Pantry
        $foodPantryDates = ['2026-01-15', '2026-02-19', '2026-03-19', '2026-04-16', '2026-05-21', '2026-06-18', '2026-07-16', '2026-08-20', '2026-09-17', '2026-10-15', '2026-11-19', '2026-12-17'];
        foreach ($foodPantryDates as $date) {
            $this->createEvent('Food Pantry Distribution', 'Monthly food pantry for community members in need', $date, null, 'Community Center', false);
        }

        // Other Community Events
        $this->createEvent('Community Clothes Closet', 'Free clothing giveaway for the community', '2026-03-21', null, 'Fellowship Hall', false);
        $this->createEvent('Back-to-School Supply Drive', 'Collection and distribution of school supplies', '2026-08-15', null, 'Church Lobby', true);
        $this->createEvent('Thanksgiving Meal Distribution', 'Distribution of Thanksgiving meals to families in need', '2026-11-21', null, 'Fellowship Hall', false);
        $this->createEvent('Christmas Gift Drive', 'Gift collection for local children and families', '2026-12-19', null, 'Church Lobby', true);

        $this->command->info('Events seeded successfully!');
    }

    private function createEvent(string $title, string $description, string $date, ?int $calendarDateId, string $location, bool $isAllDay): void
    {
        Event::create([
            'title' => $title,
            'description' => $description,
            'event_date' => $date,
            'calendar_date_id' => $calendarDateId,
            'location' => $location,
            'is_all_day' => $isAllDay,
        ]);
    }
}
