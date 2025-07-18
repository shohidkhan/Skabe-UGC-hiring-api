<?php

namespace Database\Seeders;

use App\Models\VideoQuantity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VideoQuantitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        VideoQuantity::insert([
           [
            'quantity' => 1,
            'created_at' => now()
           ],
           [
            'quantity' => 3,
            'created_at' => now()
           ],
           [
            'quantity' => 5,
            'created_at' => now()
           ],
        ]);
    }
}
