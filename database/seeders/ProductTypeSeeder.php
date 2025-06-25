<?php

namespace Database\Seeders;

use App\Models\ProductType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProductType::insert([
            [
                'name' => 'Service',
                'icon' => '/backend/images/service.png',
                'created_at' => now(),
            ],
            [
                'name' => 'Digital',
                'icon' => '/backend/images/degital.png',
                'created_at' => now(),
            ],
            [
                'name' => 'Physical',
                'icon' => '/backend/images/physical.png',
                'created_at' => now(),
            ],
        ]);
    }
}
