<?php

namespace Database\Seeders;

use App\Models\CalendarDay;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tagsData = [
            // Liturgical Season Tags
            ['name' => 'Advent'],
            ['name' => 'Christmas'],
            ['name' => 'Epiphany'],
            ['name' => 'Lent'],
            ['name' => 'Holy Week'],
            ['name' => 'Easter'],
            ['name' => 'Pentecost'],
            ['name' => 'Ordinary Time'],

            // Feast Types
            ['name' => 'Major Feast'],
            ['name' => 'Minor Feast'],
            ['name' => 'Commemoration'],
            ['name' => 'Memorial'],
            ['name' => 'Solemnity'],
            ['name' => 'Feast of Our Lord'],
            ['name' => 'Feast of Mary'],
            ['name' => 'Feast of Saints'],
            ['name' => 'Fería'],

            // Themes
            ['name' => 'Hope'],
            ['name' => 'Joy'],
            ['name' => 'Peace'],
            ['name' => 'Love'],
            ['name' => 'Repentance'],
            ['name' => 'Forgiveness'],
            ['name' => 'Salvation'],
            ['name' => 'Redemption'],
            ['name' => 'Incarnation'],
            ['name' => 'Resurrection'],
            ['name' => 'Ascension'],
            ['name' => 'Baptism'],
            ['name' => 'Transfiguration'],
            ['name' => 'Revelation'],

            // Liturgical Colors
            ['name' => 'Purple'],
            ['name' => 'White'],
            ['name' => 'Green'],
            ['name' => 'Red'],
            ['name' => 'Rose'],
            ['name' => 'Black'],

            // Special Days
            ['name' => 'First Sunday'],
            ['name' => 'Last Sunday'],
            ['name' => 'Holy Day of Obligation'],
            ['name' => 'Observance'],
            ['name' => 'Fast Day'],
            ['name' => 'Abstinence'],

            // Readings Focus
            ['name' => 'Gospel of Matthew'],
            ['name' => 'Gospel of Mark'],
            ['name' => 'Gospel of Luke'],
            ['name' => 'Gospel of John'],
            ['name' => 'Synoptic Gospel'],
            ['name' => 'Johannine Literature'],
            ['name' => 'Pauline Epistle'],
            ['name' => 'Catholic Epistle'],
            ['name' => 'Old Testament Prophet'],
            ['name' => 'Old Testament Law'],
            ['name' => 'Old Testament Wisdom'],
            ['name' => 'Psalm'],

            // Church Year Concepts
            ['name' => 'Triduum'],
            ['name' => 'Octave'],
            ['name' => 'Vigil'],
            ['name' => 'Midnight Mass'],
            ['name' => 'Easter Vigil'],
            ['name' => 'Christmas Vigil'],
        ];

        foreach ($tagsData as $tagData) {
            Tag::create($tagData);
        }

        $this->assignTagsToCalendarDays();

        $this->command->info('Tags seeded successfully!');
    }

    private function assignTagsToCalendarDays(): void
    {
        // Get tag IDs
        $tags = Tag::pluck('id', 'name');

        // Advent Sundays
        $adventSundays = ['First Sunday in Advent', 'Second Sunday in Advent', 'Third Sunday in Advent', 'Fourth Sunday in Advent'];
        foreach ($adventSundays as $dayName) {
            $calendarDay = CalendarDay::where('name', $dayName)->first();
            if ($calendarDay) {
                $calendarDay->tags()->attach($tags['Advent']);
                $calendarDay->tags()->attach($tags['Purple']);
                $calendarDay->tags()->attach($tags['Major Feast']);
            }
        }

        // Third Sunday in Advent (Gaudete - Rose)
        $gaudete = CalendarDay::where('name', 'Third Sunday in Advent')->first();
        if ($gaudete) {
            $gaudete->tags()->attach($tags['Rose']);
            $gaudete->tags()->attach($tags['Joy']);
        }

        // Add theme tags to specific Advent Sundays
        $firstAdvent = CalendarDay::where('name', 'First Sunday in Advent')->first();
        if ($firstAdvent) {
            $firstAdvent->tags()->attach($tags['Hope']);
        }

        $secondAdvent = CalendarDay::where('name', 'Second Sunday in Advent')->first();
        if ($secondAdvent) {
            $secondAdvent->tags()->attach($tags['Peace']);
        }

        $fourthAdvent = CalendarDay::where('name', 'Fourth Sunday in Advent')->first();
        if ($fourthAdvent) {
            $fourthAdvent->tags()->attach($tags['Love']);
        }

        // Christmas
        $christmasDays = ['The Nativity of Our Lord', 'Christmas Eve', 'Circumcision and Name of Jesus'];
        foreach ($christmasDays as $dayName) {
            $calendarDay = CalendarDay::where('name', $dayName)->first();
            if ($calendarDay) {
                $calendarDay->tags()->attach($tags['Christmas']);
                $calendarDay->tags()->attach($tags['White']);
                $calendarDay->tags()->attach($tags['Major Feast']);
                $calendarDay->tags()->attach($tags['Solemnity']);
                $calendarDay->tags()->attach($tags['Feast of Our Lord']);
                $calendarDay->tags()->attach($tags['Incarnation']);
                $calendarDay->tags()->attach($tags['Holy Day of Obligation']);
            }
        }

        // Epiphany
        $epiphanyDays = ['The Epiphany of Our Lord', 'The Baptism of Our Lord', 'The Transfiguration of Our Lord'];
        foreach ($epiphanyDays as $dayName) {
            $calendarDay = CalendarDay::where('name', $dayName)->first();
            if ($calendarDay) {
                $calendarDay->tags()->attach($tags['Epiphany']);
                $calendarDay->tags()->attach($tags['White']);
                $calendarDay->tags()->attach($tags['Major Feast']);
                $calendarDay->tags()->attach($tags['Feast of Our Lord']);
            }
        }

        $epiphany = CalendarDay::where('name', 'The Epiphany of Our Lord')->first();
        if ($epiphany) {
            $epiphany->tags()->attach($tags['Solemnity']);
            $epiphany->tags()->attach($tags['Revelation']);
        }

        $baptism = CalendarDay::where('name', 'The Baptism of Our Lord')->first();
        if ($baptism) {
            $baptism->tags()->attach($tags['Baptism']);
        }

        $transfiguration = CalendarDay::where('name', 'The Transfiguration of Our Lord')->first();
        if ($transfiguration) {
            $transfiguration->tags()->attach($tags['Transfiguration']);
        }

        // Sundays after Epiphany (Ordinary Time in Epiphany season)
        $epiphanySundays = ['Second Sunday after the Epiphany', 'Third Sunday after the Epiphany', 'Fourth Sunday after the Epiphany', 'Fifth Sunday after the Epiphany'];
        foreach ($epiphanySundays as $dayName) {
            $calendarDay = CalendarDay::where('name', $dayName)->first();
            if ($calendarDay) {
                $calendarDay->tags()->attach($tags['Epiphany']);
                $calendarDay->tags()->attach($tags['Green']);
            }
        }

        // Lent
        $ashWednesday = CalendarDay::where('name', 'Ash Wednesday')->first();
        if ($ashWednesday) {
            $ashWednesday->tags()->attach($tags['Lent']);
            $ashWednesday->tags()->attach($tags['Purple']);
            $ashWednesday->tags()->attach($tags['Major Feast']);
            $ashWednesday->tags()->attach($tags['Repentance']);
            $ashWednesday->tags()->attach($tags['Fast Day']);
            $ashWednesday->tags()->attach($tags['Abstinence']);
        }

        $lentSundays = ['First Sunday in Lent', 'Second Sunday in Lent', 'Third Sunday in Lent', 'Fourth Sunday in Lent', 'Fifth Sunday in Lent'];
        foreach ($lentSundays as $dayName) {
            $calendarDay = CalendarDay::where('name', $dayName)->first();
            if ($calendarDay) {
                $calendarDay->tags()->attach($tags['Lent']);
                $calendarDay->tags()->attach($tags['Purple']);
            }
        }

        // Holy Week
        $palmSunday = CalendarDay::where('name', 'Palm Sunday')->first();
        if ($palmSunday) {
            $palmSunday->tags()->attach($tags['Holy Week']);
            $palmSunday->tags()->attach($tags['Red']);
            $palmSunday->tags()->attach($tags['Major Feast']);
        }

        $holyThursday = CalendarDay::where('name', 'Holy Thursday')->first();
        if ($holyThursday) {
            $holyThursday->tags()->attach($tags['Holy Week']);
            $holyThursday->tags()->attach($tags['White']);
            $holyThursday->tags()->attach($tags['Major Feast']);
            $holyThursday->tags()->attach($tags['Triduum']);
        }

        $goodFriday = CalendarDay::where('name', 'Good Friday')->first();
        if ($goodFriday) {
            $goodFriday->tags()->attach($tags['Holy Week']);
            $goodFriday->tags()->attach($tags['Red']);
            $goodFriday->tags()->attach($tags['Major Feast']);
            $goodFriday->tags()->attach($tags['Fast Day']);
            $goodFriday->tags()->attach($tags['Abstinence']);
            $goodFriday->tags()->attach($tags['Triduum']);
        }

        // Easter
        $easterSunday = CalendarDay::where('name', 'The Resurrection of Our Lord')->first();
        if ($easterSunday) {
            $easterSunday->tags()->attach($tags['Easter']);
            $easterSunday->tags()->attach($tags['White']);
            $easterSunday->tags()->attach($tags['Major Feast']);
            $easterSunday->tags()->attach($tags['Solemnity']);
            $easterSunday->tags()->attach($tags['Feast of Our Lord']);
            $easterSunday->tags()->attach($tags['Resurrection']);
            $easterSunday->tags()->attach($tags['Holy Day of Obligation']);
        }

        $easterSundays = ['Second Sunday of Easter', 'Third Sunday of Easter', 'Fourth Sunday of Easter', 'Fifth Sunday of Easter', 'Sixth Sunday of Easter', 'Seventh Sunday of Easter'];
        foreach ($easterSundays as $dayName) {
            $calendarDay = CalendarDay::where('name', $dayName)->first();
            if ($calendarDay) {
                $calendarDay->tags()->attach($tags['Easter']);
                $calendarDay->tags()->attach($tags['White']);
            }
        }

        $ascension = CalendarDay::where('name', 'The Ascension of Our Lord')->first();
        if ($ascension) {
            $ascension->tags()->attach($tags['Easter']);
            $ascension->tags()->attach($tags['White']);
            $ascension->tags()->attach($tags['Major Feast']);
            $ascension->tags()->attach($tags['Feast of Our Lord']);
            $ascension->tags()->attach($tags['Ascension']);
        }

        // Pentecost
        $pentecost = CalendarDay::where('name', 'The Day of Pentecost')->first();
        if ($pentecost) {
            $pentecost->tags()->attach($tags['Pentecost']);
            $pentecost->tags()->attach($tags['Red']);
            $pentecost->tags()->attach($tags['Major Feast']);
            $pentecost->tags()->attach($tags['Solemnity']);
            $pentecost->tags()->attach($tags['Feast of Our Lord']);
        }

        $trinity = CalendarDay::where('name', 'The Holy Trinity')->first();
        if ($trinity) {
            $trinity->tags()->attach($tags['Pentecost']);
            $trinity->tags()->attach($tags['White']);
            $trinity->tags()->attach($tags['Major Feast']);
            $trinity->tags()->attach($tags['Solemnity']);
        }

        // Ordinary Time Sundays (after Pentecost)
        $ordinarySundays = CalendarDay::where('name', 'like', '%Sunday after Pentecost%')->get();
        foreach ($ordinarySundays as $calendarDay) {
            $calendarDay->tags()->attach($tags['Ordinary Time']);
            $calendarDay->tags()->attach($tags['Green']);
            $calendarDay->tags()->attach($tags['Gospel of Matthew']); // Year A
        }
    }
}
