<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeUgcSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::create([
            'page_name' => 'home',
            'section_name' => 'home_ugc',
            'title' => '<h2>What is <strong>UGC?&nbsp;</strong></h2>',
            'description' => 'User Generated Content (UGC) consists of short video clips created and shared by users of a product, platform, or online service. Businesses and brands leverage UGC to promote their products or services authentically.',
            'creators' => '10K+',
            'brands' => 'B500+',
            'satisfaction' => 85,
            'projects' => '30K+',
        ]);
    }
}
