<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $oldTestament = [
            ['name' => 'Genesis', 'abbreviation' => 'Gen'],
            ['name' => 'Exodus', 'abbreviation' => 'Ex'],
            ['name' => 'Leviticus', 'abbreviation' => 'Lev'],
            ['name' => 'Numbers', 'abbreviation' => 'Num'],
            ['name' => 'Deuteronomy', 'abbreviation' => 'Deut'],
            ['name' => 'Joshua', 'abbreviation' => 'Josh'],
            ['name' => 'Judges', 'abbreviation' => 'Judg'],
            ['name' => 'Ruth', 'abbreviation' => 'Ruth'],
            ['name' => '1 Samuel', 'abbreviation' => '1 Sam'],
            ['name' => '2 Samuel', 'abbreviation' => '2 Sam'],
            ['name' => '1 Kings', 'abbreviation' => '1 Kgs'],
            ['name' => '2 Kings', 'abbreviation' => '2 Kgs'],
            ['name' => '1 Chronicles', 'abbreviation' => '1 Chr'],
            ['name' => '2 Chronicles', 'abbreviation' => '2 Chr'],
            ['name' => 'Ezra', 'abbreviation' => 'Ezra'],
            ['name' => 'Nehemiah', 'abbreviation' => 'Neh'],
            ['name' => 'Esther', 'abbreviation' => 'Esth'],
            ['name' => 'Job', 'abbreviation' => 'Job'],
            ['name' => 'Psalm', 'abbreviation' => 'Ps'],
            ['name' => 'Proverbs', 'abbreviation' => 'Prov'],
            ['name' => 'Ecclesiastes', 'abbreviation' => 'Eccl'],
            ['name' => 'Song of Solomon', 'abbreviation' => 'Song'],
            ['name' => 'Isaiah', 'abbreviation' => 'Is'],
            ['name' => 'Jeremiah', 'abbreviation' => 'Jer'],
            ['name' => 'Lamentations', 'abbreviation' => 'Lam'],
            ['name' => 'Ezekiel', 'abbreviation' => 'Ezek'],
            ['name' => 'Daniel', 'abbreviation' => 'Dan'],
            ['name' => 'Hosea', 'abbreviation' => 'Hos'],
            ['name' => 'Joel', 'abbreviation' => 'Joel'],
            ['name' => 'Amos', 'abbreviation' => 'Amos'],
            ['name' => 'Obadiah', 'abbreviation' => 'Obad'],
            ['name' => 'Jonah', 'abbreviation' => 'Jonah'],
            ['name' => 'Micah', 'abbreviation' => 'Mic'],
            ['name' => 'Nahum', 'abbreviation' => 'Nah'],
            ['name' => 'Habakkuk', 'abbreviation' => 'Hab'],
            ['name' => 'Zephaniah', 'abbreviation' => 'Zeph'],
            ['name' => 'Haggai', 'abbreviation' => 'Hag'],
            ['name' => 'Zechariah', 'abbreviation' => 'Zech'],
            ['name' => 'Malachi', 'abbreviation' => 'Mal'],
        ];

        $newTestament = [
            ['name' => 'Matthew', 'abbreviation' => 'Matt'],
            ['name' => 'Mark', 'abbreviation' => 'Mark'],
            ['name' => 'Luke', 'abbreviation' => 'Luke'],
            ['name' => 'John', 'abbreviation' => 'John'],
            ['name' => 'Acts', 'abbreviation' => 'Acts'],
            ['name' => 'Romans', 'abbreviation' => 'Rom'],
            ['name' => '1 Corinthians', 'abbreviation' => '1 Cor'],
            ['name' => '2 Corinthians', 'abbreviation' => '2 Cor'],
            ['name' => 'Galatians', 'abbreviation' => 'Gal'],
            ['name' => 'Ephesians', 'abbreviation' => 'Eph'],
            ['name' => 'Philippians', 'abbreviation' => 'Phil'],
            ['name' => 'Colossians', 'abbreviation' => 'Col'],
            ['name' => '1 Thessalonians', 'abbreviation' => '1 Thess'],
            ['name' => '2 Thessalonians', 'abbreviation' => '2 Thess'],
            ['name' => '1 Timothy', 'abbreviation' => '1 Tim'],
            ['name' => '2 Timothy', 'abbreviation' => '2 Tim'],
            ['name' => 'Titus', 'abbreviation' => 'Titus'],
            ['name' => 'Philemon', 'abbreviation' => 'Phlm'],
            ['name' => 'Hebrews', 'abbreviation' => 'Heb'],
            ['name' => 'James', 'abbreviation' => 'James'],
            ['name' => '1 Peter', 'abbreviation' => '1 Pet'],
            ['name' => '2 Peter', 'abbreviation' => '2 Pet'],
            ['name' => '1 John', 'abbreviation' => '1 John'],
            ['name' => '2 John', 'abbreviation' => '2 John'],
            ['name' => '3 John', 'abbreviation' => '3 John'],
            ['name' => 'Jude', 'abbreviation' => 'Jude'],
            ['name' => 'Revelation', 'abbreviation' => 'Rev'],
        ];

        foreach ($oldTestament as $book) {
            Book::create(array_merge($book, ['testament' => 'OLD']));
        }

        foreach ($newTestament as $book) {
            Book::create(array_merge($book, ['testament' => 'NEW']));
        }
    }
}
