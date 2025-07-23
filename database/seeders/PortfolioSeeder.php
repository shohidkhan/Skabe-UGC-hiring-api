<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Portfolio::insert([
            [
                'user_id' => 2, // Assuming John Doe's user ID is 2
                'title' => 'John Doe Portfolio',
                'video_url' => '/frontend/ugc1.mp4',
                'created_at' => now(),
            ],
            [
                'user_id' => 2, // Assuming John Doe's user ID is 2
                'title' => 'John Doe Portfolio',
                'video_url	' => '/frontend/ugc2.mp4',
                'created_at' => now(),
            ],
        ]);
    }
}
