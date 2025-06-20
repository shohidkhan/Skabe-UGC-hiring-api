<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'first_name' => 'Admin',
                'last_name' => 'Admin',
                'email' => 'admin@admin.com',
                'company_name'=>null,
                'phone'=>'0190247304',
                'is_premium' => 0,
                'email_verified_at'=>now(),
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'first_name' => 'UGC',
                'last_name' => 'UGC',
                'email' => 'ugc@ugc.com',
                'company_name'=>null,
                'phone'=>'0190247304',
                'is_premium' => 0,
                'email_verified_at'=>now(),
                'password' => Hash::make('12345678'),
                'role' => 'ugc',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'first_name' => 'company',
                'last_name' => 'company',
                'email' => 'company@company.com',
                'company_name'=>"company",
                'phone'=>'0190247304',
                'is_premium' => 0,
                'email_verified_at'=>now(),
                'password' => Hash::make('12345678'),
                'role' => 'company',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ]
        ]);
    }
}
