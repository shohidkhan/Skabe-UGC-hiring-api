<?php

namespace Database\Seeders;

use App\Models\VideoType;
use Illuminate\Database\Seeder;

class VideoTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VideoType::insert([
            [
                'name' => 'Organic Content',
                'created_at' => now(),
            ],
            [
                'name' => 'Paid Content',
                'created_at' => now(),
            ],
            [
                'name' => 'Raw Material',
                'created_at' => now(),
            ],
        ]);
    }
}
