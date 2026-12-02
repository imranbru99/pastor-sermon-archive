<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HomilyFile::query()->updateOrCreate(
            ['sermon_title' => 'Title 1'],
            [
                'sermon_title' => 'Title 1',
                'preached_on' => '2026-12-02',
                'scripture' => 'Text 1',
                'series_name' => 'Series 1',
                'file_name' => 'Manuscript file 1',
                'guest' => true,
                'abstract' => 'Notes for abstract on record 1.'
            ]
        );
        \App\Models\HomilyFile::query()->updateOrCreate(
            ['sermon_title' => 'Title 2'],
            [
                'sermon_title' => 'Title 2',
                'preached_on' => '2026-12-03',
                'scripture' => 'Text 2',
                'series_name' => 'Series 2',
                'file_name' => 'Manuscript file 2',
                'guest' => false,
                'abstract' => 'Notes for abstract on record 2.'
            ]
        );
        \App\Models\HomilyFile::query()->updateOrCreate(
            ['sermon_title' => 'Title 3'],
            [
                'sermon_title' => 'Title 3',
                'preached_on' => '2026-12-04',
                'scripture' => 'Text 3',
                'series_name' => 'Series 3',
                'file_name' => 'Manuscript file 3',
                'guest' => true,
                'abstract' => 'Notes for abstract on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Homilystack Ministry',
                'reach' => 'desk1@pastor-sermon-archive.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Homilystack Ministry',
                'reach' => 'desk2@pastor-sermon-archive.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Homilystack Ministry',
                'reach' => 'desk3@pastor-sermon-archive.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
