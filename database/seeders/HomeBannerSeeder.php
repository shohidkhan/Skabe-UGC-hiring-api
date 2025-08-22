<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Seeder;

class HomeBannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::create([
            'page_name' => 'home',
            'section_name' => 'home_banner',
            'sub_title' => 'Now in Beta – Join Today',
            'title' => '<h2>Skabe connects UGC creators and brands seamlessly.</h2>',
            'description' => 'Skabe is the platform that ensures you, as a UGC creator, get noticed while helping businesses find the perfect creator for their next project.',
        ]);
    }
}
