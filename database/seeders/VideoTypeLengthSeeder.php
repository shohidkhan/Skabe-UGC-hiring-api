<?php

namespace Database\Seeders;

use App\Models\VideoTypeLength;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VideoTypeLengthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VideoTypeLength::insert([
            [
                'title' => 'up to 60 seconds',
                'video_type_id' => 1 ,
                'percentage' => 75,
                'created_at' => now(),
            ],
            [
                'title' => '60 to 90 seconds',
                'video_type_id' => 1 ,
                'percentage' => 120,
                'created_at' => now(),
            ],
            [
                'title' => '90 to 180 seconds',
                'video_type_id' => 1 ,
                'percentage' => 180,
                'created_at' => now(),
            ],
            [
                'title' => '3 to 5 minutes',
                'video_type_id' => 1 ,
                'percentage' => 260,
                'created_at' => now(),
            ],
            [
                'title' => 'up to 60 seconds',
                'video_type_id' => 2 ,
                'percentage' => 130,
                'created_at' => now(),
            ],
            [
                'title' => '60 to 90 seconds',
                'video_type_id' => 2 ,
                'percentage' => 180,
                'created_at' => now(),
            ],
            [
                'title' => '90 to 180 seconds',
                'video_type_id' => 2 ,
                'percentage' => 260,
                'created_at' => now(),
            ],
            [
                'title' => '3 to 5 minutes',
                'video_type_id' => 2 ,
                'percentage' => 340,
                'created_at' => now(),
            ],
        ]);
    }
}
