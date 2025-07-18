<?php

namespace Database\Seeders;

use App\Models\Buyout;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BuyoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buyout::insert([
            'percentage' => 50,
            'created_at' => now(),
        ]);
    }
}
