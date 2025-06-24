<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['id' => 1, 'name' => 'English'],
            ['id' => 2, 'name' => 'French'],
            ['id' => 3, 'name' => 'Spanish'],
            ['id' => 4, 'name' => 'German'],
            ['id' => 5, 'name' => 'Arabic'],
            ['id' => 6, 'name' => 'Chinese'],
            ['id' => 7, 'name' => 'Hindi'],
            ['id' => 8, 'name' => 'Bengali'],
            ['id' => 9, 'name' => 'Russian'],
            ['id' => 10, 'name' => 'Portuguese'],
            ['id' => 11, 'name' => 'Japanese'],
            ['id' => 12, 'name' => 'Korean'],
            ['id' => 13, 'name' => 'Italian'],
            ['id' => 14, 'name' => 'Turkish'],
            ['id' => 15, 'name' => 'Persian'],
            ['id' => 16, 'name' => 'Urdu'],
            ['id' => 17, 'name' => 'Dutch'],
            ['id' => 18, 'name' => 'Polish'],
            ['id' => 19, 'name' => 'Vietnamese'],
            ['id' => 20, 'name' => 'Thai'],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(['id' => $language['id']], $language);
        }
    }
}
