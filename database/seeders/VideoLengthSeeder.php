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
                'product_type_id' => 3,
                'length' =>"Up to 1 minutes" ,
                'icon' => '/backend/images/15.png',
                'created_at' => now(),
            ],
            [
                'product_type_id' => 3,
                'length' => "Up to 3 minutes",
                'icon' => '/backend/images/30.png',
                'created_at' => now(),
            ],
            [
                'product_type_id' => 3,
                'length' => "Up to 5 minutes",
                'icon' => '/backend/images/60s.png',
                'created_at' => now(),
            ],

        ]);
    }
}
