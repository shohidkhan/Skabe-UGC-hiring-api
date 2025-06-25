<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeUGCAdvantageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                'page_name' => 'home',
                'section_name' => 'home_advantage',
                'description' => 'Authenticity & Trust- UGC feels real and credible - building trust with potential customers.',
                'created_at' => now(),
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_advantage',
                'description' => 'Diversity & Reach - Since UGC comes from people with different backgrounds and interests, it creates a diverse mix of content that appeals to various target audiences.',
                'created_at' => now(),
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_advantage',
                'description' => 'Cost-Effective Content - UGC is a budget-friendly way to generate high- quality content.',
                'created_at' => now(),
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_advantage',
                'description' => 'Higher Click-Through Rates & Lower Costs- Since UGC comes from people with different backgrounds and interests, it creates a diverse mix of content that appeals to various target audiences.',
                'created_at' => now(),
            ],
        ]);
    }
}
