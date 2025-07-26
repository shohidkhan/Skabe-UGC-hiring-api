<?php

namespace Database\Seeders;

use App\Models\OurVideo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OurVideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OurVideo::insert([
            [
                'title' => 'Home Video One.',
                'video_url' => '/frontend/ugc1.mp4',
                'created_at' => now(),
            ],
            [
                'title' => 'Home Video Two.',
                'video_url' => '/frontend/ugc2.mp4',
                'created_at' => now(),
            ],
        ]);
    }
}
