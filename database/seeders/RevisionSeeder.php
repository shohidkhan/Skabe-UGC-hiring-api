<?php

namespace Database\Seeders;

use App\Models\Revision;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RevisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Revision::insert([
            [
                'revision' => 1,
                'percentage' => 0,
                'created_at' => now(),
            ],
            [
                'revision' => 2,
                'percentage' => 10,
                'created_at' => now(),
            ],
            [
                'revision' => 3,
                'percentage' => 20,
                'created_at' => now(),
            ],
        ]);
    }
}
