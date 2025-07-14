<?php

namespace Database\Seeders;

use App\Models\Category;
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
            ['name' => 'Technology','type'=>'company'],
            ['name' => 'Health','type'=>'company'],
            ['name' => 'Education','type'=>'company'],
            ['name' => 'Travel','type'=>'company'],
            ['name' => 'Food','type'=>'company'],
            ['name' => 'Fashion','type'=>'company'],
            ['name' => 'Sports','type'=>'company'],
            ['name' => 'Finance','type'=>'company'],
            ['name' => 'Entertainment','type'=>'company'],
            ['name' => 'Lifestyle','type'=>'company'],
            ['name' => 'Business','type'=>'company'],
            ['name' => 'Gaming','type'=>'company'],
            ['name' => 'Art','type'=>'company'],
            ['name' => 'Science','type'=>'company'],
            ['name' => 'Automotive','type'=>'company'],
            ['name' => 'Actors','type'=>'ugc'],
            ['name' => 'Influencers','type'=>'ugc'],
            ['name' => 'Musicians','type'=>'ugc'],
            ['name' => 'President of Sales','type'=>'ugc'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'type' => $category['type'],
            ]);
        }
    }
}
