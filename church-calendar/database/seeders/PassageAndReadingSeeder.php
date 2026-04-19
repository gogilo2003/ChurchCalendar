<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\CalendarDay;
use App\Models\LiturgicalCycle;
use App\Models\Passage;
use App\Models\Reading;
use App\Models\ReadingSet;
use App\Models\ReadingType;
use Illuminate\Database\Seeder;

class PassageAndReadingSeeder extends Seeder
{
    public function run(): void
    {
        $cycleA = LiturgicalCycle::where('name', 'A')->first();
        $firstReadingType = ReadingType::where('name', 'First Reading')->first();
        $epistleType = ReadingType::where('name', 'Epistle')->first();
        $gospelType = ReadingType::where('name', 'Gospel')->first();
        $psalmType = ReadingType::where('name', 'Psalm')->first();

        $readingsData = [
            // Advent
            'First Sunday in Advent' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 2, 'verse_start' => 1, 'chapter_end' => 2, 'verse_end' => 5],
                ['type' => 'Epistle', 'book' => 'Romans', 'chapter_start' => 13, 'verse_start' => 8, 'chapter_end' => 13, 'verse_end' => 10],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 21, 'verse_start' => 1, 'chapter_end' => 21, 'verse_end' => 11],
            ],
            'Second Sunday in Advent' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 11, 'verse_start' => 1, 'chapter_end' => 11, 'verse_end' => 10],
                ['type' => 'Epistle', 'book' => 'Romans', 'chapter_start' => 15, 'verse_start' => 4, 'chapter_end' => 15, 'verse_end' => 13],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 3, 'verse_start' => 1, 'chapter_end' => 3, 'verse_end' => 12],
            ],
            'Third Sunday in Advent' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 35, 'verse_start' => 1, 'chapter_end' => 35, 'verse_end' => 10],
                ['type' => 'Epistle', 'book' => 'James', 'chapter_start' => 5, 'verse_start' => 7, 'chapter_end' => 5, 'verse_end' => 11],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 11, 'verse_start' => 2, 'chapter_end' => 11, 'verse_end' => 15],
            ],
            'Fourth Sunday in Advent' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 7, 'verse_start' => 10, 'chapter_end' => 7, 'verse_end' => 17],
                ['type' => 'Epistle', 'book' => 'Romans', 'chapter_start' => 1, 'verse_start' => 1, 'chapter_end' => 1, 'verse_end' => 7],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 1, 'verse_start' => 18, 'chapter_end' => 1, 'verse_end' => 25],
            ],
            // Christmas
            'The Nativity of Our Lord' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 7, 'verse_start' => 10, 'chapter_end' => 7, 'verse_end' => 14],
                ['type' => 'Epistle', 'book' => '1 John', 'chapter_start' => 4, 'verse_start' => 7, 'chapter_end' => 4, 'verse_end' => 16],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 1, 'verse_start' => 18, 'chapter_end' => 1, 'verse_end' => 25],
            ],
            'Christmas Eve' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 52, 'verse_start' => 7, 'chapter_end' => 52, 'verse_end' => 10],
                ['type' => 'Epistle', 'book' => 'Hebrews', 'chapter_start' => 1, 'verse_start' => 1, 'chapter_end' => 1, 'verse_end' => 6],
                ['type' => 'Gospel', 'book' => 'John', 'chapter_start' => 1, 'verse_start' => 1, 'chapter_end' => 1, 'verse_end' => 14],
            ],
            // Epiphany
            'The Epiphany of Our Lord' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 60, 'verse_start' => 1, 'chapter_end' => 60, 'verse_end' => 6],
                ['type' => 'Epistle', 'book' => 'Ephesians', 'chapter_start' => 3, 'verse_start' => 1, 'chapter_end' => 3, 'verse_end' => 12],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 2, 'verse_start' => 1, 'chapter_end' => 2, 'verse_end' => 12],
            ],
            'The Baptism of Our Lord' => [
                ['type' => 'First Reading', 'book' => 'Isaiah', 'chapter_start' => 42, 'verse_start' => 1, 'chapter_end' => 42, 'verse_end' => 9],
                ['type' => 'Epistle', 'book' => 'Romans', 'chapter_start' => 6, 'verse_start' => 1, 'chapter_end' => 6, 'verse_end' => 11],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 3, 'verse_start' => 13, 'chapter_end' => 3, 'verse_end' => 17],
            ],
            // Lent
            'Ash Wednesday' => [
                ['type' => 'First Reading', 'book' => 'Joel', 'chapter_start' => 2, 'verse_start' => 12, 'chapter_end' => 2, 'verse_end' => 19],
                ['type' => 'Epistle', 'book' => '2 Corinthians', 'chapter_start' => 5, 'verse_start' => 20, 'chapter_end' => 6, 'verse_end' => 10],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 6, 'verse_start' => 1, 'chapter_end' => 6, 'verse_end' => 21],
            ],
            'First Sunday in Lent' => [
                ['type' => 'First Reading', 'book' => 'Genesis', 'chapter_start' => 2, 'verse_start' => 7, 'chapter_end' => 2, 'verse_end' => 9],
                ['type' => 'Epistle', 'book' => 'Romans', 'chapter_start' => 5, 'verse_start' => 12, 'chapter_end' => 5, 'verse_end' => 19],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 4, 'verse_start' => 1, 'chapter_end' => 4, 'verse_end' => 11],
            ],
            // Easter
            'The Resurrection of Our Lord' => [
                ['type' => 'First Reading', 'book' => 'Acts', 'chapter_start' => 10, 'verse_start' => 34, 'chapter_end' => 10, 'verse_end' => 43],
                ['type' => 'Epistle', 'book' => 'Colossians', 'chapter_start' => 3, 'verse_start' => 1, 'chapter_end' => 3, 'verse_end' => 4],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 28, 'verse_start' => 1, 'chapter_end' => 28, 'verse_end' => 10],
            ],
            // Pentecost
            'The Day of Pentecost' => [
                ['type' => 'First Reading', 'book' => 'Numbers', 'chapter_start' => 11, 'verse_start' => 24, 'chapter_end' => 11, 'verse_end' => 30],
                ['type' => 'Epistle', 'book' => 'Acts', 'chapter_start' => 2, 'verse_start' => 1, 'chapter_end' => 2, 'verse_end' => 21],
                ['type' => 'Gospel', 'book' => 'John', 'chapter_start' => 7, 'verse_start' => 37, 'chapter_end' => 7, 'verse_end' => 39],
            ],
            // Trinity Sunday
            'The Holy Trinity' => [
                ['type' => 'First Reading', 'book' => 'Genesis', 'chapter_start' => 1, 'verse_start' => 1, 'chapter_end' => 2, 'verse_end' => 4],
                ['type' => 'Epistle', 'book' => 'Acts', 'chapter_start' => 2, 'verse_start' => 14, 'chapter_end' => 2, 'verse_end' => 36],
                ['type' => 'Gospel', 'book' => 'Matthew', 'chapter_start' => 28, 'verse_start' => 16, 'chapter_end' => 28, 'verse_end' => 20],
            ],
        ];

        foreach ($readingsData as $dayName => $readings) {
            $calendarDay = CalendarDay::where('name', $dayName)->first();
            if (! $calendarDay) {
                continue;
            }

            $readingSet = ReadingSet::create([
                'calendar_day_id' => $calendarDay->id,
                'cycle_id' => $cycleA->id,
                'name' => $dayName.' Readings',
            ]);

            foreach ($readings as $index => $readingData) {
                $book = Book::where('name', $readingData['book'])->first();
                if (! $book) {
                    continue;
                }

                $passage = Passage::create([
                    'book_id' => $book->id,
                    'chapter_start' => $readingData['chapter_start'],
                    'verse_start' => $readingData['verse_start'],
                    'chapter_end' => $readingData['chapter_end'] ?? null,
                    'verse_end' => $readingData['verse_end'] ?? null,
                    'display_text' => $this->formatDisplayText($book->abbreviation, $readingData),
                ]);

                $readingType = match ($readingData['type']) {
                    'First Reading' => $firstReadingType,
                    'Epistle' => $epistleType,
                    'Gospel' => $gospelType,
                    'Psalm' => $psalmType,
                    default => $firstReadingType,
                };

                Reading::create([
                    'reading_set_id' => $readingSet->id,
                    'reading_type_id' => $readingType->id,
                    'passage_id' => $passage->id,
                    'order_index' => $index + 1,
                ]);
            }
        }
    }

    private function formatDisplayText(string $abbreviation, array $data): string
    {
        $text = "{$abbreviation} {$data['chapter_start']}:{$data['verse_start']}";
        if (isset($data['chapter_end']) || isset($data['verse_end'])) {
            $text .= '-';
            if (isset($data['chapter_end'])) {
                $text .= $data['chapter_end'];
                if (isset($data['verse_end'])) {
                    $text .= ":{$data['verse_end']}";
                }
            } elseif (isset($data['verse_end'])) {
                $text .= $data['verse_end'];
            }
        }

        return $text;
    }
}
