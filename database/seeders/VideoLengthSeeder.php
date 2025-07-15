<?php

namespace Database\Seeders;

use App\Models\VideoLength;
use Illuminate\Database\Seeder;

class VideoLengthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VideoLength::insert([
            [
                'length' =>15,
                'icon' => 'backend/images/15.png',
                'percentage' => 0,
                'created_at' => now(),
            ],
            [
                'length' => 30,
                'percentage' => 0,
                'icon' => 'backend/images/30.png',
                'created_at' => now(),
            ],
            [
                'length' => 60,
                'percentage' => 50,
                'icon' => 'backend/images/60.png',
                'created_at' => now(),
            ],
            [
                'length' => 90,
                'percentage' => 85,
                'icon' => 'backend/images/90.png',
                'created_at' => now(),
            ],
        ]);
    }
}
