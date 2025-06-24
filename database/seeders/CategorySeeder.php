<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology'],
            ['name' => 'Health'],
            ['name' => 'Education'],
            ['name' => 'Travel'],
            ['name' => 'Food'],
            ['name' => 'Fashion'],
            ['name' => 'Sports'],
            ['name' => 'Finance'],
            ['name' => 'Entertainment'],
            ['name' => 'Lifestyle'],
            ['name' => 'Business'],
            ['name' => 'Gaming'],
            ['name' => 'Art'],
            ['name' => 'Science'],
            ['name' => 'Automotive'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category['name']], // unique key
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
