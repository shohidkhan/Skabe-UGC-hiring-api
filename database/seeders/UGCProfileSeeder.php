<?php

namespace Database\Seeders;

use App\Models\UGCInterest;
use App\Models\UGCProfile;
use App\Models\UserDetails;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UGCProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UGCProfile::insert([
            [
                'user_id' => 2, // Assuming John Doe's user ID is 2
                'bio' => 'This is a bio for John Doe.',
                'pets' => null,
                'gender' => 'Male',
                'age' => 30,
                'designation' => 'Content Creator',
                'is_available' => true,
                'min_price' => 800,
                'views' => 0,
                'stripe_account_id' => null,
                'stripe_account_status' => 'Pending',
                'created_at' => now(),
            ],
        ]);


        UserDetails::insert([
            [
                'user_id' => 2, // Assuming John Doe's user ID is 2
                'currency_id' => 1,
                'address' => '123 Main St, City, Country',
                'state' => 'State',
                'postal_code' =>12345,
                'country_id' => 3,
                'description_language_id' => 4,
                'native_language_id' => 4,
                'registration_date' => now()->format('Y-m-d'),
                'created_at' => now(),
            ],
        ]);


        UGCInterest::insert([
            [
                'ugc_profile_id' => 1, // Assuming John Doe's UGC profile ID is 1
                'interest_id' => 1,
            ],
            [
                'ugc_profile_id' => 1, // Assuming John Doe's UGC profile ID is 1
                'interest_id' => 2,
            ],
        ]);
    }
}
