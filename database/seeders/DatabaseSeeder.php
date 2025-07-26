<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\UGCProfile;
use App\Models\VideoQuantity;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DynamicPageSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(HomeBannerSeeder::class);
        $this->call(HomeUgcSeeder::class);
        $this->call(CountrySeeder::class);
        $this->call(StateSeeder::class);
        $this->call(LanguageSeeder::class);
        $this->call(CurrencySeeder::class);
        $this->call(PetSeeder::class);
        $this->call(InterestSeeder::class);
        $this->call(DietSeeder::class);
        $this->call(PortfolioSeeder::class);
        $this->call(UGCProfileSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(VideoTypeSeeder::class);
        $this->call(VideoLengthSeeder::class);
        $this->call(HomeSkabeWorksSeeder::class);
        $this->call(HomeUGCAdvantageSeeder::class);
        $this->call(VideoFileSeeder::class);
        $this->call(VideoQuantitySeeder::class);
        $this->call(ExtraVideoLengthSeeder::class);
        $this->call(VideoTypeLengthSeeder::class);
        $this->call(BuyoutSeeder::class);
        $this->call(RevisionSeeder::class);
        $this->call(OurVideoSeeder::class);
    }
}
