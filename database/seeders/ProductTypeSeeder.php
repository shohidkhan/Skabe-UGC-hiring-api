<?php

namespace Database\Seeders;

use App\Models\ProductType;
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
                'name' => 'Organic Content',
                'icon' => '/backend/images/service.png',
                'created_at' => now(),
            ],
            [
                'name' => 'Paid Content',
                'icon' => '/backend/images/degital.png',
                'created_at' => now(),
            ],
            [
                'name' => 'Raw Material',
                'icon' => '/backend/images/physical.png',
                'created_at' => now(),
            ],
        ]);
    }
}
