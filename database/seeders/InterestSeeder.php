<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InterestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $diets = [
            ['name' => 'Vegetarian'],
            ['name' => 'Vegan'],
            ['name' => 'Pescatarian'],
            ['name' => 'Keto'],
            ['name' => 'Paleo'],
            ['name' => 'Low Carb'],
            ['name' => 'Gluten Free'],
            ['name' => 'Dairy Free'],
            ['name' => 'Mediterranean'],
            ['name' => 'Whole30'],
            ['name' => 'High Protein'],
            ['name' => 'Low Fat'],
            ['name' => 'Intermittent Fasting'],
            ['name' => 'Carnivore'],
            ['name' => 'Flexitarian'],
            ['name' => 'Raw Food'],
            ['name' => 'Sugar Free'],
            ['name' => 'Halal'],
            ['name' => 'Kosher'],
            ['name' => 'Balanced'],
        ];

        foreach ($diets as $diet) {
            DB::table('diets')->insert([
                'name' => $diet['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
