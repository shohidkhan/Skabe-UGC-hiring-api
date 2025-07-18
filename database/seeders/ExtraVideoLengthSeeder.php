<?php

namespace Database\Seeders;

use App\Models\ExtraVideoLength;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExtraVideoLengthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ExtraVideoLength::insert([
            [
                'title' => 'Extra Video Length Up to 3 Minutes',
                'percentage' => 100,
                'video_quantity_id' => 1,
                'created_at' => now(),
            ],
            [
                'title' => 'Extra Video Length Up to 3 Minutes',
                'percentage' => 50,
                'video_quantity_id' => 2,
                'created_at' => now(),
            ],
            [
                'title' => 'Extra Video Length Up to 3 Minutes',
                'percentage' => 50,
                'video_quantity_id' => 3,
                'created_at' => now(),
            ],
            [
                'title' => 'Extra Video Length Up to 5 Minutes',
                'percentage' => 200,
                'video_quantity_id' => 1,
                'created_at' => now(),
            ],
            [
                'title' => 'Extra Video Length Up to 5 Minutes',
                'percentage' => 100,
                'video_quantity_id' => 2,
                'created_at' => now(),
            ],
            [
                'title' => 'Extra Video Length Up to 5 Minutes',
                'percentage' => 100,
                'video_quantity_id' => 3,
                'created_at' => now(),
            ],
        ]);
    }
}
