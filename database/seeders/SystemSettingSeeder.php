<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::insert([
            [
                'id'             => 1,
                'title'          => 'The Title',
                'email'          => 'support@gmail.com',
                'office_time'    => '8:00 a.m.–6:00 p.m.',
                'copyright_text' => 'Copyright © 2025-2026 | SKABE  - All rights reserved',
                'logo'           => null,
                'favicon'        => null,
                'address'    => ' SKABE GBR Josef-Ries- Straße 11, 99086 Erfurt',
                'created_at'     => Carbon::now(),
            ],
        ]);
    }
}
