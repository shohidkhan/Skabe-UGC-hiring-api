<?php

namespace Database\Seeders;

use App\Models\VideoLength;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'length'=>15,
                'icon'=>'/backend/images/15.png',
                'created_at' => now(),
            ],
            [
                'length'=>30,
                'icon'=>'/backend/images/30.png',
                'created_at' => now(),
            ],
            [
                'length'=>60,
                'icon'=>'/backend/images/60s.png',
                'created_at' => now(),
            ],
            [
                'length'=>90,
                'icon'=>'/backend/images/90.png',
                'created_at' => now(),
            ],
        ]);
    }
}
