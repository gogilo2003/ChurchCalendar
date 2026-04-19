<?php

namespace Database\Seeders;

use App\Models\ReadingType;
use Illuminate\Database\Seeder;

class ReadingTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'First Reading', 'display_order' => 1],
            ['name' => 'Psalm', 'display_order' => 2],
            ['name' => 'Epistle', 'display_order' => 3],
            ['name' => 'Gospel', 'display_order' => 4],
            ['name' => 'Alternate Gospel', 'display_order' => 5],
            ['name' => 'Alternate First Reading', 'display_order' => 6],
        ];

        foreach ($types as $type) {
            ReadingType::create($type);
        }
    }
}
