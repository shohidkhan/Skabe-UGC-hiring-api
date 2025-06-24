<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DietSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $interests = [
            ['name' => 'Traveling'],
            ['name' => 'Reading'],
            ['name' => 'Cooking'],
            ['name' => 'Photography'],
            ['name' => 'Gaming'],
            ['name' => 'Music'],
            ['name' => 'Sports'],
            ['name' => 'Fitness'],
            ['name' => 'Technology'],
            ['name' => 'Movies'],
            ['name' => 'Art'],
            ['name' => 'Dancing'],
            ['name' => 'Writing'],
            ['name' => 'Gardening'],
            ['name' => 'Fashion'],
            ['name' => 'Hiking'],
            ['name' => 'Cycling'],
            ['name' => 'Fishing'],
            ['name' => 'Crafting'],
            ['name' => 'Yoga'],
        ];

        foreach ($interests as $interest) {
            DB::table('interests')->insert([
                'name' => $interest['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
