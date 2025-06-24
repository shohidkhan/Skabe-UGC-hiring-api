<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $currencies = [
            ['id' => 1, 'name' => 'US Dollar', 'code' => 'USD', 'symbol' => '$'],
            ['id' => 2, 'name' => 'Euro', 'code' => 'EUR', 'symbol' => '€'],
            ['id' => 3, 'name' => 'British Pound', 'code' => 'GBP', 'symbol' => '£'],
            ['id' => 4, 'name' => 'Japanese Yen', 'code' => 'JPY', 'symbol' => '¥'],
            ['id' => 5, 'name' => 'Swiss Franc', 'code' => 'CHF', 'symbol' => 'CHF'],
            ['id' => 6, 'name' => 'Canadian Dollar', 'code' => 'CAD', 'symbol' => '$'],
            ['id' => 7, 'name' => 'Australian Dollar', 'code' => 'AUD', 'symbol' => '$'],
            ['id' => 8, 'name' => 'Chinese Yuan', 'code' => 'CNY', 'symbol' => '¥'],
            ['id' => 9, 'name' => 'Indian Rupee', 'code' => 'INR', 'symbol' => '₹'],
            ['id' => 10, 'name' => 'Russian Ruble', 'code' => 'RUB', 'symbol' => '₽'],
            ['id' => 11, 'name' => 'South Korean Won', 'code' => 'KRW', 'symbol' => '₩'],
            ['id' => 12, 'name' => 'Brazilian Real', 'code' => 'BRL', 'symbol' => 'R$'],
            ['id' => 13, 'name' => 'South African Rand', 'code' => 'ZAR', 'symbol' => 'R'],
            ['id' => 14, 'name' => 'Turkish Lira', 'code' => 'TRY', 'symbol' => '₺'],
            ['id' => 15, 'name' => 'Singapore Dollar', 'code' => 'SGD', 'symbol' => '$'],
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(['id' => $currency['id']], $currency);
        }
    }
}
