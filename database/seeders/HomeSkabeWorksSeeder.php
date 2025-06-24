<?php

namespace Database\Seeders;

use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeSkabeWorksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         CMS::create([
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '1. Sign up on Skabe to book creators.',
                'type' => 'company',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '2. Use filters to find the',
                'type' => 'company',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '3. Book creators using the booking button.',
                'type' => 'company',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '4. Chat with creators to discuss the project (briefing, etc.).',
                'type' => 'company',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '5. Let the collaboration begin!',
                'type' => 'company',
            ],


            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '1. Go through our sign-up process and create your profile.',
                'type' => 'ugc',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '2. Confirm your email address. right creators for your project.',
                'type' => 'ugc',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '3. Your profile is now ready!',
                'type' => 'ugc',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '4. Sit back and wait for your first booking.',
                'type' => 'ugc',
            ],
            [
                'page_name' => 'home',
                'section_name' => 'home_skabe',
                'description' => '5. Start creating awesome content.',
                'type' => 'ugc',
            ],
        ]);
    }
}
