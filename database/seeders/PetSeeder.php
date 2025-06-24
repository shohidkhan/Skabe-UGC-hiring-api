<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('pets')->insert([
            [
                'name' => 'Cat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dog',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rabbit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bird',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
